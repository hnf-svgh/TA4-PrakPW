# 📚 Sistem Manajemen Kontak Sederhana (PHP Session & Bootstrap)

Aplikasi web sederhana untuk mengelola daftar kontak (CRUD) yang memanfaatkan **PHP Session** sebagai pengganti *database* (non-persisten). Tampilan antarmuka menggunakan **Bootstrap 5** agar responsif dan modern.

## 🌟 Fitur Utama

* **Session Management:** Login dan Logout sederhana untuk mengamankan akses ke daftar kontak.
* **Data Non-Persisten:** Data kontak disimpan dalam variabel sesi PHP (`$_SESSION['contacts']`). Data akan **hilang** setelah sesi browser ditutup atau *logout*.
* **CRUD (Create, Read, Update, Delete):**
    * **Tambah Kontak (`add_contact.php`):** *Form* input dengan validasi sisi server (Nama, Telepon, Email).
    * **Daftar Kontak (`dashboard.php`):** Menampilkan semua kontak dalam bentuk tabel yang rapi.
    * **Edit Kontak (`edit_contact.php`):** Mengubah detail kontak yang sudah ada.
    * **Hapus Kontak (`delete_contact.php`):** Menghapus kontak dari daftar.
* **Antarmuka Responsif:** Menggunakan [Bootstrap 5 CDN](https://getbootstrap.com/) untuk tampilan yang *mobile-friendly*.

## ⚙️ Persyaratan Sistem

Untuk menjalankan aplikasi ini, Anda memerlukan lingkungan server yang mendukung PHP:

1.  **Web Server:** Apache, Nginx, atau sejenisnya.
2.  **PHP:** Versi 7.x atau lebih tinggi.
3.  **Local Environment:** XAMPP, Laragon, WAMP, atau MAMP direkomendasikan.

## 🚀 Cara Instalasi dan Menjalankan

1.  **Siapkan Lingkungan Lokal:** Pastikan server lokal Anda (misalnya XAMPP) berjalan.
2.  **Pindahkan File:** Letakkan semua file PHP dan CSS ke dalam direktori *root* server lokal Anda (misalnya, folder `htdocs/contact-manager`).
3.  **Akses Aplikasi:** Buka browser dan akses aplikasi melalui URL lokal Anda:
    ```
    http://localhost/contact-manager/
    ```
4.  **Login:** Anda akan diarahkan ke halaman *login* (`index.php`). Masukkan *username* dan *password* **apapun** untuk masuk.

---

## 📂 Struktur File Proyek

| File | Deskripsi |
| :--- | :--- |
| `index.php` | Halaman Login. Setelah sukses, mengarahkan ke `dashboard.php`. |
| `dashboard.php` | Halaman utama setelah login. Menampilkan daftar semua kontak dalam tabel Bootstrap. |
| `add_contact.php` | Menangani *form* dan validasi untuk membuat kontak baru. |
| `edit_contact.php` | Menangani *form* dan logika untuk mengedit data kontak. |
| `delete_contact.php` | Skrip untuk memproses penghapusan kontak dari sesi. |
| `logout.php` | Mengakhiri status login dan mengarahkan kembali ke `index.php`. |
| `config.php` | File konfigurasi utama: Memulai sesi PHP dan menginisialisasi *array* kontak (`$_SESSION['contacts']`). |

## 💡 Konsep Session

Aplikasi ini menggunakan sesi PHP untuk menyimpan data, yang menjadikannya bersifat **non-persisten**.

* Kontak disimpan dalam `$_SESSION['contacts']`.
* Status login disimpan dalam `$_SESSION['loggedin']`.

Jika aplikasi ditutup atau server di-restart, semua data kontak akan terhapus. Untuk implementasi yang permanen, sistem ini perlu diintegrasikan dengan *database* (seperti MySQL atau PostgreSQL).
