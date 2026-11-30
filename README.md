# Sistem Informasi POS & Akuntansi — Tahu Tempe Mang Odoy

Sistem Informasi Point of Sales (POS), Pembukuan Kas Harian, Kontrol Piutang Warung Langganan, dan Manajemen Bahan Baku & Supplier untuk Pabrik Tahu Tempe Mang Odoy.

Dibangun dengan arsitektur **Laravel 12**, basis data **SQLite**, dan antarmuka responsif berbasis Airbnb Design System dengan nuansa warna artisanal tahu dan tempe.

---

## 📑 Daftar Isi

- [Dokumentasi UML & Arsitektur](#-dokumentasi-uml--arsitektur)
  - [1. Proses Bisnis](#1-proses-bisnis-berjalan)
  - [2. Use Case Diagram](#2-use-case-diagram)
  - [3. Class Diagram](#3-class-diagram)
  - [4. Sequence Diagram](#4-sequence-diagram-terintegrasi)
- [Fitur Utama Sistem](#-fitur-utama-sistem)
- [Nuansa Desain & Interaksi Modern](#-nuansa-desain--interaksi-modern)
- [Panduan Instalasi & Menjalankan](#-panduan-instalasi--menjalankan)
- [Akun Pengguna Default](#-akun-pengguna-default)
- [Automated Testing](#-automated-testing)
- [Struktur Direktori](#-struktur-direktori-utama)

---

## 📐 Dokumentasi UML & Arsitektur

Dokumentasi sistem ini merujuk langsung pada diagram resmi draw.io:
- **Tautan Online**: [Diagram Resmi Draw.io](https://app.diagrams.net/#G1UMcRh8-KCIP9VhJ4Nx9JD730_BWyIuYY)
- **File Sumber Lokal**: `docs/diagram-sistem.drawio`
- **Detail Dokumentasi Lengkap**: [docs/ARSITEKTUR_SISTEM.md](docs/ARSITEKTUR_SISTEM.md)

### 1. Proses Bisnis Berjalan

Operasional pabrik melibatkan empat entitas utama: Supplier Bahan Baku, Pemilik Pabrik, Pegawai Produksi, dan Pelanggan/Mitra Warung.

```mermaid
flowchart TD
    subgraph Supplier["Supplier Bahan Baku"]
        S1["Menerima pesanan kedelai / kayu"]
        S2["Mengirim bahan baku ke pabrik"]
    end

    subgraph Pemilik["Pemilik Pabrik"]
        P1["Pantau stok bahan baku"]
        P2["Pesan kedelai / kayu ke supplier"]
        P3["Terima barang & konfirmasi penerimaan"]
        P4["Terima pesanan pelanggan (langsung / via WA)"]
        P5["Catat penerimaan pembayaran & piutang"]
        P6["Pembukuan harian, mingguan, dan bulanan"]
    end

    subgraph Pegawai["Pegawai Produksi & Distribusi"]
        E1["Mulai produksi harian"]
        E2["Penggilingan kedelai, peragian tempe & rebusan sari kedelai"]
        E3["Pencetakan tempe & penggorengan tahu"]
        E4["Kirim dan jual produk ke pasar / pelanggan"]
    end

    subgraph Pelanggan["Pelanggan / Mitra Warung"]
        C1["Pesan tahu & tempe"]
        C2["Terima barang"]
        C3["Bayar tunai langsung atau piutang/bon warung"]
    end

    P1 -->|Stok menipis| P2
    P2 --> S1 --> S2 --> P3
    P1 -->|Stok aman| E1
    E1 --> E2 --> E3 --> E4
    C1 --> P4
    P4 --> E4
    E4 --> C2 --> C3
    C3 --> P5 --> P6
```

### 2. Use Case Diagram

Sistem memiliki satu aktor utama yaitu **Pemilik** dengan 15 use case:

| Kode | Nama Use Case | Relasi / Tipe | Handler / Controller |
| :--- | :--- | :--- | :--- |
| **UC-00** | Login | Base | `AuthController@showLogin`, `AuthController@login` |
| **UC-01** | Dashboard | Base | `DashboardController@index` |
| **UC-02** | Kelola Modal | Base | `CapitalController` (Index, Store, Update, Destroy) |
| **UC-03** | Kelola Penjualan | Base | `PosController` (Index, Checkout, Nota) |
| **UC-04** | Kelola Produk | Base | `ProductController` (Index, Store, Update, Destroy) |
| **UC-05** | Kelola Pelanggan | Base | `CustomerController` (Index, Store, Update, Destroy) |
| **UC-06** | Kelola Pengeluaran | Base | `ExpenseController` (Index, Store, Update, Destroy) |
| **UC-07** | Kelola Piutang | Base | `ReceivableController` (Index, Catat Utang, Catat Bayar) |
| **UC-08** | Pesan Bahan Baku | Base | `RawMaterialOrderController` (Order, Status, CRUD Supplier) |
| **UC-09** | Laporan | Base | `ReportController@index` |
| **UC-10** | Laporan Penjualan | `<<extend>>` UC-09 | `ReportController@index` (Tab Penjualan) |
| **UC-11** | Laporan Pengeluaran | `<<extend>>` UC-09 | `ReportController@index` (Tab Pengeluaran) |
| **UC-12** | Laporan Piutang | `<<extend>>` UC-09 | `ReportController@index` (Tab Piutang) |
| **UC-13** | Cetak Laporan | `<<extend>>` Laporan | `ReportController@print` (Format Resmi Kertas / PDF) |
| **UC-14** | Logout | Base | `AuthController@logout` |

### 3. Class Diagram

Relasi antar kelas dan entitas data:

```mermaid
classDiagram
    class Kontak {
        #String nama
        #String no_telepon
        #String alamat
    }
    class Transaksi {
        #String id_transaksi
        #Date tanggal
        #Double total
        #String keterangan
    }
    class Supplier {
        -String id_supplier
        -String jenis_bahan
    }
    class Pelanggan {
        -String id_pelanggan
        -Double total_piutang
    }
    class Produk {
        -String id_produk
        -String nama_produk
        -Double harga_jual
        -Int stok
    }
    class Penjualan {
        -String id_pelanggan
        -String status_pembayaran
    }
    class DetailPenjualan {
        -Int jumlah
        -Double subtotal
    }
    class Pengeluaran {
        -String kategori_pengeluaran
    }
    class Piutang {
        -Double total_piutang
        -Double sisa_piutang
        -String status
    }
    class PesananBahanBaku {
        -String status_pesanan
        -Double estimasi_biaya
    }

    Kontak <|-- Supplier
    Kontak <|-- Pelanggan
    Transaksi <|-- Penjualan
    Transaksi <|-- Pengeluaran

    Supplier "1" --> "0..*" PesananBahanBaku : memasok
    Pelanggan "1" --> "0..*" Penjualan : melakukan
    Penjualan "1" *-- "1..*" DetailPenjualan : terdiri dari
    Produk "1" --> "0..*" DetailPenjualan : termuat
    Penjualan "1" --> "0..1" Piutang : menimbulkan
    Pelanggan "1" --> "0..*" Piutang : memiliki
```

### 4. Sequence Diagram Terintegrasi

Seluruh 15 sequence diagram diuji dan terintegrasi penuh:
- Alur login dan validasi password terenkripsi.
- Alur dashboard dengan penarikan ringkasan KPI kas, piutang, dan stok.
- Alur kasir POS dengan opsi bayar tunai (kembalian otomatis) dan piutang/bon pelanggan.
- Alur pemesanan bahan baku dengan penambahan stok otomatis dan pencatatan kas keluar saat status menjadi "Diterima".
- Alur kelola supplier lengkap (tambah, edit data kontak, hapus dengan proteksi integritas pesanan).
- Alur penguncian scroll modal (`overscroll-contain`, penonaktifan scroll latar belakang dan sinkronisasi Lenis smooth scroll).

---

## 📦 Fitur Utama Sistem

1. **Dashboard Usaha Terintegrasi**
   - KPI harian: Pemasukan hari ini, pengeluaran bahan baku, total piutang aktif, dan estimasi laba kotor.
   - Peringatan dini jatuh tempo piutang warung langganan.

2. **Kasir POS Cepat & Cetak Struk Terkontrol**
   - Mendukung pemilihan pelanggan mitra atau umum.
   - Perhitungan diskon dan multi-metode pembayaran (Tunai, Piutang Bon, Transfer).
   - Modal konfirmasi cetak struk (opsional, tidak memaksa print otomatis).

3. **Buku Piutang & Bon Warung Pasar**
   - Catat piutang baru langsung dari kasir atau form manual.
   - Rekam riwayat cicilan/pembayaran parsial hingga lunas.
   - Status visual jatuh tempo: *Lunas*, *Belum Jatuh Tempo*, *Besok Tempo*, *Jatuh Tempo*.

4. **Pemesanan Bahan Baku & Kelola Supplier**
   - Kontrol stok kedelai, kayu bakar, ragi, dan bumbu.
   - Manajemen pemasok/supplier (tambah, edit, hapus).
   - Otomatisasi penerimaan barang: saat pesanan berstatus *diterima*, stok gudang bertambah dan pengeluaran kas otomatis tercatat.

5. **Pencatatan Modal & Pengeluaran**
   - Pencatatan setoran dan penarikan modal pemilik.
   - Rekam beban operasional pabrik per kategori.

6. **Laporan & Cetak Rekapitulasi**
   - Filter periode: Harian, Mingguan, Bulanan, dan Kustom.
   - Tab Penjualan, Pengeluaran, dan Piutang.
   - Tampilan cetak resmi siap pakai untuk arsip fisik dan audit keuangan.

---

## 🎨 Nuansa Desain & Interaksi Modern

- **Palet Warna Airbnb Bersih**: Latar belakang putih bersih (`#ffffff`), kartu abu lembut (`#f7f7f7`), garis pembatas rapi (`#ebebeb`), serta aksen merah Airbnb (`#ff385c`).
- **Smooth Scroll & Micro-Animations**: Didukung oleh GSAP, ScrollTrigger, dan Lenis smooth scroll yang responsif terhadap preferensi aksesibilitas pengguna (`prefers-reduced-motion`).
- **Modal Scroll Lock**: Dialog dan form modal menggunakan `overscroll-contain` dan penguncian scroll layar belakang agar pengalaman interaksi tidak bocor ke halaman utama.

---

## 🚀 Panduan Instalasi & Menjalankan

### Kebutuhan Sistem:
- PHP >= 8.2 (Disarankan PHP 8.4)
- Composer
- SQLite3
- Node.js (Opsional jika ingin rebuild aset)

### Langkah Instalasi:

1. **Clone repositori**:
   ```bash
   git clone <url-repo-anda>
   cd "POS Akuntansi"
   ```

2. **Install dependensi PHP**:
   ```bash
   composer install
   ```

3. **Konfigurasi Environment**:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Migrasi dan Seeder Database**:
   ```bash
   touch database/database.sqlite
   php artisan migrate --seed
   ```

5. **Jalankan Server Lokal**:
   ```bash
   php artisan serve
   ```

6. Buka browser pada alamat:
   👉 **http://127.0.0.1:8000**

---

## 👤 Akun Pengguna Default

| Field | Keterangan |
| :--- | :--- |
| **Username** | `admin` |
| **Password** | `2803` |
| **Kode Pemulihan Reset** | `ODOY-2026-RESET` |
| **Role** | Pemilik (Owner) |

---

## 🧪 Automated Testing

Aplikasi memiliki pengujian menyeluruh menggunakan PHPUnit:

```bash
php artisan test
```

Semua 11 skenario pengujian utama (99 assertions) terverifikasi lolos:
- Autentikasi, pergantian password, dan reset password via kode pemulihan.
- Transaksi kasir tunai dan kalkulasi kembalian.
- Penjualan piutang bon, mutasi saldo piutang, dan pencatatan cicilan.
- Kelola modal dan pengeluaran.
- Pemesanan bahan baku, auto-increment stok, dan integrasi pengeluaran kas.
- Kelola supplier (simpan, perbarui, dan hapus).
- Cetak nota kasir dan cetak laporan keuangan.

---

## 📁 Struktur Direktori Utama

```text
POS Akuntansi/
├── app/
│   ├── Http/Controllers/    # Auth, Dashboard, Pos, Product, Customer, Expense, Capital, Receivable, RawMaterialOrder, Report
│   └── Models/              # User, Product, Customer, Transaction, DetailTransaction, Expense, Capital, Supplier, RawMaterial, etc.
├── database/
│   ├── migrations/          # Skema tabel database SQLite
│   └── seeders/             # Data awal produk, supplier, dan akun pemilik
├── docs/
│   ├── ARSITEKTUR_SISTEM.md # Dokumentasi detail Use Case, Sequence, Class, dan Proses Bisnis
│   └── diagram-sistem.drawio # File draw.io sumber diagram
├── public/
│   ├── css/                 # app.css, print.css, receipt.css
│   └── js/                  # app.js, pos.js, materials.js, products.js, customers.js, password-toggle.js, etc.
├── resources/
│   └── views/               # Blade templates terstruktur (kasir, modal, bahan baku, piutang, laporan, layout)
├── routes/
│   └── web.php              # Rute terdaftar sesuai use case UML
└── tests/
    └── Feature/PosSystemTest.php # Automated feature tests
```

---

Dikelola untuk operasional **Pabrik Tahu Tempe Mang Odoy**.
