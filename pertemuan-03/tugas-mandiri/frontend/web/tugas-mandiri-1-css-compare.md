\# Laporan Tugas Mandiri 1

\## Membandingkan Dua Pendekatan Penataan Kartu



\*\*Nama:\*\* Mohammad Faruq  

\*\*NIM:\*\* 202520080  

\*\*Program Studi:\*\* Informatika



\### 1. Pendekatan Component CSS



Pada pendekatan ini, desain kartu profil dibuat menggunakan CSS sendiri di dalam tag `<style>`. Beberapa class yang digunakan adalah `.card` dan `.btn`.



Kelebihannya adalah tampilan dapat diatur secara bebas dan aturan CSS bisa digunakan kembali melalui class yang sudah dibuat.



\### 2. Pendekatan Utility CSS



Pada pendekatan ini, desain kartu profil dibuat menggunakan Tailwind CSS melalui CDN. Contoh class yang digunakan adalah `bg-white`, `rounded-xl`, `shadow-lg`, dan `text-center`.



Kelebihannya adalah proses membuat tampilan lebih cepat karena tidak perlu menulis aturan CSS sendiri satu per satu.



\### 3. Perbandingan



| Aspek | Component CSS | Utility CSS |

|---|---|---|

| Cara penulisan | Membuat aturan CSS sendiri | Menggunakan class Tailwind |

| Jumlah CSS | Sekitar 40 baris CSS tidak kosong | Tidak menulis CSS sendiri |

| Jumlah utility class | Tidak menggunakan Tailwind | 32 class |

| Pengaturan tampilan | Lebih bebas | Menggunakan class yang tersedia |

| Perubahan tema | Mengubah aturan CSS | Mengganti class yang digunakan |

| Kemudahan | Perlu memahami CSS | Lebih praktis setelah mengenal class Tailwind |



\### 4. Pengujian Responsif



Kedua halaman sudah diuji menggunakan browser pada ukuran layar laptop dan ukuran layar HP 360 × 800 piksel.



Hasil pengujian menunjukkan kartu profil tetap terlihat dengan baik pada kedua ukuran layar dan tidak menimbulkan scroll horizontal.



\### 5. Kesimpulan



Menurut saya, Component CSS lebih cocok digunakan untuk halaman yang memiliki desain khusus dan membutuhkan pengaturan CSS secara bebas.



Sedangkan Utility CSS lebih cocok digunakan untuk membuat halaman seperti dashboard, halaman profil, dan tampilan aplikasi yang membutuhkan proses pengembangan lebih cepat.



Saya lebih memilih Utility CSS karena penulisan tampilannya lebih praktis dan perubahan desain dapat dilakukan langsung melalui class Tailwind.

&#x20;

\### 6. Dokumentasi Screenshot



1\. `component-laptop.png`

2\. `component-mobile.png`

3\. `utility-laptop.png`

4\. `utility-mobile.png`



