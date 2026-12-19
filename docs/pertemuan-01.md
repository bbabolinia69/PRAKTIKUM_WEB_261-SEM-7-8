# Pertemuan 1 — Catatan
## Yang sudah selesai
- Instalasi Laravel + Breeze
- Tabel: branches, roles, users (role_id, is_active), user_branch
- Model: Branch, Role, User (relasi)
- Seeder: RoleSeeder, BranchSeeder, UserSeeder
- Middleware: SetActiveBranch
- Service: BranchContext
- Layout: sidebar, header dengan branch selector
- Dashboard dasar
- Route: /dashboard, /branch/switch
- Feature test: BranchScopeTest
## Akun demo
- owner@laundry.test / password
- admin.bjm@laundry.test / password
- kasir.bjm@laundry.test / password
- kasir.smd@laundry.test / password
## Catatan
- Branch scope wajib diterapkan di query berikutnya lewat `BranchContext::scope()`.
- Menu order, produksi, pembayaran aktif pada pertemuan berikutnya.
 