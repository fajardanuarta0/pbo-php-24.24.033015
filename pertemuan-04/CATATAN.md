CATATAN LAB 4
Static, Konstanta, dan Fitur OOP PHP 8

Perbandingan refactor class Mahasiswa dan Produk:
- Jumlah baris sebelum refactor: 69
- Jumlah baris sesudah refactor: 55
- Selisih baris: -14

Fitur yang diterapkan:
1. declare(strict_types=1)
2. Constructor promotion
3. Properti readonly pada NIM
4. Konstanta BATAS_SKS = 24
5. Static counter getJumlah()
6. Enum Semester
7. Enum Predikat dengan method label()

Catatan:
Perubahan NIM secara langsung akan menghasilkan Error karena properti
NIM dideklarasikan sebagai readonly. Contoh pengujian tersedia
sebagai komentar di index.php.