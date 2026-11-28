<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            // 1. Akun Owner
            $owner = User::updateOrCreate(
                ['email' => 'owner@kos.test'],
                [
                    'name' => 'Pemilik Kos',
                    'phone' => '081234567890',
                    'password' => Hash::make('password'),
                    'role' => 'owner',
                ]
            );

            // 2. Akun Tenant
            $tenantUser1 = User::updateOrCreate(
                ['email' => 'ageng@kos.test'],
                [
                    'name' => 'Ageng',
                    'phone' => '081234567891',
                    'password' => Hash::make('password'),
                    'role' => 'tenant',
                ]
            );

            $tenantUser2 = User::updateOrCreate(
                ['email' => 'arif@kos.test'],
                [
                    'name' => 'Arif',
                    'phone' => '081234567892',
                    'password' => Hash::make('password'),
                    'role' => 'tenant',
                ]
            );

            // 3. Tipe Kamar
            $regular = DB::table('room_types')->updateOrInsert(
                ['name' => 'Reguler'],
                [
                    'facilities' => 'Kasur, Lemari, Meja, WiFi',
                    'base_price' => 500000,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );

            $vip = DB::table('room_types')->updateOrInsert(
                ['name' => 'VIP'],
                [
                    'facilities' => 'Kasur, Lemari, Meja, WiFi, AC',
                    'base_price' => 800000,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );

            $premium = DB::table('room_types')->updateOrInsert(
                ['name' => 'AC + Kamar Mandi Dalam'],
                [
                    'facilities' => 'Kasur, Lemari, Meja, WiFi, AC, Kamar Mandi Dalam',
                    'base_price' => 1000000,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );

            // Ambil ID tipe kamar
            $regularId = DB::table('room_types')
                ->where('name', 'Reguler')
                ->value('id');

            $vipId = DB::table('room_types')
                ->where('name', 'VIP')
                ->value('id');

            $premiumId = DB::table('room_types')
                ->where('name', 'AC + Kamar Mandi Dalam')
                ->value('id');

            // 4. Data Kamar
            $rooms = [
                [
                    'room_number' => 'A-01',
                    'room_type_id' => $regularId,
                    'price' => 500000,
                    'status' => 'occupied',
                    'description' => 'Kamar reguler dengan fasilitas dasar.',
                ],
                [
                    'room_number' => 'A-02',
                    'room_type_id' => $regularId,
                    'price' => 500000,
                    'status' => 'available',
                    'description' => 'Kamar reguler yang tersedia.',
                ],
                [
                    'room_number' => 'A-03',
                    'room_type_id' => $regularId,
                    'price' => 500000,
                    'status' => 'available',
                    'description' => 'Kamar reguler.',
                ],
                [
                    'room_number' => 'B-01',
                    'room_type_id' => $vipId,
                    'price' => 800000,
                    'status' => 'occupied',
                    'description' => 'Kamar VIP dengan AC.',
                ],
                [
                    'room_number' => 'B-02',
                    'room_type_id' => $vipId,
                    'price' => 800000,
                    'status' => 'available',
                    'description' => 'Kamar VIP.',
                ],
                [
                    'room_number' => 'C-01',
                    'room_type_id' => $premiumId,
                    'price' => 1000000,
                    'status' => 'maintenance',
                    'description' => 'Kamar premium dengan kamar mandi dalam.',
                ],
            ];

            foreach ($rooms as $room) {
                DB::table('rooms')->updateOrInsert(
                    ['room_number' => $room['room_number']],
                    array_merge($room, [
                        'updated_at' => now(),
                        'created_at' => now(),
                    ])
                );
            }

            // 5. Ambil ID Kamar
            $roomA01 = DB::table('rooms')
                ->where('room_number', 'A-01')
                ->value('id');

            $roomB01 = DB::table('rooms')
                ->where('room_number', 'B-01')
                ->value('id');

            // 6. Data Penghuni
            $tenant1 = DB::table('tenants')->updateOrInsert(
                ['user_id' => $tenantUser1->id],
                [
                    'room_id' => $roomA01,
                    'ktp_number' => '3201000000000001',
                    'emergency_contact' => '081234567801',
                    'start_date' => '2026-01-01',
                    'status' => 'active',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );

            $tenant2 = DB::table('tenants')->updateOrInsert(
                ['user_id' => $tenantUser2->id],
                [
                    'room_id' => $roomB01,
                    'ktp_number' => '3201000000000002',
                    'emergency_contact' => '081234567802',
                    'start_date' => '2026-02-01',
                    'status' => 'active',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );

            // 7. Ambil ID Tenant
            $tenant1Id = DB::table('tenants')
                ->where('user_id', $tenantUser1->id)
                ->value('id');

            $tenant2Id = DB::table('tenants')
                ->where('user_id', $tenantUser2->id)
                ->value('id');

            // 8. Contoh Tagihan
            $payments = [
                [
                    'invoice_code' => 'INV-202611-001',
                    'tenant_id' => $tenant1Id,
                    'room_id' => $roomA01,
                    'billing_month' => 11,
                    'billing_year' => 2026,
                    'amount' => 500000,
                    'status' => 'paid',
                    'notes' => 'Pembayaran bulan November 2026.',
                    'verified_at' => now(),
                ],
                [
                    'invoice_code' => 'INV-202611-002',
                    'tenant_id' => $tenant2Id,
                    'room_id' => $roomB01,
                    'billing_month' => 11,
                    'billing_year' => 2026,
                    'amount' => 800000,
                    'status' => 'pending_verification',
                    'notes' => 'Menunggu verifikasi pemilik kos.',
                    'verified_at' => null,
                ],
                [
                    'invoice_code' => 'INV-202612-001',
                    'tenant_id' => $tenant1Id,
                    'room_id' => $roomA01,
                    'billing_month' => 12,
                    'billing_year' => 2026,
                    'amount' => 500000,
                    'status' => 'unpaid',
                    'notes' => 'Tagihan bulan Desember 2026.',
                    'verified_at' => null,
                ],
                [
                    'invoice_code' => 'INV-202612-002',
                    'tenant_id' => $tenant2Id,
                    'room_id' => $roomB01,
                    'billing_month' => 12,
                    'billing_year' => 2026,
                    'amount' => 800000,
                    'status' => 'rejected',
                    'notes' => 'Bukti transfer tidak sesuai.',
                    'verified_at' => null,
                ],
            ];

            foreach ($payments as $payment) {
                DB::table('payments')->updateOrInsert(
                    ['invoice_code' => $payment['invoice_code']],
                    array_merge($payment, [
                        'updated_at' => now(),
                        'created_at' => now(),
                    ])
                );
            }
        });
    }
}
