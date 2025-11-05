# Manual Testing - Aplikasi Laundry Management System

## Informasi Umum
- **Nama Aplikasi**: Laundry Management System
- **Versi**: 1.0.0
- **Platform**: Web Application (Laravel)
- **Database**: MySQL/SQLite
- **Tanggal Testing**: {{ date('d/m/Y') }}

## User Accounts untuk Testing

### Admin
- **Username**: admin
- **Password**: password
- **Akses**: Full access ke semua fitur

### Kasir
- **Username**: kasir1
- **Password**: password
- **Akses**: Transaksi, Member, Laporan

### Owner
- **Username**: owner
- **Password**: password
- **Akses**: Laporan dan monitoring

## Test Cases

### 1. Authentication & Authorization

#### TC-001: Login Valid
**Tujuan**: Memastikan user dapat login dengan kredensial yang benar
**Langkah**:
1. Buka aplikasi di browser
2. Klik tombol login
3. Masukkan username dan password yang valid
4. Klik tombol "Login"

**Hasil yang Diharapkan**:
- [ ] User berhasil login
- [ ] Redirect ke dashboard sesuai role
- [ ] Session berhasil dibuat

#### TC-002: Login Invalid
**Tujuan**: Memastikan sistem menolak login dengan kredensial salah
**Langkah**:
1. Buka halaman login
2. Masukkan username/password yang salah
3. Klik tombol "Login"

**Hasil yang Diharapkan**:
- [ ] Pesan error ditampilkan
- [ ] User tetap di halaman login
- [ ] Tidak ada session yang dibuat

#### TC-003: Logout
**Tujuan**: Memastikan user dapat logout dengan benar
**Langkah**:
1. Login sebagai user yang valid
2. Klik dropdown user di kanan atas
3. Klik "Logout"

**Hasil yang Diharapkan**:
- [ ] User berhasil logout
- [ ] Redirect ke halaman login
- [ ] Session dihapus

### 2. Dashboard

#### TC-004: Dashboard Admin
**Tujuan**: Memastikan dashboard admin menampilkan data yang benar
**Langkah**:
1. Login sebagai admin
2. Periksa tampilan dashboard

**Hasil yang Diharapkan**:
- [ ] Menampilkan statistik outlet, user, paket, transaksi
- [ ] Menampilkan transaksi terbaru
- [ ] Menu sidebar sesuai dengan role admin
- [ ] Aksi cepat tersedia

#### TC-005: Dashboard Kasir
**Tujuan**: Memastikan dashboard kasir menampilkan data yang relevan
**Langkah**:
1. Login sebagai kasir
2. Periksa tampilan dashboard

**Hasil yang Diharapkan**:
- [ ] Menampilkan statistik transaksi hari ini
- [ ] Menampilkan member dan status pembayaran
- [ ] Menu terbatas sesuai role kasir
- [ ] Informasi outlet ditampilkan

#### TC-006: Dashboard Owner
**Tujuan**: Memastikan dashboard owner menampilkan data monitoring
**Langkah**:
1. Login sebagai owner
2. Periksa tampilan dashboard

**Hasil yang Diharapkan**:
- [ ] Menampilkan statistik pendapatan
- [ ] Menampilkan pendapatan per outlet
- [ ] Transaksi terbaru dari semua outlet
- [ ] Menu laporan tersedia

### 3. CRUD Outlet (Admin Only)

#### TC-007: Tambah Outlet
**Tujuan**: Memastikan admin dapat menambah outlet baru
**Langkah**:
1. Login sebagai admin
2. Klik "Kelola Outlet" di sidebar
3. Klik "Tambah Outlet"
4. Isi form dengan data valid
5. Klik "Simpan Outlet"

**Hasil yang Diharapkan**:
- [ ] Outlet berhasil ditambahkan
- [ ] Redirect ke daftar outlet
- [ ] Pesan sukses ditampilkan
- [ ] Data outlet muncul di tabel

#### TC-008: Edit Outlet
**Tujuan**: Memastikan admin dapat mengedit data outlet
**Langkah**:
1. Dari daftar outlet, klik tombol edit
2. Ubah data yang diperlukan
3. Klik "Simpan Outlet"

**Hasil yang Diharapkan**:
- [ ] Data outlet berhasil diupdate
- [ ] Perubahan tersimpan di database
- [ ] Pesan sukses ditampilkan

#### TC-009: Hapus Outlet
**Tujuan**: Memastikan admin dapat menghapus outlet
**Langkah**:
1. Dari daftar outlet, klik tombol hapus
2. Konfirmasi penghapusan

**Hasil yang Diharapkan**:
- [ ] Outlet berhasil dihapus
- [ ] Data tidak muncul lagi di daftar
- [ ] Pesan sukses ditampilkan

### 4. CRUD Member

#### TC-010: Tambah Member
**Tujuan**: Memastikan admin/kasir dapat menambah member baru
**Langkah**:
1. Login sebagai admin atau kasir
2. Klik "Kelola Member" di sidebar
3. Klik "Tambah Member"
4. Isi form dengan data valid
5. Klik "Simpan Member"

