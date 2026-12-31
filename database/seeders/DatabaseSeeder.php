<?php

namespace Database\Seeders;

use App\Models\BookingStatusLog;
use App\Models\DeviceCondition;
use App\Models\DevicePhoto;
use App\Models\Payment;
use App\Models\ServiceBooking;
use App\Models\ServiceCategory;
use App\Models\SparepartOrder;
use App\Models\SparepartStock;
use App\Models\Testimonial;
use App\Models\User;
use App\Models\WorkshopSetting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Users (Admin + Pelanggan)
        $admin = User::updateOrCreate(
            ['email' => 'suryaciptasolution80@gmail.com'],
            [
                'name' => 'Bapak Syahri Surya',
                'phone' => '0857-2362-1482',
                'role' => 'admin',
                'address' => 'Jl. Raya Teknologi No. 88, Mampang Prapatan, Jakarta Selatan 12790',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );

        $budi = User::updateOrCreate(
            ['email' => 'budi.santoso@gmail.com'],
            [
                'name' => 'Budi Santoso',
                'phone' => '0857-8812-3490',
                'role' => 'customer',
                'address' => 'Jl. Kemang Timur No. 14, RT 04/RW 02, Mampang Prapatan, Jakarta Selatan',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );

        $siti = User::updateOrCreate(
            ['email' => 'siti.aminah@gmail.com'],
            [
                'name' => 'Siti Aminah',
                'phone' => '0813-4455-7788',
                'role' => 'customer',
                'address' => 'Jl. Cinere Raya No. 22, Depok, Jawa Barat',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );

        $dimas = User::updateOrCreate(
            ['email' => 'dimas.pratama@gmail.com'],
            [
                'name' => 'Dimas Pratama',
                'phone' => '0812-8890-4412',
                'role' => 'customer',
                'address' => 'Jl. Bintaro Utama 3A No. 11, Tangerang Selatan',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );

        // 2. 6 Layanan Prioritas (Sesuai D-01 & D-03)
        $categoriesData = [
            [
                'slug' => 'dispenser',
                'name' => 'Dispenser',
                'icon_name' => 'water_drop',
                'short_description' => 'Air tidak panas/dingin, kebocoran pipa dalam, pompa galon bawah lemah, hingga sensor mati.',
                'symptoms' => [
                    'Air tidak panas atau tidak dingin',
                    'Kebocoran selang & tangki dalam',
                    'Pompa galon bawah tidak menyedot',
                ],
                'min_price' => 75000,
                'max_price' => 250000,
                'warranty_max_months' => 12,
                'warranty_label' => 'Garansi s/d 1 Tahun',
                'sort_order' => 1,
            ],
            [
                'slug' => 'kompor-gas-standing',
                'name' => 'Kompor Gas Standing',
                'icon_name' => 'local_fire_department',
                'short_description' => 'Pemantik elektrik mati, api merah/kecil, oven tidak stabil, dan pembersihan jalur gas.',
                'symptoms' => [
                    'Pemantik elektrik tidak menyala',
                    'Api merah, kecil, atau tidak rata',
                    'Oven gagal memanas & servis burner',
                ],
                'min_price' => 100000,
                'max_price' => 350000,
                'warranty_max_months' => 12,
                'warranty_label' => 'Garansi s/d 1 Tahun',
                'sort_order' => 2,
            ],
            [
                'slug' => 'printer',
                'name' => 'Printer',
                'icon_name' => 'print',
                'short_description' => 'Head tersumbat, kertas macet (paper jam), resetter error, hingga perbaikan selang infus.',
                'symptoms' => [
                    'Print head buntu / hasil bergaris',
                    'Penarik kertas macet (paper jam)',
                    'Lampu indikator berkedip / error reset',
                ],
                'min_price' => 85000,
                'max_price' => 300000,
                'warranty_max_months' => 12,
                'warranty_label' => 'Garansi s/d 1 Tahun',
                'sort_order' => 3,
            ],
            [
                'slug' => 'laptop-komputer',
                'name' => 'Laptop / Komputer',
                'icon_name' => 'laptop_mac',
                'short_description' => 'Mati total, ganti LCD/keyboard, upgrade SSD/RAM, overheat, dan perbaikan motherboard.',
                'symptoms' => [
                    'Mati total / tidak mengisi daya',
                    'Penggantian layar LCD & keyboard',
                    'Upgrade SSD/RAM & instalasi sistem',
                ],
                'min_price' => 100000,
                'max_price' => 750000,
                'warranty_max_months' => 12,
                'warranty_label' => 'Garansi s/d 1 Tahun',
                'sort_order' => 4,
            ],
            [
                'slug' => 'mesin-cuci',
                'name' => 'Mesin Cuci',
                'icon_name' => 'local_laundry_service',
                'short_description' => 'Air tidak membuang (drain pump), modul error, pengering mati, dan getaran berlebih.',
                'symptoms' => [
                    'Air pembuangan mampet (drain pump)',
                    'Tabung tidak berputar / error modul',
                    'Pengering mati & suara bearing kasar',
                ],
                'min_price' => 120000,
                'max_price' => 450000,
                'warranty_max_months' => 12,
                'warranty_label' => 'Garansi s/d 1 Tahun',
                'sort_order' => 5,
            ],
            [
                'slug' => 'cctv',
                'name' => 'CCTV',
                'icon_name' => 'videocam',
                'short_description' => 'Kamera buram/no signal, DVR/NVR tidak merekam, ganti harddisk, dan setting akses HP.',
                'symptoms' => [
                    'Kamera mati / tampilan no signal',
                    'DVR/NVR tidak merekam & ganti HDD',
                    'Konfigurasi pantau jarak jauh via HP',
                ],
                'min_price' => 150000,
                'max_price' => 500000,
                'warranty_max_months' => 12,
                'warranty_label' => 'Garansi s/d 1 Tahun',
                'sort_order' => 6,
            ],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['slug']] = ServiceCategory::updateOrCreate(['slug' => $cat['slug']], $cat);
        }

        // 3. Bookings (SCS-2026-001 .. SCS-2026-008 + riwayat garansi Budi)
        $bookingsSeed = [
            [
                'booking_code' => 'SCS-2026-001',
                'user_id' => $budi->id,
                'service_category_id' => $categories['mesin-cuci']->id,
                'customer_name' => 'Budi Santoso',
                'whatsapp' => '0857-8812-3490',
                'device_brand' => 'LG Electronics',
                'device_model' => 'Front Load FM1207N6W',
                'complaint' => 'Air pembuangan tidak keluar saat proses bilas dan muncul kode error OE di layar panel.',
                'service_method' => 'pickup',
                'pickup_address' => 'Jl. Kemang Timur No. 14, RT 04/RW 02, Mampang Prapatan, Jakarta Selatan',
                'scheduled_date' => '2026-12-03',
                'scheduled_slot' => 'Pagi (09.00 – 12.00 WIB)',
                'status' => 'inspected',
                'technician_notes' => 'Hasil pemeriksaan awal menunjukkan motor drain pump mengalami korsleting lilitan. Diperlukan penggantian Drain Pump LG Original melalui sistem PO.',
                'warranty_expires_at' => '2027-12-03',
            ],
            [
                'booking_code' => 'SCS-2026-002',
                'user_id' => $siti->id,
                'service_category_id' => $categories['laptop-komputer']->id,
                'customer_name' => 'Siti Aminah',
                'whatsapp' => '0813-4455-7788',
                'device_brand' => 'Asus',
                'device_model' => 'VivoBook A416',
                'complaint' => 'Laptop sering bluescreen dan SSD tidak terbaca di BIOS setelah terjatuh ringan.',
                'service_method' => 'dropoff',
                'pickup_address' => null,
                'scheduled_date' => '2026-12-02',
                'scheduled_slot' => 'Siang (13.00 – 16.00 WIB)',
                'status' => 'waiting_part',
                'technician_notes' => 'Sedang menunggu pengiriman SSD NVMe 512GB original dari distributor.',
                'warranty_expires_at' => '2027-12-02',
            ],
            [
                'booking_code' => 'SCS-2026-003',
                'user_id' => null,
                'service_category_id' => $categories['printer']->id,
                'customer_name' => 'PT Maju Jaya',
                'whatsapp' => '0811-9022-3311',
                'device_brand' => 'Epson',
                'device_model' => 'L3110',
                'complaint' => 'Hasil cetak warna hitam putus-putus dan lampu indikator tinta berkedip terus.',
                'service_method' => 'pickup',
                'pickup_address' => 'Gedung Perkantoran Kuningan Lt. 3, Jakarta Selatan',
                'scheduled_date' => '2026-12-04',
                'scheduled_slot' => 'Pagi (09.00 – 12.00 WIB)',
                'status' => 'received',
                'technician_notes' => 'Unit baru diterima di workshop, menunggu giliran pengecekan head.',
                'warranty_expires_at' => null,
            ],
            [
                'booking_code' => 'SCS-2026-004',
                'user_id' => null,
                'service_category_id' => $categories['dispenser']->id,
                'customer_name' => 'Ibu Ratna Sari',
                'whatsapp' => '0856-7711-2200',
                'device_brand' => 'Miyako',
                'device_model' => 'WDP-300 Galon Bawah',
                'complaint' => 'Air galon bawah tidak naik ke tangki atas dan ada rembesan air di bagian belakang.',
                'service_method' => 'dropoff',
                'pickup_address' => null,
                'scheduled_date' => '2026-11-28',
                'scheduled_slot' => 'Pagi (09.00 – 12.00 WIB)',
                'status' => 'completed',
                'technician_notes' => 'Pompa galon bawah diganti original, selang silikon diklem ulang. Uji kebocoran 2 jam aman.',
                'warranty_expires_at' => '2027-11-28',
            ],
            [
                'booking_code' => 'SCS-2026-005',
                'user_id' => null,
                'service_category_id' => $categories['cctv']->id,
                'customer_name' => 'Hendra Wijaya',
                'whatsapp' => '0818-5500-9911',
                'device_brand' => 'Hikvision',
                'device_model' => 'DVR 4Ch Turbo HD',
                'complaint' => '2 kamera halaman depan no signal dan DVR tidak bisa dipantau lewat aplikasi HP.',
                'service_method' => 'pickup',
                'pickup_address' => 'Jl. Cilandak Tengah No. 7, Jakarta Selatan',
                'scheduled_date' => '2026-12-01',
                'scheduled_slot' => 'Sore (16.00 – 17.30 WIB)',
                'status' => 'delivered',
                'technician_notes' => 'Adaptor 12V dan konektor BNC diganti baru, konfigurasi Hik-Connect selesai.',
                'warranty_expires_at' => '2027-06-01',
            ],
            [
                'booking_code' => 'SCS-2026-006',
                'user_id' => null,
                'service_category_id' => $categories['kompor-gas-standing']->id,
                'customer_name' => 'Rina Kusuma',
                'whatsapp' => '0821-3344-5566',
                'device_brand' => 'Modena',
                'device_model' => 'FC 5942 L',
                'complaint' => 'Pemantik elektrik tungku tengah mati total dan api burner kanan berwarna merah.',
                'service_method' => 'pickup',
                'pickup_address' => 'Jl. Pejaten Barat II No. 19, Jakarta Selatan',
                'scheduled_date' => '2026-12-02',
                'scheduled_slot' => 'Siang (13.00 – 16.00 WIB)',
                'status' => 'inspected',
                'technician_notes' => 'Modul pemantik rusak dan spuyer gas tersumbat kerak minyak.',
                'warranty_expires_at' => null,
            ],
            [
                'booking_code' => 'SCS-2026-007',
                'user_id' => $dimas->id,
                'service_category_id' => $categories['laptop-komputer']->id,
                'customer_name' => 'Dimas Pratama',
                'whatsapp' => '0812-8890-4412',
                'device_brand' => 'Lenovo',
                'device_model' => 'ThinkPad T480',
                'complaint' => 'Laptop mati total setelah listrik padam, lampu indikator charger tidak menyala.',
                'service_method' => 'dropoff',
                'pickup_address' => null,
                'scheduled_date' => '2026-11-25',
                'scheduled_slot' => 'Pagi (09.00 – 12.00 WIB)',
                'status' => 'completed',
                'technician_notes' => 'IC Power pada motherboard diganti, unit normal dan stabil.',
                'warranty_expires_at' => '2027-11-25',
            ],
            [
                'booking_code' => 'SCS-2026-008',
                'user_id' => null,
                'service_category_id' => $categories['printer']->id,
                'customer_name' => 'Klinik Sehat Sentosa',
                'whatsapp' => '0878-2211-4433',
                'device_brand' => 'Canon',
                'device_model' => 'PIXMA G2010',
                'complaint' => 'Kertas selalu miring dan nyangkut saat menarik lembar kedua.',
                'service_method' => 'pickup',
                'pickup_address' => 'Jl. Fatmawati Raya No. 45, Jakarta Selatan',
                'scheduled_date' => '2026-12-03',
                'scheduled_slot' => 'Siang (13.00 – 16.00 WIB)',
                'status' => 'received',
                'technician_notes' => 'Dalam antrean inspeksi roller penarik kertas.',
                'warranty_expires_at' => null,
            ],
            // Riwayat servis selesai milik Budi Santoso untuk Portal Pelanggan (D-22)
            [
                'booking_code' => 'SCS-2025-044',
                'user_id' => $budi->id,
                'service_category_id' => $categories['dispenser']->id,
                'customer_name' => 'Budi Santoso',
                'whatsapp' => '0857-8812-3490',
                'device_brand' => 'Sharp',
                'device_model' => 'SWD-72EHL',
                'complaint' => 'Pemanas air mati total.',
                'service_method' => 'dropoff',
                'pickup_address' => null,
                'scheduled_date' => '2026-08-12',
                'scheduled_slot' => 'Pagi (09.00 – 12.00 WIB)',
                'status' => 'completed',
                'technician_notes' => 'Ganti thermostat & heater elemen original.',
                'warranty_expires_at' => '2027-08-12',
            ],
            [
                'booking_code' => 'SCS-2025-019',
                'user_id' => $budi->id,
                'service_category_id' => $categories['printer']->id,
                'customer_name' => 'Budi Santoso',
                'whatsapp' => '0857-8812-3490',
                'device_brand' => 'Epson',
                'device_model' => 'L3210',
                'complaint' => 'Hasil cetak bergaris putih pada warna cyan.',
                'service_method' => 'dropoff',
                'pickup_address' => null,
                'scheduled_date' => '2026-05-04',
                'scheduled_slot' => 'Siang (13.00 – 16.00 WIB)',
                'status' => 'completed',
                'technician_notes' => 'Deep cleaning printhead dan kuras tabung tinta.',
                'warranty_expires_at' => '2026-11-04',
            ],
            [
                'booking_code' => 'SCS-2025-008',
                'user_id' => $budi->id,
                'service_category_id' => $categories['laptop-komputer']->id,
                'customer_name' => 'Budi Santoso',
                'whatsapp' => '0857-8812-3490',
                'device_brand' => 'Acer',
                'device_model' => 'Aspire 5',
                'complaint' => 'Laptop overheat dan kipas berisik.',
                'service_method' => 'pickup',
                'pickup_address' => 'Jl. Kemang Timur No. 14, RT 04/RW 02, Mampang Prapatan, Jakarta Selatan',
                'scheduled_date' => '2026-02-18',
                'scheduled_slot' => 'Pagi (09.00 – 12.00 WIB)',
                'status' => 'completed',
                'technician_notes' => 'Ganti thermal paste & fan heatsink baru.',
                'warranty_expires_at' => '2027-02-18',
            ],
        ];

        $bookings = [];
        foreach ($bookingsSeed as $b) {
            $bookings[$b['booking_code']] = ServiceBooking::updateOrCreate(
                ['booking_code' => $b['booking_code']],
                $b
            );
        }

        // 4. Device Conditions & Photos (Entitas DetailPerangkat - D-15 & D-08)
        DeviceCondition::updateOrCreate(
            ['booking_id' => $bookings['SCS-2026-001']->id],
            [
                'brand' => 'LG Electronics',
                'model' => 'Front Load FM1207N6W',
                'checklist_casing' => true,
                'checklist_power_cable' => true,
                'checklist_buttons_panel' => true,
                'checklist_accessories' => true,
                'initial_notes' => 'Bodi samping kanan terdapat goresan halus pemakaian, kabel power utuh tanpa sambungan, tombol panel responsif, selang pembuangan lengkap.',
            ]
        );

        DevicePhoto::updateOrCreate(
            ['booking_id' => $bookings['SCS-2026-001']->id, 'caption' => 'Sisi Bawah & Drain Pump'],
            [
                'photo_path' => 'assets/images/photo-drain-pump.svg',
                'captured_at' => '2026-12-02 09:38:00',
            ]
        );
        DevicePhoto::updateOrCreate(
            ['booking_id' => $bookings['SCS-2026-001']->id, 'caption' => 'Kabel Power & Panel Kontrol'],
            [
                'photo_path' => 'assets/images/photo-panel-kontrol.svg',
                'captured_at' => '2026-12-02 09:39:00',
            ]
        );

        // 5. Payments (Entitas Pembayaran - D-16 & D-08)
        // Total Tempo = 600.000 + 850.000 = Rp 1.450.000 (persis seperti di D-12 & D-16!)
        $paymentsSeed = [
            [
                'payment_code' => 'PAY-2026-001',
                'booking_id' => $bookings['SCS-2026-001']->id,
                'estimated_cost' => 450000,
                'down_payment' => 200000,
                'remaining_amount' => 250000,
                'payment_status' => 'dp',
                'due_date' => '2026-12-10',
                'paid_at' => null,
            ],
            [
                'payment_code' => 'PAY-2026-002',
                'booking_id' => $bookings['SCS-2026-002']->id,
                'estimated_cost' => 850000,
                'down_payment' => 0,
                'remaining_amount' => 850000,
                'payment_status' => 'tempo',
                'due_date' => '2026-12-07',
                'paid_at' => null,
            ],
            [
                'payment_code' => 'PAY-2026-004',
                'booking_id' => $bookings['SCS-2026-004']->id,
                'estimated_cost' => 225000,
                'down_payment' => 225000,
                'remaining_amount' => 0,
                'payment_status' => 'paid',
                'due_date' => null,
                'paid_at' => '2026-11-30 15:20:00',
            ],
            [
                'payment_code' => 'PAY-2026-005',
                'booking_id' => $bookings['SCS-2026-005']->id,
                'estimated_cost' => 350000,
                'down_payment' => 350000,
                'remaining_amount' => 0,
                'payment_status' => 'paid',
                'due_date' => null,
                'paid_at' => '2026-12-02 11:00:00',
            ],
            [
                'payment_code' => 'PAY-2026-007',
                'booking_id' => $bookings['SCS-2026-007']->id,
                'estimated_cost' => 750000,
                'down_payment' => 150000,
                'remaining_amount' => 600000,
                'payment_status' => 'tempo',
                'due_date' => '2026-12-05',
                'paid_at' => null,
            ],
        ];
        foreach ($paymentsSeed as $p) {
            Payment::updateOrCreate(['payment_code' => $p['payment_code']], $p);
        }

        // 6. Sparepart PO Orders (M-17 & D-08)
        SparepartOrder::updateOrCreate(
            ['po_code' => 'PO-2026-001'],
            [
                'booking_id' => $bookings['SCS-2026-001']->id,
                'part_name' => 'Drain Pump LG Original',
                'supplier' => 'LG Parts Center',
                'quantity' => 1,
                'purchase_price' => 135000,
                'selling_price' => 250000,
                'status' => 'ordered',
                'estimated_arrival' => '2026-12-06',
            ]
        );
        SparepartOrder::updateOrCreate(
            ['po_code' => 'PO-2026-002'],
            [
                'booking_id' => $bookings['SCS-2026-003']->id,
                'part_name' => 'Printhead Epson L3110 Original',
                'supplier' => 'Epson Official Distributor',
                'quantity' => 1,
                'purchase_price' => 420000,
                'selling_price' => 600000,
                'status' => 'arrived',
                'estimated_arrival' => '2026-12-04',
            ]
        );
        SparepartOrder::updateOrCreate(
            ['po_code' => 'PO-2026-003'],
            [
                'booking_id' => $bookings['SCS-2026-002']->id,
                'part_name' => 'SSD NVMe 512GB Gen3 Original',
                'supplier' => 'Distro IT Jakarta',
                'quantity' => 1,
                'purchase_price' => 540000,
                'selling_price' => 750000,
                'status' => 'in_transit',
                'estimated_arrival' => '2026-12-05',
            ]
        );

        // 7. Sparepart Stocks (M-19 Laporan Stok & Penjualan)
        $stocksSeed = [
            ['sku' => 'SP-MC-001', 'part_name' => 'Drain Pump Universal 220V', 'category' => 'Mesin Cuci', 'stock_qty' => 2, 'min_stock_threshold' => 4, 'unit_cost' => 95000, 'unit_price' => 165000],
            ['sku' => 'SP-LP-002', 'part_name' => 'Thermal Paste High Conductivity', 'category' => 'Laptop / Komputer', 'stock_qty' => 2, 'min_stock_threshold' => 5, 'unit_cost' => 45000, 'unit_price' => 90000],
            ['sku' => 'SP-PR-003', 'part_name' => 'Tinta Epson 003 Original Set', 'category' => 'Printer', 'stock_qty' => 14, 'min_stock_threshold' => 5, 'unit_cost' => 240000, 'unit_price' => 320000],
            ['sku' => 'SP-DP-004', 'part_name' => 'Pompa Dispenser Galon Bawah DC 12V', 'category' => 'Dispenser', 'stock_qty' => 6, 'min_stock_threshold' => 3, 'unit_cost' => 65000, 'unit_price' => 125000],
            ['sku' => 'SP-KG-005', 'part_name' => 'Pemantik Elektrik Pulse Igniter 4 Output', 'category' => 'Kompor Gas Standing', 'stock_qty' => 1, 'min_stock_threshold' => 3, 'unit_cost' => 85000, 'unit_price' => 150000],
            ['sku' => 'SP-CC-006', 'part_name' => 'Adaptor CCTV 12V 2A + Konektor BNC', 'category' => 'CCTV', 'stock_qty' => 12, 'min_stock_threshold' => 4, 'unit_cost' => 35000, 'unit_price' => 75000],
        ];
        foreach ($stocksSeed as $st) {
            SparepartStock::updateOrCreate(['sku' => $st['sku']], $st);
        }

        // 8. Audit Logs Status Servis (D-14)
        if (BookingStatusLog::where('booking_id', $bookings['SCS-2026-001']->id)->count() === 0) {
            BookingStatusLog::create([
                'booking_id' => $bookings['SCS-2026-001']->id,
                'status' => 'received',
                'changed_by' => 'Kurir Workshop',
                'notes' => 'Unit tiba di workshop beserta 2 foto kondisi awal.',
                'logged_at' => '2026-12-02 09:40:00',
            ]);
            BookingStatusLog::create([
                'booking_id' => $bookings['SCS-2026-001']->id,
                'status' => 'inspected',
                'changed_by' => 'Bapak Syahri Surya',
                'notes' => 'Diagnosa drain pump korsleting, estimasi Rp 450.000 dikirim.',
                'logged_at' => '2026-12-02 13:15:00',
            ]);
        }

        // 9. Testimonials (D-01)
        if (Testimonial::count() === 0) {
            Testimonial::create([
                'customer_name' => 'Ibu Ratna Sari',
                'customer_role' => 'Pelanggan Rumah Tangga',
                'device_badge' => 'Mesin Cuci LG',
                'rating' => 5,
                'quote' => 'Kurir datang tepat waktu, kondisi awal mesin cuci difoto lengkap sebelum dibawa. Harga drain pump original juga diinfokan di awal sebelum dikerjakan.',
                'is_featured' => true,
            ]);
            Testimonial::create([
                'customer_name' => 'Bapak Hendra Wijaya',
                'customer_role' => 'Staf Operasional Kantor',
                'device_badge' => 'Printer & CCTV',
                'rating' => 5,
                'quote' => 'Kantor kami rutin servis printer dan kamera CCTV di sini. Bisa pantau status tiket dari web tanpa harus tanya berkali-kali, sangat membantu.',
                'is_featured' => true,
            ]);
            Testimonial::create([
                'customer_name' => 'Dimas Pratama',
                'customer_role' => 'Desainer Lepas',
                'device_badge' => 'Laptop Kerja',
                'rating' => 5,
                'quote' => 'Laptop sempat mati total, dicek Pak Syahri ternyata IC power. Sparepart PO 2 hari langsung beres dan dikasih garansi resmi.',
                'is_featured' => true,
            ]);
        }

        // 10. Workshop Settings (M-18 & D-04 & D-09)
        $settings = [
            'warranty_policy_duration' => 'Hingga 1 Tahun (Kebijakan Resmi)',
            'warranty_policy_notes' => 'Setiap penggantian suku cadang baru dan original melalui Surya Cipta Solution dilindungi garansi resmi mulai dari 3 bulan hingga 1 tahun penuh sesuai jenis komponen.',
            'workshop_address' => 'Jl. Raya Teknologi No. 88, Mampang Prapatan, Jakarta Selatan 12790',
            'workshop_whatsapp' => '0857-2362-1482',
            'workshop_email' => 'suryaciptasolution80@gmail.com',
            'operational_hours' => 'Senin – Sabtu: 08.30 – 17.30 WIB',
            'service_area' => 'Jabodetabek & Sekitarnya (Jakarta Selatan, Depok, Tangerang Selatan)',
        ];
        foreach ($settings as $k => $v) {
            WorkshopSetting::setValue($k, $v);
        }
    }
}
