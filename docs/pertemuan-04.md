# Pertemuan 4 — Catatan

## Yang sudah selesai
- Tabel `item_status_histories` (audit perubahan status item)
- Kolom `service_categories.production_stages` (JSON)
- ItemStatusService sebagai satu-satunya pintu transisi status
- ProductionController: papan produksi (kanban), detail per order, advance, regress, handover
- Auto: semua item ready → order ready; selain itu in_process
- Papan produksi: kolom per tahap, kartu per item
- Detail produksi: progress bar, timeline histori, tombol advance/regress
- orders.show menampilkan panel status produksi

## Aturan kunci
- Transisi hanya boleh maju 1 atau mundur 1 langkah.
- Regress wajib catatan.
- Order completed tidak ditimpa oleh refresh.
- Handover hanya saat status order = ready.

## TODO pertemuan berikutnya
- Modul pembayaran: DP, pelunasan, status partial/paid
- Sesi kas (buka/tutup)
