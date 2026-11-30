# Dokumentasi Desain Sistem & Rekayasa Perangkat Lunak
## Sistem Informasi POS & Akuntansi — Pabrik Tahu Tempe Mang Odoy

Dokumen ini diekstrak langsung dari sumber diagram resmi draw.io:
[Tautan Draw.io Sumber](https://app.diagrams.net/#G1UMcRh8-KCIP9VhJ4Nx9JD730_BWyIuYY) (File lokal tersimpan di `docs/diagram-sistem.drawio`).

---

### 1. Diagram Proses Bisnis Berjalan

Proses bisnis menggambarkan interaksi operasional antara 4 pihak: **Supplier Bahan Baku (Kedelai & Kayu)**, **Pemilik**, **Pegawai**, dan **Pelanggan**.

```mermaid
flowchart TD
    subgraph Supplier_Bahan["Supplier Bahan Baku"]
        S1["Menerima permintaan pengiriman kedelai / kayu"]
        S2["Mengirim bahan baku ke pabrik"]
    end

    subgraph Pemilik_Alur["Pemilik Pabrik"]
        P1["Cek ketersediaan stok kedelai & kayu"]
        P2["Pesan kedelai / kayu ke supplier"]
        P3["Terima bahan baku & verifikasi kuantitas"]
        P4["Menerima pesanan tahu & tempe (langsung / via WA)"]
        P5["Mencatat penerimaan pembayaran"]
        P6["Mencatat pembukuan harian, mingguan, bulanan"]
        P7["Penggajian karyawan"]
    end

    subgraph Pegawai_Alur["Pegawai Produksi & Distribusi"]
        E1["Mulai produksi harian"]
        E2["Menyiapkan kacang kedelai"]
        E3["Memasukkan kedelai ke mesin giling & peragian tempe"]
        E4["Mengambil sari/susu kedelai & rebus"]
        E5["Mencetak tempe & menggoreng tahu"]
        E6["Menjual & mendistribusikan tahu tempe ke pasar/pelanggan"]
    end

    subgraph Pelanggan_Alur["Pelanggan / Mitra Warung"]
        C1["Memesan tahu & tempe (via WA atau langsung di pasar)"]
        C2["Menerima pesanan tahu & tempe"]
        C3["Membayar tunai langsung atau piutang/bon warung"]
    end

    E1 --> P1
    P1 -- "Stok menipis" --> P2
    P2 --> S1 --> S2 --> P3
    P1 -- "Stok cukup" --> E2
    E2 --> E3 --> E4 --> E5 --> E6
    C1 --> P4
    P4 --> E6
    E6 --> C2 --> C3
    C3 --> P5 --> P6
    P6 --> P7
```

---

### 2. Use Case Diagram

Sistem memiliki satu aktor utama yaitu **Pemilik** dengan 15 use case terstruktur:

- **Aktor**: `Pemilik`
- **Use Case Inti**:
  - `UC-00`: Login
  - `UC-01`: Dashboard
  - `UC-02`: Kelola Modal
  - `UC-03`: Kelola Penjualan
  - `UC-04`: Kelola Produk
  - `UC-05`: Kelola Pelanggan
  - `UC-06`: Kelola Pengeluaran
  - `UC-07`: Kelola Piutang
  - `UC-08`: Pesan Bahan Baku
  - `UC-09`: Laporan (Membuka menu pemilihan laporan)
    - `UC-10`: Laporan Penjualan *(<<extend>> ke UC-09)*
    - `UC-11`: Laporan Pengeluaran *(<<extend>> ke UC-09)*
    - `UC-12`: Laporan Piutang *(<<extend>> ke UC-09)*
  - `UC-13`: Cetak Laporan *(<<extend>> ke Laporan)*
  - `UC-14`: Logout

---

### 3. Class Diagram

Struktur relasi data dan pemodelan objek sistem:

```mermaid
classDiagram
    class Kontak {
        #String nama
        #String no_telepon
        #String alamat
        +getInfoKontak() String
        +setInfoKontak(nama, noTelepon, alamat) void
    }

    class Transaksi {
        #String id_transaksi
        #Date tanggal
        #Double total
        #String keterangan
        #String id_akun
        +getInfoTransaksi() String
        +setDataTransaksi(tanggal, total, ket) void
    }

    class Akun {
        -String id_akun
        -String username
        -String password
        -String nama_lengkap
        -String role
        +getAkun(username) Akun
        +validasiPassword(password) Boolean
    }

    class Supplier {
        -String id_supplier
        +getDaftarSupplier() List
        +getSupplierById(idSupplier) Supplier
        +simpanPerubahanSupplier(dataSupplier) Boolean
    }

    class Pelanggan {
        -String id_pelanggan
        +getDaftarPelanggan() List
        +simpanPerubahanPelanggan(dataPelanggan) Boolean
    }

    class Produk {
        -String id_produk
        -String nama_produk
        -Double harga_jual
        -Int stok
        -String satuan
        +getDaftarProduk() List
        +simpanPerubahanProduk(dataProduk) Boolean
        +kurangiStok(idProduk, jumlah) Boolean
    }

    class Modal {
        -String id_modal
        -Date tanggal
        -Double jumlah
        -String keterangan
        -String id_akun
        +getDaftarModal() List
        +simpanPerubahanModal(dataModal) Boolean
        +getTotalModal() Double
    }

    class Penjualan {
        -String id_pelanggan
        -String status_pembayaran
        +getDaftarPenjualan() List
        +simpanPenjualan(dataPenjualan) Boolean
        +getPenjualanByPeriode(periode) List
        +getTotalPenjualan() Double
        +cekPemakaianProduk(idProduk) Boolean
    }

    class DetailPenjualan {
        -String id_detail
        -String id_penjualan
        -String id_produk
        -Int jumlah
        -Double subtotal
        +simpanDetail(dataDetail) void
        +getDetailByPenjualan(idPenjualan) List
        +hitungSubtotal() Double
    }

    class Pengeluaran {
        -String kategori_pengeluaran
        +getDaftarPengeluaran() List
        +simpanPerubahanPengeluaran(dataPengeluaran) Boolean
        +getPengeluaranByPeriode(periode) List
        +getTotalPengeluaran() Double
    }

    class Piutang {
        -String id_piutang
        -String id_penjualan
        -String id_pelanggan
        -Double total_piutang
        -Double sisa_piutang
        -String status
        +getDaftarPiutang() List
        +getDetailPiutang(idPiutang) Piutang
        +simpanPembayaran(idPiutang, jumlah) Boolean
        +ubahStatusLunas(idPiutang) Boolean
        +getTotalPiutang() Double
        +cekPiutangPelanggan(idPelanggan) Boolean
    }

    class PesananBahanBaku {
        -String id_pesanan
        -Date tanggal_pesan
        -String id_supplier
        -String nama_bahan_baku
        -Int jumlah
        -String status_pesanan
        -String id_akun
        +getDaftarPesanan() List
        +simpanPesanan(dataPesanan) Boolean
    }

    Kontak <|-- Supplier : warisan
    Kontak <|-- Pelanggan : warisan
    Transaksi <|-- Penjualan : warisan
    Transaksi <|-- Pengeluaran : warisan

    Supplier "1" --> "0..*" PesananBahanBaku : memasok
    Akun "1" --> "0..*" PesananBahanBaku : membuat
    Akun "1" --> "0..*" Modal : mencatat
    Akun "1" --> "0..*" Transaksi : mengelola
    Pelanggan "1" --> "0..*" Penjualan : melakukan
    Penjualan "1" *-- "1..*" DetailPenjualan : terdiri dari
    Produk "1" --> "0..*" DetailPenjualan : termuat
    Penjualan "1" --> "0..1" Piutang : menimbulkan
    Pelanggan "1" --> "0..*" Piutang : memiliki
```

---

### 4. Daftar Sequence Diagram Terimplementasi

Seluruh 15 sequence diagram di bawah ini telah terhubung ke controller dan rute Laravel yang sesuai:

1. **Sequence Login (`UC-00`)**: `AuthController@showLogin`, `AuthController@login`
2. **Sequence Dashboard (`UC-01`)**: `DashboardController@index`
3. **Sequence Kelola Modal (`UC-02`)**: `CapitalController@index`, `store`, `update`, `destroy`
4. **Sequence Kelola Penjualan (`UC-03`)**: `PosController@index`, `checkout`, `showReceipt`
5. **Sequence Kelola Produk (`UC-04`)**: `ProductController@index`, `store`, `update`, `destroy`
6. **Sequence Kelola Pelanggan (`UC-05`)**: `CustomerController@index`, `store`, `update`, `destroy`
7. **Sequence Kelola Pengeluaran (`UC-06`)**: `ExpenseController@index`, `store`, `update`, `destroy`
8. **Sequence Kelola Piutang (`UC-07`)**: `ReceivableController@index`, `storeDebt`, `storePayment`
9. **Sequence Pesan Bahan Baku & Supplier (`UC-08`)**: `RawMaterialOrderController@index`, `storeOrder`, `updateOrderStatus`, `storeSupplier`, `updateSupplier`, `destroySupplier`
10. **Sequence Laporan (`UC-09`)**: `ReportController@index`
11. **Sequence Laporan Penjualan (`UC-10`)**: `ReportController@index?tab=penjualan`
12. **Sequence Laporan Pengeluaran (`UC-11`)**: `ReportController@index?tab=pengeluaran`
13. **Sequence Laporan Piutang (`UC-12`)**: `ReportController@index?tab=piutang`
14. **Sequence Cetak Laporan (`UC-13`)**: `ReportController@print`
15. **Sequence Logout (`UC-14`)**: `AuthController@logout`
