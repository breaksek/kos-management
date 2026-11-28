@extends('layouts.app')

@section('title', 'Edit Tagihan')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <div>
        <a href="{{ route('owner.payments.show', $payment) }}"
           class="text-sm text-blue-600 hover:underline">
            &larr; Kembali ke Detail
        </a>

        <h1 class="text-2xl font-bold text-gray-800 mt-3">
            Edit Tagihan
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            {{ $payment->invoice_code }}
        </p>
    </div>

    @if($errors->any())
        <div class="p-4 rounded-lg bg-red-100 text-red-700">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6">

        <div class="mb-5">
            <p class="text-sm text-gray-500">Penyewa</p>
            <p class="font-semibold text-gray-800">
                {{ $payment->tenant->user->name ?? '-' }}
            </p>
        </div>

        <div class="mb-5">
            <p class="text-sm text-gray-500">Periode</p>
            <p class="font-semibold text-gray-800">
                {{ \Carbon\Carbon::createFromDate(
                    $payment->billing_year,
                    $payment->billing_month,
                    1
                )->translatedFormat('F Y') }}
            </p>
        </div>

        <form action="{{ route('owner.payments.update', $payment) }}"
              method="POST"
              class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="amount"
                       class="block text-sm font-medium text-gray-700 mb-2">
                    Nominal Tagihan (Rp)
                </label>

                <input type="number"
                       name="amount"
                       id="amount"
                       min="1"
                       value="{{ old('amount', $payment->amount) }}"
                       required
                       class="w-full rounded-lg border-gray-300">

                @error('amount')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="notes"
                       class="block text-sm font-medium text-gray-700 mb-2">
                    Catatan
                </label>

                <textarea name="notes"
                          id="notes"
                          rows="4"
                          class="w-full rounded-lg border-gray-300">{{ old('notes', $payment->notes) }}</textarea>

                @error('notes')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col sm:flex-row justify-end gap-3 pt-4 border-t">
                <a href="{{ route('owner.payments.show', $payment) }}"
                   class="px-5 py-2.5 text-center rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50">
                    Batal
                </a>

                <button type="submit"
                        class="px-5 py-2.5 rounded-lg bg-blue-600 text-white hover:bg-blue-700">
                    Simpan Perubahan
                </button>
            </div>
        </form>

    </div>
</div>
@endsection