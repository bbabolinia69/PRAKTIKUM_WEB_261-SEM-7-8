# Pertemuan 2 — Catatan
## Yang sudah selesai
- Tabel: service_categories, services, branch_service_prices, payment_methods,
customers
- Model + relasi
- Seeder: 4 kategori, 9 layanan, 2 harga cabang SMD, 5 metode bayar, 5 pelanggan
- PricingService (prioritas harga cabang > base_price)
- CRUD lengkap untuk master data + pelanggan
- Akses master data: owner/admin_cabang; pelanggan: semua role
- Sidebar menu master data
- Feature test PricingServiceTest
## Catatan teknis
- Uang disimpan sebagai BIGINT integer rupiah.
- Harga cabang tidak boleh tumpang tindih untuk kombinasi cabang + layanan.
- Pertemuan 3 akan menyimpan snapshot harga di order_items.