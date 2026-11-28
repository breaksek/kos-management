<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    /**
     * Daftar pembayaran pemilik atau penyewa.
     */
    public function index()
    {
        if (Auth::user()->role === 'owner') {
            $payments = Payment::with(['tenant.user', 'room'])
                ->latest()
                ->paginate(10);

            return view('owner.payments.index', compact('payments'));
        }

        $tenant = Tenant::where('user_id', Auth::id())->firstOrFail();

        $payments = Payment::with('room')
            ->where('tenant_id', $tenant->id)
            ->latest()
            ->paginate(10);

        return view('tenant.payments.index', compact('payments'));
    }

    /**
     * Form membuat tagihan oleh pemilik.
     */
    public function create()
    {
        $tenants = Tenant::with(['user', 'room'])
            ->where('status', 'active')
            ->whereHas('user', function ($query) {
                $query->where('role', 'tenant');
            })
            ->latest()
            ->get();

        return view('owner.payments.create', compact('tenants'));
    }

    /**
     * Menyimpan tagihan baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tenant_id' => ['required', 'exists:tenants,id'],
            'billing_month' => ['required', 'integer', 'between:1,12'],
            'billing_year' => ['required', 'integer', 'between:2020,2100'],
            'amount' => ['required', 'integer', 'min:1'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        DB::transaction(function () use ($validated) {
            $tenant = Tenant::whereKey($validated['tenant_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($tenant->status !== 'active') {
                throw ValidationException::withMessages([
                    'tenant_id' => 'Penyewa tidak aktif.',
                ]);
            }

            $duplicate = Payment::where('tenant_id', $tenant->id)
                ->where('billing_month', $validated['billing_month'])
                ->where('billing_year', $validated['billing_year'])
                ->exists();

            if ($duplicate) {
                throw ValidationException::withMessages([
                    'billing_month' => 'Tagihan untuk periode tersebut sudah ada.',
                ]);
            }

            do {
                $invoiceCode = 'INV-'
                    . $validated['billing_year']
                    . str_pad((string) $validated['billing_month'], 2, '0', STR_PAD_LEFT)
                    . '-'
                    . Str::upper(Str::random(6));
            } while (Payment::where('invoice_code', $invoiceCode)->exists());

            Payment::create([
                'invoice_code' => $invoiceCode,
                'tenant_id' => $tenant->id,
                'room_id' => $tenant->room_id,
                'billing_month' => $validated['billing_month'],
                'billing_year' => $validated['billing_year'],
                'amount' => $validated['amount'],
                'status' => 'unpaid',
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        return redirect()
            ->route('owner.payments.index')
            ->with('success', 'Tagihan berhasil dibuat.');
    }

    /**
     * Detail pembayaran.
     */
    public function show(Payment $payment)
    {
        $payment->load(['tenant.user', 'room']);

        if (Auth::user()->role === 'tenant') {
            $tenant = Tenant::where('user_id', Auth::id())->firstOrFail();

            abort_unless($payment->tenant_id === $tenant->id, 403);

            return view('tenant.payments.show', compact('payment'));
        }

        return view('owner.payments.show', compact('payment'));
    }

    /**
     * Form edit tagihan oleh pemilik.
     */
    public function edit(Payment $payment)
    {
        abort_unless(
            in_array($payment->status, ['unpaid', 'rejected'], true),
            403,
            'Tagihan yang sedang diverifikasi atau sudah dibayar tidak dapat diedit.'
        );

        return view('owner.payments.edit', compact('payment'));
    }

    /**
     * Memperbarui nominal dan catatan tagihan.
     */
    public function update(Request $request, Payment $payment)
    {
        abort_unless(
            in_array($payment->status, ['unpaid', 'rejected'], true),
            403,
            'Tagihan yang sedang diverifikasi atau sudah dibayar tidak dapat diedit.'
        );

        $validated = $request->validate([
            'amount' => ['required', 'integer', 'min:1'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $payment->update([
            'amount' => $validated['amount'],
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()
            ->route('owner.payments.show', $payment)
            ->with('success', 'Tagihan berhasil diperbarui.');
    }

    /**
     * Menghapus tagihan yang belum dibayar atau ditolak.
     */
    public function destroy(Payment $payment)
    {
        abort_unless(
            in_array($payment->status, ['unpaid', 'rejected'], true)
                && !$payment->payment_proof,
            403,
            'Pembayaran yang sudah memiliki bukti atau sedang diproses tidak dapat dihapus.'
        );

        $payment->delete();

        return redirect()
            ->route('owner.payments.index')
            ->with('success', 'Tagihan berhasil dihapus.');
    }

    /**
     * Penyewa mengunggah bukti pembayaran.
     */
    public function uploadProof(Request $request, Payment $payment)
    {
        $tenant = Tenant::where('user_id', Auth::id())->firstOrFail();

        abort_unless($payment->tenant_id === $tenant->id, 403);

        abort_unless(
            in_array($payment->status, ['unpaid', 'rejected'], true),
            403,
            'Bukti pembayaran tidak dapat diunggah untuk status ini.'
        );

        $validated = $request->validate([
            'payment_proof' => [
                'required',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:2048',
            ],
        ]);

        $path = $validated['payment_proof']
            ->store('payment-proofs', 'public');

        if ($payment->payment_proof) {
            Storage::disk('public')->delete($payment->payment_proof);
        }

        $payment->update([
            'payment_proof' => $path,
            'status' => 'pending_verification',
            'verified_at' => null,
        ]);

        return redirect()
            ->route('tenant.payments.show', $payment)
            ->with('success', 'Bukti pembayaran berhasil diunggah dan menunggu verifikasi.');
    }

    /**
     * Pemilik menerima atau menolak bukti pembayaran.
     */
    public function verify(Request $request, Payment $payment)
    {
        abort_unless(
            $payment->status === 'pending_verification',
            403,
            'Pembayaran ini tidak sedang menunggu verifikasi.'
        );

        $validated = $request->validate([
            'status' => ['required', 'in:paid,rejected'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $payment->update([
            'status' => $validated['status'],
            'notes' => $validated['notes'] ?? $payment->notes,
            'verified_at' => $validated['status'] === 'paid'
                ? now()
                : null,
        ]);

        return redirect()
            ->route('owner.payments.show', $payment)
            ->with(
                'success',
                $validated['status'] === 'paid'
                    ? 'Pembayaran berhasil diverifikasi.'
                    : 'Pembayaran ditolak.'
            );
    }
}