**Hasil yang Diharapkan**:
- [ ] Member berhasil ditambahkan
- [ ] Data member muncul di daftar
- [ ] Validasi form berfungsi

#### TC-011: Edit Member
**Tujuan**: Memastikan data member dapat diupdate
**Langkah**:
1. Dari daftar member, klik tombol edit
2. Ubah data yang diperlukan
3. Klik "Simpan Member"

**Hasil yang Diharapkan**:
- [ ] Data member berhasil diupdate
- [ ] Perubahan tersimpan

#### TC-012: Hapus Member
**Tujuan**: Memastikan member dapat dihapus
**Langkah**:
1. Dari daftar member, klik tombol hapus
2. Konfirmasi penghapusan

**Hasil yang Diharapkan**:
- [ ] Member berhasil dihapus
- [ ] Data tidak muncul lagi

### 5. Laporan

#### TC-013: Lihat Laporan
**Tujuan**: Memastikan laporan dapat dilihat dengan filter
**Langkah**:
1. Login sebagai admin/kasir/owner
2. Klik "Laporan" di sidebar
3. Set filter tanggal dan outlet
4. Klik "Filter"

**Hasil yang Diharapkan**:
- [ ] Data transaksi ditampilkan sesuai filter
- [ ] Statistik sesuai dengan periode yang dipilih
- [ ] Tabel responsive dan mudah dibaca

#### TC-014: Export Laporan
**Tujuan**: Memastikan laporan dapat diekspor ke CSV
**Langkah**:
1. Dari halaman laporan, klik "Export CSV"
2. Periksa file yang didownload

**Hasil yang Diharapkan**:
- [ ] File CSV berhasil didownload
- [ ] Data lengkap dan sesuai format
- [ ] Nama file sesuai dengan timestamp

### 6. Responsiveness & UI/UX

#### TC-015: Responsive Design
**Tujuan**: Memastikan aplikasi responsif di berbagai ukuran layar
**Langkah**:
1. Buka aplikasi di desktop (1920x1080)
2. Resize browser ke tablet (768x1024)
3. Resize browser ke mobile (375x667)

**Hasil yang Diharapkan**:
- [ ] Layout menyesuaikan ukuran layar
- [ ] Menu sidebar responsive
- [ ] Tabel dapat di-scroll horizontal
- [ ] Tombol dan form tetap mudah digunakan

#### TC-016: Navigation
**Tujuan**: Memastikan navigasi berfungsi dengan baik
**Langkah**:
1. Klik berbagai menu di sidebar
2. Periksa breadcrumb dan navigasi

**Hasil yang Diharapkan**:
- [ ] Semua menu dapat diklik
- [ ] Redirect ke halaman yang benar
- [ ] Menu aktif ter-highlight
- [ ] Back button berfungsi

### 7. Security & Validation

#### TC-017: Access Control
**Tujuan**: Memastikan akses sesuai dengan role
**Langkah**:
1. Login sebagai kasir
2. Coba akses URL admin langsung
3. Login sebagai owner
4. Coba akses fitur yang tidak diizinkan

**Hasil yang Diharapkan**:
- [ ] Kasir tidak dapat akses fitur admin
- [ ] Owner hanya dapat akses laporan
- [ ] Error 403 untuk akses tidak diizinkan

#### TC-018: Form Validation
**Tujuan**: Memastikan validasi form berfungsi
**Langkah**:
1. Submit form dengan data kosong
2. Submit form dengan format salah
3. Submit form dengan data yang terlalu panjang

**Hasil yang Diharapkan**:
- [ ] Pesan error ditampilkan untuk field kosong
- [ ] Validasi format (email, telepon) berfungsi
- [ ] Validasi panjang karakter berfungsi

### 8. Performance

#### TC-019: Loading Time
**Tujuan**: Memastikan aplikasi load dengan cepat
**Langkah**:
1. Buka aplikasi dan catat waktu loading
2. Navigasi antar halaman
3. Periksa dengan data banyak

**Hasil yang Diharapkan**:
- [ ] Halaman load dalam < 3 detik
- [ ] Navigasi antar halaman cepat
- [ ] Data besar tetap responsif

### 9. Error Handling

#### TC-020: Error Pages
**Tujuan**: Memastikan error handling yang baik
**Langkah**:
1. Akses URL yang tidak ada
2. Coba operasi yang menyebabkan error
3. Periksa log aplikasi

**Hasil yang Diharapkan**:
- [ ] Error 404 ditampilkan dengan baik
- [ ] Error 500 ditampilkan dengan baik
- [ ] Log error tersimpan
- [ ] User mendapat feedback yang jelas

## Summary Testing

### Total Test Cases: 20
### Passed: ___ / 20
### Failed: ___ / 20
### Pass Rate: ___%

## Issues Found

### Critical Issues:
1. 
2. 

### Major Issues:
1. 
2. 

### Minor Issues:
1. 
2. 

## Recommendations:
1. 
2. 
3. 

## Tester Information:
- **Nama Tester**: ________________
- **Tanggal Testing**: ________________
- **Browser Used**: ________________
- **OS**: ________________

---
**Note**: Checklist ini harus diisi untuk setiap test case. Centang [ ] jika test case berhasil, kosongkan jika gagal.
