# Buku Tamu Kampus - Pertemuan 10 (minggu10)

Pemrograman Web Dasar, Sistem Informasi UDINUS
Nama: Alvindo Tata Ardiansyah
NIM: A12.2025.07418

## Tujuan

Melanjutkan form buku tamu dari minggu 9, lalu membuktikan bahwa server menjalankan PHP dan form bisa dikirim ke halaman penerima (`proses.php`).

## Isi folder

| Berkas | Keterangan |
|---|---|
| index.php | Form buku tamu (nama, email, pesan), modul hal. 8-9 |
| style.css | Tampilan form, modul hal. 10 |
| latihan.php | Latihan variabel, echo, dan if, modul hal. 14 |
| proses.php | Halaman penerima. Awalnya versi sementara (hal. 16), lalu dilanjutkan sampai membaca tiga isian POST (hal. 23-24) |
| cek-lingkungan.php | Alat bantu cek versi PHP dan mbstring (hanya untuk lokal) |

## Cara membuka

1. Jalankan XAMPP, lalu Start Apache.
2. Taruh folder ini di `C:\xampp\htdocs\minggu10`.
3. Buka `http://localhost/minggu10/index.php`.

## Sub bab 10.2 - Percobaan latihan.php

Tiap percobaan hanya mengubah satu nilai, kondisi `if` tidak diubah.

| Uji | Perubahan | Prediksi | Hasil aktual |
|---|---|---|---|
| W10-01 | jumlah 1, status aktif | Jumlah pesan: 1; Form siap | Sesuai: Jumlah pesan: 1; Form siap |
| W10-02 | jumlah diubah jadi 3 | Jumlah pesan: 3; Form siap | Sesuai: Jumlah pesan: 3; Form siap |
| W10-03 | jumlah 3, status diubah jadi tutup | Jumlah pesan: 3; Form ditutup | Sesuai: Jumlah pesan: 3; Form ditutup |

**Jejak W10-03.** Nilai `$status` sekarang string "tutup". Perbandingan `$status === "aktif"` bernilai false, jadi PHP masuk ke cabang `else` dan menampilkan "Form ditutup". Angka 3 tetap muncul karena berasal dari `$jumlah` yang di-echo di paragraf lain. Jadi dua hasil itu punya penyebab yang berbeda: angka dari variabel `$jumlah`, teks status dari hasil kondisi `if`.

**Diagnosis titik koma.** Titik koma di akhir `$jumlah = 1;` saya hapus sementara, lalu halaman dimuat ulang. Hasilnya parse error: `syntax error, unexpected variable "$status" on line 3`. PHP mengira baris `$jumlah = 1` belum selesai, lalu bertemu `$status` di baris berikutnya. Kalau error tidak tampil di browser, berarti `display_errors` mati di lab dan lokasi lognya perlu ditanyakan ke dosen. Titik koma sudah saya kembalikan, dan nilai akhir `latihan.php` kembali ke jumlah 1 dan status aktif.

Catatan kecil: kalau yang dihapus titik koma pada baris terakhir sebelum `?>`, PHP tidak error karena tag penutup `?>` sudah dianggap sebagai titik koma.

## Hasil form ke proses.php

Isian Rani, rani@example.com, dan Halo kampus dikirim lewat tombol Kirim. Browser berpindah ke `proses.php` dan menampilkan "Data berhasil diterima" beserta ketiga nilainya. Data hanya ditampilkan, tidak disimpan.

Uji tambahan pada `proses.php` versi akhir:

| Uji | Hasil |
|---|---|
| Pesan `<b>Halo</b>` | Tampil sebagai teks `<b>Halo</b>`, tidak jadi huruf tebal (karena `htmlspecialchars`) |
| Nama ` Rani ` (ada spasi tepi) | Tampil `Rani`, spasi dibuang oleh `trim` |
| Buka `proses.php` langsung dari address bar (GET) | Ditolak, status 405, pesan "Gunakan form untuk mengirim data." |

## Hasil cek-lingkungan.php

```
Versi PHP: 8.3.6
mbstring: tersedia
```

Pengujian di atas dijalankan dengan PHP 8.3.6 (server bawaan PHP). Di XAMPP laptop sendiri versinya bisa berbeda, jadi angka versi pada hasil cek-lingkungan.php disesuaikan dengan yang tampil di sana.

## Catatan

- `proses.php` sudah memakai versi lanjutan (hal. 23-24), jadi tidak lagi berupa halaman sementara "Halaman penerima sudah terbuka".
- `cek-lingkungan.php` hanya alat bantu lokal, bukan bagian wajib aplikasi akhir.
