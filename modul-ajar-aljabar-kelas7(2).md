# Modul Ajar AljabarLearn: Bab 4 Bentuk Aljabar (Kelas VII)

**Dipakai oleh:** `SubBabSeeder`, `KuisSeeder`, `SoalEvaluasiSeeder`, dan panel kamus istilah (lihat `STRUKTUR_FOLDER_AljabarLearn.md`)
**Target siswa:** kelas VII SMP/MTs yang **belum memahami aljabar** (baru berkenalan dengan huruf sebagai pengganti bilangan)
**Rujukan:** *Matematika untuk SMP/MTs Kelas VII*, Bab 4 "Bentuk Aljabar" (Kemendikbudristek, 2022). Alur tiga sub-bab mengikuti buku tersebut. Seluruh uraian di modul ini ditulis ulang untuk pemula; tidak ada teks atau gambar buku yang disalin, dan konteks bergambar diubah menjadi cerita teks. Soal kuis dan Evaluasi Akhir memakai **tema lahan basah** (rawa, sawah pasang surut, perikanan, dan kerajinan purun); seluruh nama dan angka adalah rekaan untuk latihan.
**Status:** draf untuk diperiksa guru matematika. **Kunci jawaban sudah dicek otomatis** (setiap soal diverifikasi dengan perhitungan aljabar simbolik), tetapi kesesuaian bahasa dan tingkat kesulitan tetap perlu penilaian guru.
**Versi:** 3.0 (15 soal kuis ditulis ulang dengan tema lahan basah, 5 soal `langkah` dan 10 soal `langsung`, setiap sub-bab punya minimal satu soal `langkah`; Evaluasi Akhir kini 20 soal tetap, berbeda dari kuis; beberapa contoh materi disesuaikan ke konteks lahan basah)

---

## 0. Konvensi Penulisan

**Untuk siswa (juga berlaku di papan tombol):**

| Hal | Cara menulis | Contoh |
| --- | --- | --- |
| Angka dikali huruf | tulis berdempet; tanda × boleh dihilangkan | `3n` sama dengan `3 × n` |
| Mengganti huruf dengan bilangan (substitusi) | boleh ditulis dengan kurung atau dengan tanda ×; keduanya benar | untuk 3p dengan p = 4: `3(4)+1` dan `3×4+1` sama-sama benar; `34+1` salah karena dibaca bilangan tiga puluh empat |
| Kurung | tombol `(` dan `)` | `4(x+2)` |
| Pecahan | tombol pecahan atau garis miring | `(3/2)t` |
| Pangkat | tombol `^` (belum dipakai pada soal) | `x^2` |
| Bilangan besar | **tanpa titik ribuan** | `5000`, bukan `5.000` |
| Urutan suku | bebas pada soal `model` dan `sederhanakan` | `t+3` dan `3+t` sama-sama benar |

**Untuk pengembang dan guru pemeriksa:**

- Satu soal selalu punya: `tipe`, `teks_soal`, `variabel`, `jawaban_akhir`, `subtopik`; soal kuis juga punya `mode`, `hint_cadangan`, dan `pembahasan`; soal yang memerlukannya punya `ekspresi_awal` dan `nilai_variabel`. Soal mode `langkah` memiliki `jumlah_langkah` sesuai banyaknya langkah bernomor pada pembahasan.
- `variabel` menentukan huruf yang tampil di papan tombol. Huruf lain ditolak.
- Pemeriksaan menurut jenis soal (aturan baris di tabel ini berlaku pada mode `langkah`; mode `langsung` dijelaskan di bawah tabel):

| Jenis (`tipe`) | Cara siswa menjawab | Cara memeriksa |
| --- | --- | --- |
| `unsur` | satu jawaban (bilangan atau huruf) | sama dengan kunci; selalu mode `langsung` |
| `substitusi` | baris-baris berupa bilangan (tanpa huruf) | tiap baris bernilai sama dengan `ekspresi_awal` setelah `nilai_variabel` dimasukkan; baris akhir sama dengan kunci |
| `sederhanakan` | baris demi baris | tiap baris ekuivalen dengan baris sebelumnya; baris akhir ekuivalen dengan kunci **dan** sudah paling sederhana |
| `jabarkan` | baris demi baris | seperti `sederhanakan`; baris akhir tanpa kurung yang masih bisa dijabarkan |
| `faktorkan` | baris demi baris | tiap baris ekuivalen; baris akhir berbentuk perkalian dengan faktor persekutuan terbesar sudah dikeluarkan |
| `model` | menulis bentuk aljabar dari cerita (satu jawaban) | ekuivalen dengan kunci (urutan suku bebas); selalu mode `langsung` |

**Mode pengerjaan (`mode`) pada soal kuis**

| Mode | Soal | Cara siswa mengerjakan |
| --- | --- | --- |
| `langkah` | A4 dan C5 (masing-masing 3 langkah), B2, B3, B4 (masing-masing 2 langkah) | Lembar kerja baris demi baris. Siswa mengisi satu baris lalu menekan `↵ Cek Step`. Bila benar, baris terkunci dan baris berikutnya muncul; bila salah, baris tidak terkunci dan tetap bisa diperbaiki. Cek Step berhenti saat jawaban akhir tercapai atau jumlah langkah pada pembahasan terpenuhi. Setelah itu siswa menekan `Kumpulkan`. |
| `langsung` | A1–A3, A5, B1, B5, C1–C4 | Satu kotak jawaban, tanpa `↵ Cek Step` dan tanpa tombol tambah baris. Jawaban dinilai saat `Kumpulkan`. |

- Mode `langkah` hanya dipakai untuk tipe `substitusi`, `sederhanakan`, `jabarkan`, dan `faktorkan`. Tipe `unsur` dan `model` selalu `langsung`.
- Pada mode `langsung`, jawaban tunggal dinilai saat dikumpulkan: `unsur` dan `substitusi` sama dengan kunci; `model` ekuivalen dengan kunci (urutan suku bebas); `sederhanakan`, `jabarkan`, dan `faktorkan` ekuivalen dengan kunci **dan** memenuhi bentuk akhir tipe itu.
- Semua soal Evaluasi Akhir bermode `langsung` (bagian 8).
- Tombol `💡 Hint AI` tetap tersedia pada kedua mode di kuis latihan.
- Soal `langkah` ditulis dengan pembahasan bernomor (Langkah 1, Langkah 2, dan seterusnya). Soal sudah tampil di layar, jadi langkah pertama tidak menulis ulang soal; setiap Langkah n sama dengan baris ke-n yang diketik siswa, dan pembahasan ditutup dengan kalimat "Jadi, jawabannya adalah ...".

---

## 1. Prinsip Menulis untuk Pemula

1. **Konkret dulu, simbol kemudian.** Setiap konsep dimulai dari benda atau cerita (kantong berisi kubus, korek api, biaya ojek), baru ditulis dengan huruf.
2. **Satu gagasan per bagian.** Tiap bagian materi pendek dan diakhiri satu contoh.
3. **Istilah selalu diberi arti dan contoh** saat pertama muncul, lalu dimasukkan ke kamus istilah.
4. **Soal berjenjang.** Lima soal tiap kuis naik pelan-pelan: mengenali, menghitung, lalu menyusun sendiri.
5. **Kesalahan umum dibicarakan terang-terangan.** Salah paham yang biasa muncul pada pemula ditulis di setiap sub-bab.
6. **Pesan netral dan menyemangati.** Contoh: "Belum tepat, coba periksa lagi bagian yang ada tanda minusnya." Tidak ada kata yang menghakimi.
7. **Tanpa gambar.** Pola dan diagram dari buku diceritakan dengan kalimat.
8. **Konteks lahan basah.** Soal dan sebagian contoh memakai situasi yang dekat dengan siswa di daerah rawa: sawah pasang surut, handil (saluran air kecil di lahan rawa), keramba dan kolam ikan, itik, kerajinan purun, dan jukung di pasar terapung. Konteks hanya pembungkus cerita: soal tetap bisa dijawab hanya dari kalimat soal, tanpa pengetahuan pertanian, dan angkanya rekaan.

---

## 2. Peta Materi

| Sub-bab | Tujuan belajar (bahasa siswa) | Subtopik | Asal di buku | Jenis soal |
| --- | --- | --- | --- | --- |
| **A. Unsur-Unsur Bentuk Aljabar** | Aku bisa memakai huruf untuk bilangan yang berubah atau belum diketahui, menyebut bagian-bagian bentuk aljabar, dan menghitung nilainya | variabel, koefisien, konstanta, suku, substitusi, pemodelan dasar | Eksplorasi 4.1; Latihan 4.1 | `unsur`, `substitusi`, `model` |
| **B. Sifat-Sifat dan Operasi Aljabar** | Aku bisa mengubah bentuk aljabar menjadi bentuk lain yang sama nilainya | ekuivalen, distributif, bentuk jabaran dan faktor, suku sejenis, kurung, koefisien pecahan | Eksplorasi 4.2 dan 4.3; Latihan 4.2 | `jabarkan`, `sederhanakan`, `faktorkan` |
| **C. Pemodelan dengan Bentuk Aljabar** | Aku bisa mengubah cerita menjadi bentuk aljabar dan memakainya untuk menghitung | kata kunci cerita, selisih, kelipatan, dua langkah, biaya tetap + per satuan, kuantitas berubah | Eksplorasi 4.4 dan 4.5; Latihan 4.3 | `model`, `substitusi` |

**Sengaja tidak dimasukkan ke versi ini dan alasannya**

| Bagian buku | Alasan |
| --- | --- |
| Perkalian dua kurung (mis. (x+1)(x+3)) dan pemfaktoran bentuk kuadrat (mis. x²+5x+6) pada Latihan 4.2 | Terlalu berat untuk pemula; mesin ekspresi tetap mendukungnya dan dapat dipakai sebagai pengayaan nanti |
| Soal bergantung gambar (kantong kubus, ubin, pola titik) | Antarmuka saat ini tanpa gambar; konteksnya diceritakan lewat teks |
| Teka-teki bilangan, Ayo Bekerja Sama, Ayo Berkomunikasi, proyek usaha (Pengayaan) | Aktivitas diskusi dan proyek tidak dapat diperiksa otomatis |
| Simulasi interaktif lewat tautan luar | Bergantung layanan pihak lain |

---

## 3. Kamus Istilah (untuk panel kamus)

| Istilah | Arti singkat | Contoh pada `4p − q + 8` |
| --- | --- | --- |
| Variabel | Huruf yang mewakili bilangan yang berubah-ubah atau belum diketahui | p dan q |
| Konstanta | Bilangan yang nilainya tetap | 8 |
| Koefisien | Bilangan yang mengalikan variabel, ditulis di depan huruf | 4 pada 4p; −1 pada −q |
| Suku | Bagian bentuk aljabar yang dipisahkan tanda + atau − | 4p, −q, dan 8 |
| Suku sejenis | Suku dengan huruf yang sama (konstanta dengan konstanta) | 2x dan 5x sejenis; 2x dan 5y tidak |
| Bentuk aljabar | Bentuk yang memuat huruf, bilangan, dan operasi | 4p − q + 8 |
| Substitusi | Mengganti huruf dengan bilangan tertentu | x = 2 pada 3x → 3 × 2 |
| Ekuivalen | Berbeda cara menulis, tetapi nilainya selalu sama | 2(x+1) dan 2x+2 |
| Bentuk jabaran | Bentuk tanpa kurung, berupa jumlah suku | 2x + 2 |
| Bentuk faktor | Bentuk perkalian dengan kurung | 2(x + 1) |
| Sifat distributif | Angka di luar kurung mengalikan semua suku di dalam | a(b + c) = ab + ac |

---

## 4. Materi Sub-bab A: Unsur-Unsur Bentuk Aljabar

### 4.1 Pengingat (sebelum mulai)

1. **Urutan operasi:** kerjakan kurung dulu, lalu kali dan bagi, terakhir tambah dan kurang. Contoh: 2 + 3 × 4 = 2 + 12 = 14.
2. **Bilangan boleh ditukar posisinya** saat dijumlah atau dikali: 3 + 5 = 5 + 3 dan 2 × 7 = 7 × 2.
3. **Nilai per satuan:** satu buku Rp4000, maka 3 buku = 3 × 4000 = Rp12000.

### 4.2 Dari bilangan ke huruf

Nyoman menyusun persegi berjajar memakai korek api. Satu persegi memakai 4 korek api. Setiap persegi tambahan hanya perlu 3 korek api baru. Arief menghitung seperti ini:

| Banyak persegi | Cara hitung Arief | Banyak korek api |
| --- | --- | --- |
| 1 | 1 + (1 × 3) | 4 |
| 2 | 1 + (2 × 3) | 7 |
| 3 | 1 + (3 × 3) | 10 |
| 4 | 1 + (4 × 3) | 13 |

Perhatikan: angka **1** dan angka **3** selalu sama. Hanya banyak persegi yang berubah-ubah. Kalau menulis "1 + (banyak persegi × 3)" terus-terusan, tentu melelahkan. Kita ganti "banyak persegi" dengan huruf **n**:

**1 + 3n**

Huruf n inilah yang disebut **variabel**. Kamu boleh memakai huruf apa saja (n, x, t, p), asalkan kamu tahu apa artinya. Di sini n artinya banyak persegi.

> **Ingat:** 3n berarti 3 × n. Bukan "tiga puluh sekian" dan bukan 3 + n.

### 4.3 Bagian-bagian bentuk aljabar

Ambil bentuk **1 + 3n**:

- **Suku:** bagian-bagian yang dipisahkan tanda + atau −. Ada dua suku: `1` dan `3n`.
- **Konstanta:** bilangan tetap tanpa huruf, yaitu `1`.
- **Koefisien:** bilangan yang mengalikan variabel, yaitu `3` (pada 3n).
- **Variabel:** huruf `n`.

Contoh lain: **4p − q + 8**

| Suku | Koefisien | Variabel | Konstanta? |
| --- | --- | --- | --- |
| 4p | 4 | p | bukan |
| −q | −1 | q | bukan |
| 8 | tidak ada | tidak ada | ya |

Dua catatan penting:

- Huruf yang berdiri sendiri, seperti q, sebenarnya berarti 1 × q, jadi koefisiennya **1** (atau **−1** bila didahului tanda minus).
- Tanda + atau − ikut ke suku **di belakangnya**. Pada 4p − q, suku kedua adalah −q.

### 4.4 Menghitung nilai bentuk aljabar (substitusi)

**Substitusi** artinya mengganti huruf dengan bilangan. Berapa korek api untuk n = 5 persegi?

1 + 3n → 1 + 3 × 5 → 1 + 15 → 16

Jadi 5 persegi butuh 16 korek api. Hasilnya punya arti, bukan sekadar angka.

> **Hati-hati:** untuk n = 5, 3n menjadi 3 × 5 = 15, bukan 35.

### 4.5 Menyatakan cerita dengan huruf (pengenalan)

Seikat bibit padi harganya a rupiah dan sekarung pupuk harganya b rupiah. Bu Aminah membeli 2 ikat bibit dan 1 karung pupuk. Total harganya:

2 ikat bibit → 2 × a = 2a
1 karung pupuk → 1 × b = b
Total: **2a + b**

Di sub-bab C kamu akan banyak berlatih seperti ini.

### 4.6 Coba dulu (tidak dinilai)

1. Pada 4k + 7, apa koefisien k? Apa konstantanya?
2. Hitung nilai 2m + 5 untuk m = 3.
3. Seikat purun harganya p rupiah. Tulis harga 6 ikat purun.

*Jawaban:* (1) 4 dan 7; (2) 2 × 3 + 5 = 11; (3) 6p.

### 4.7 Kesalahan yang sering terjadi

| Kesalahan | Yang benar |
| --- | --- |
| Membaca 3n sebagai "3 ditambah n" atau "tiga puluh n" | 3n artinya 3 × n |
| Mengira konstanta adalah koefisien | Koefisien menempel di depan huruf; konstanta berdiri sendiri tanpa huruf |
| Lupa tanda minus: koefisien q pada 4p − q dianggap 1 | Koefisiennya −1 |
| Memasukkan nilai tanpa tanda kali: n = 5 pada 3n ditulis 35 | Tulis 3 × 5 |

### 4.8 Ringkasan

- Variabel = huruf pengganti bilangan yang berubah atau belum diketahui.
- Suku, koefisien, konstanta, dan variabel adalah bagian-bagian bentuk aljabar.
- Substitusi = mengganti huruf dengan bilangan lalu menghitung.

---

## 5. Materi Sub-bab B: Sifat-Sifat dan Operasi Aljabar

### 5.1 Pengingat (sebelum mulai)

1. **Sifat distributif pada bilangan:** 3 × (4 + 5) = 3 × 4 + 3 × 5 = 12 + 15 = 27. Angka di luar kurung mengalikan **semua** yang ada di dalam.
2. **Urutan operasi:** kurung lebih dulu.
3. **Pecahan:** 1/2 + 1/2 = 1.

### 5.2 Satu hal, banyak cara menulis

Sebuah kolam renang persegi dengan panjang sisi s meter dikelilingi ubin 1 m × 1 m. Rani menghitung: empat sisi masing-masing s ubin, ditambah 4 ubin di pojok. Banyak ubin: **4s + 4**.

Teman-temannya menulis dengan cara lain:

| Nama | Bentuk aljabar |
| --- | --- |
| Joko | 4(s + 1) |
| Wisnu | s + s + s + s + 4 |
| Ayu | 2(s + 2) + 2s |
| Riska | 4(s + 2) |

Coba substitusi s = 10: Rani 4 × 10 + 4 = 44, Joko 4 × 11 = 44, Wisnu 44, Ayu 2 × 12 + 20 = 44, tetapi Riska 4 × 12 = **48**. Jadi bentuk Rani, Joko, Wisnu, dan Ayu **ekuivalen** (nilainya selalu sama), sedangkan Riska tidak.

> **Peringatan:** substitusi hanya cara "mencoba". Satu nilai bisa kebetulan sama. Contoh: 2x dan x + 2 sama-sama 4 saat x = 2, tetapi saat x = 3 hasilnya 6 dan 5. Untuk yakin, kita pakai sifat-sifat di bawah ini.

### 5.3 Sifat distributif: kantong dan kubus

Bayangkan **4 kantong**. Setiap kantong berisi **x kubus** dan ditambah **3 kubus lepas**. Banyak kubus seluruhnya:

4(x + 3) = 4 × x + 4 × 3 = **4x + 12**

Aturannya: **a(b + c) = ab + ac** dan **a(b − c) = ab − ac**.

- **4(x + 3)** disebut **bentuk faktor** (berupa perkalian dengan kurung).
- **4x + 12** disebut **bentuk jabaran** (berupa jumlah suku).

Sifat ini bisa dibalik. **4s + 4**: kedua suku bisa dibagi 4, maka 4s + 4 = **4(s + 1)**. Mencari bilangan yang bisa membagi semua suku disebut mencari faktor persekutuan.

> **Hati-hati:** 4(x + 3) bukan 4x + 3. Angka 4 mengalikan **kedua** suku.

### 5.4 Suku sejenis

Bayangkan 5 kantong berisi kubus, lalu ditambah 7 kantong lagi yang isinya sama. Jadinya 12 kantong:

5x + 7x = (5 + 7)x = **12x**

Begitu juga pengurangan: 11n − 4n = (11 − 4)n = **7n**.

Tetapi **2 kantong apel + 3 kantong jeruk** tidak bisa disebut "5 kantong" apa pun. Begitu pula **2x + 3y** tidak bisa digabung. Hanya **suku sejenis** (huruf sama) yang boleh digabung. Bilangan tanpa huruf hanya boleh digabung dengan bilangan tanpa huruf.

> **Hati-hati:** 5x + 2x + 4 = 7x + 4. Angka 4 tidak ikut digabung dengan 7x.

### 5.5 Boleh menukar dan mengelompokkan

- **Menukar (komutatif):** a + b = b + a dan a × b = b × a.
- **Mengelompokkan (asosiatif):** (a + b) + c = a + (b + c) dan (ab)c = a(bc).

Gunanya: menyusun ulang agar suku sejenis berdekatan. Contoh: 2x + 3 + 4x = 2x + 4x + 3 = 6x + 3.

### 5.6 Kurung dengan tanda minus

(6x − 2) − (x + 5): tanda minus di depan kurung **membalik tanda semua isi kurung**.

(6x − 2) − (x + 5) = 6x − 2 − x − 5 = (6x − x) + (−2 − 5) = **5x − 7**

Kalau di depan kurung ada tanda plus, tanda isinya tidak berubah: (4x + 1) + (2x − 3) = 4x + 1 + 2x − 3 = **6x − 2**.

### 5.7 Koefisien pecahan

Caranya sama dengan bilangan bulat: (1/2)x + (1/2)x = (1/2 + 1/2)x = **x**.

### 5.8 Langkah menyederhanakan (jadikan kebiasaan)

1. Hilangkan kurung dengan sifat distributif (ingat tanda minus).
2. Tandai suku yang sejenis.
3. Gabungkan koefisien suku sejenis.
4. Tulis hasilnya; cek dengan satu nilai (misalnya x = 2) di bentuk awal dan bentuk akhir.

### 5.9 Coba dulu (tidak dinilai)

1. Jabarkan 2(x + 5).
2. Sederhanakan 6a + 2a.
3. Tulis 3x + 9 dalam bentuk faktor.

*Jawaban:* (1) 2x + 10; (2) 8a; (3) 3(x + 3).

### 5.10 Kesalahan yang sering terjadi

| Kesalahan | Yang benar |
| --- | --- |
| 4(x + 3) = 4x + 3 | 4x + 12 (semua suku dikali 4) |
| 5x + 2x + 4 = 11x | 7x + 4 (konstanta tidak digabung dengan x) |
| 2x + 3y = 5xy atau 5x | Tidak bisa digabung (bukan suku sejenis) |
| (6x − 2) − (x + 5) = 5x + 3 | 5x − 7 (tanda minus membalik tanda semua isi kurung) |
| x + x = x² | x + x = 2x |

### 5.11 Ringkasan

- Dua bentuk aljabar ekuivalen bila nilainya selalu sama; substitusi hanya untuk menguji.
- Distributif: a(b + c) = ab + ac, bisa dipakai maju (menjabarkan) dan mundur (memfaktorkan).
- Hanya suku sejenis yang digabung: jumlahkan atau kurangkan koefisiennya.
- Minus di depan kurung membalik semua tanda di dalamnya.

---

## 6. Materi Sub-bab C: Pemodelan dengan Bentuk Aljabar

### 6.1 Pengingat (sebelum mulai)

1. Sub-bab A: variabel mewakili bilangan yang berubah atau belum diketahui.
2. Sub-bab B: menyederhanakan dan menjabarkan bentuk aljabar.
3. Satu satuan dan banyak satuan: tarif Rp1500 per km, maka 4 km = 4 × 1500.

### 6.2 Menerjemahkan cerita menjadi bentuk aljabar

**Pemodelan** adalah mengubah cerita menjadi bentuk aljabar. Ikuti empat langkah:

1. **Pilih huruf** untuk bilangan yang belum diketahui atau yang berubah, dan catat artinya.
2. **Ubah kata kunci** menjadi operasi:

| Kata kunci | Operasi | Contoh (dengan a = umur adik) |
| --- | --- | --- |
| lebih dari, lebih banyak, lebih berat, lebih tua, ditambah | tambah (+) | 5 tahun lebih tua: a + 5 |
| kurang dari, lebih sedikit, lebih ringan, lebih muda, sisa | kurang (−) | 3 tahun lebih muda: a − 3 |
| 2 kali, 3 kali, setiap, per | kali (×) | 4 kali umur adik: 4a |
| total, gabungan, seluruhnya | jumlahkan (+) | umur adik dan kakak: a + (a + 5) |

3. **Susun** bentuk aljabarnya; bila cerita bertahap, kerjakan satu tahap demi satu tahap.
4. **Periksa** dengan memasukkan satu bilangan: apakah hasilnya masuk akal?

### 6.3 Contoh bertahap

Umur adik **a** tahun.

- Kakak 5 tahun lebih tua dari adik → **a + 5**.
- Ayah umurnya 4 kali umur adik → **4a**.
- Ibu 3 tahun lebih muda dari ayah → mulai dari umur ayah (4a), lalu dikurangi 3 → **4a − 3**.

Periksa dengan a = 10: kakak 15, ayah 40, ibu 37. Masuk akal.

### 6.4 Biaya tetap + biaya per satuan, dan jumlah yang berubah

Ani punya tabungan 20000 rupiah dan menambah 5000 rupiah setiap minggu. Setelah w minggu:

20000 + 5000 × w = **20000 + 5000w**

Biaya tetap (20000) ditulis sekali. Tambahan per minggu (5000) dikalikan banyaknya minggu (w).

Untuk jumlah yang **berkurang**, pakai pengurangan. Sebuah kolam berisi 100 liter air, lalu dikuras 8 liter setiap kali. Setelah p kali dikuras, sisa air: **100 − 8p** liter.

### 6.5 Kapan hasilnya tidak masuk akal?

Sisa air 100 − 8p. Bila p = 20, hasilnya 100 − 160 = −60. Banyak air tidak mungkin negatif, jadi p = 20 tidak masuk akal. **Setiap bentuk aljabar punya arti, jadi tidak semua bilangan cocok untuk dimasukkan.**

### 6.6 Dari bentuk aljabar ke angka

Setelah model jadi, kamu bisa menghitung keadaan tertentu dengan substitusi. Tabungan Ani setelah 4 minggu: 20000 + 5000 × 4 = 20000 + 20000 = 40000 rupiah.

### 6.7 Coba dulu (tidak dinilai)

1. Banyak kelereng Rina adalah k. Dina punya 6 kelereng lebih banyak dari Rina. Tulis banyak kelereng Dina.
2. Satu roti harganya r rupiah. Tulis harga 3 roti.
3. Uang Budi u rupiah, lalu ia membeli buku seharga 8000 rupiah. Tulis sisa uang Budi.

*Jawaban:* (1) k + 6; (2) 3r; (3) u − 8000.

### 6.8 Kesalahan yang sering terjadi

| Kesalahan | Yang benar |
| --- | --- |
| "5 kurang dari n" ditulis 5 − n | n − 5 (mulai dari n, lalu dikurangi 5) |
| "3 lebih berat dari t" ditulis 3t | t + 3 (bukan kali, tapi tambah) |
| Biaya tetap ikut dikali: 5000k | Biaya tetap ditulis sekali: 5000 + 1500k |
| Hanya menulis angka hasil, bukan bentuk aljabar | Soal "tulis bentuk aljabar" meminta ekspresi dengan huruf |

### 6.9 Ringkasan

- Pilih huruf, terjemahkan kata kunci, susun tahap demi tahap, lalu periksa.
- Biaya tetap ditulis sekali; biaya per satuan dikalikan banyaknya.
- Bentuk aljabar punya arti, sehingga hasil substitusi perlu dicek masuk akal atau tidak.

---

## 7. Bank Soal Kuis Latihan (15 soal, tema lahan basah)

Setiap kuis berisi 5 soal berjenjang (mengenali → menghitung → menyusun). Soal dibuka berurutan; setelah soal dikumpulkan, siswa melihat pembahasan. Seluruh nama, angka, dan situasi adalah rekaan untuk latihan.

**Ringkasan mode:** 5 soal `langkah` (A4, B2, B3, B4, C5) dan 10 soal `langsung`. Setiap kuis memuat minimal satu soal `langkah`.

### 7.1 Kuis Sub-bab A: Unsur-Unsur Bentuk Aljabar

#### Soal A1 · jenis `unsur` · mode `langsung` · subtopik `variabel`

- **Soal:** Pak Hasan menyiapkan bibit padi untuk sawah rawa. Banyak bibit yang disiapkan dinyatakan dengan bentuk aljabar 5n + 2, dengan n adalah banyak baris tanam. Huruf yang menjadi variabel adalah ....
- **Variabel di papan tombol:** `n`
- **Ekspresi awal:** `5n+2`
- **Jawaban akhir (kunci):** `n`
- **Hint cadangan:** Variabel adalah huruf yang mewakili bilangan yang bisa berubah atau belum diketahui. Pada 5n + 2, mana yang berupa huruf?
- **Pembahasan:** Huruf n adalah variabel karena banyak baris tanam bisa berubah-ubah. Angka 5 adalah koefisien dan angka 2 adalah konstanta.

#### Soal A2 · jenis `unsur` · mode `langsung` · subtopik `koefisien`

- **Soal:** Banyak ikan haruan di sebuah kolam rawa dinyatakan dengan bentuk aljabar 6k + 9, dengan k adalah banyak keramba. Berapakah koefisien dari k?
- **Variabel di papan tombol:** `k`
- **Ekspresi awal:** `6k+9`
- **Jawaban akhir (kunci):** `6`
- **Hint cadangan:** Koefisien adalah angka yang mengalikan variabel dan ditulis tepat di depan hurufnya. Lihat angka yang menempel di depan k.
- **Pembahasan:** 6k berarti 6 × k, jadi koefisien dari k adalah 6.

#### Soal A3 · jenis `unsur` · mode `langsung` · subtopik `konstanta`

- **Soal:** Pak Hasan memiliki x petak sawah rawa dan y petak kolam ikan. Banyak pekerja yang dibutuhkan dinyatakan dengan bentuk aljabar 3x + y + 10. Berapakah konstantanya?
- **Variabel di papan tombol:** `x,y`
- **Ekspresi awal:** `3x+y+10`
- **Jawaban akhir (kunci):** `10`
- **Hint cadangan:** Konstanta adalah bilangan yang nilainya tetap, tanpa huruf. Suku mana yang tidak punya huruf?
- **Pembahasan:** Suku-sukunya adalah 3x, y, dan 10. Hanya 10 yang tidak memiliki variabel, jadi konstantanya 10.

#### Soal A4 · jenis `substitusi` · mode `langkah` · subtopik `substitusi`

- **Soal:** Banyak bibit padi Siam Unus (dalam satuan ratus batang) untuk p petak persemaian dinyatakan dengan 6p + 2. Hitunglah nilai 6p + 2 untuk p = 4.
- **Variabel di papan tombol:** `p`
- **Ekspresi awal:** `6p+2`
- **Nilai variabel:** `p=4`
- **Jawaban akhir (kunci):** `26`
- **Hint cadangan:** Ganti huruf p dengan 4. Ingat, 6p artinya 6 × p. Kerjakan perkaliannya dulu, baru ditambah 2.
- **Pembahasan:**
  - Langkah 1: Ganti p dengan 4. Karena p = 4, maka 6p + 2 menjadi 6(4) + 2 (boleh juga ditulis 6 × 4 + 2).
  - Langkah 2: Kalikan 6 dengan 4, sehingga hasilnya 24 + 2.
  - Langkah 3: Jumlahkan, 24 + 2 = 26.
  - Jadi, jawabannya adalah 26.

#### Soal A5 · jenis `model` · mode `langsung` · subtopik `pemodelan-dasar`

- **Soal:** Harga seekor itik alabio adalah a rupiah dan harga satu karung pakan adalah b rupiah. Pak Hasan membeli 3 ekor itik dan 2 karung pakan. Tulislah bentuk aljabar untuk total uang yang dibayar Pak Hasan.
- **Variabel di papan tombol:** `a,b`
- **Jawaban akhir (kunci):** `3a+2b`
- **Hint cadangan:** 3 ekor itik berarti 3 kali harga seekor itik. Bagaimana cara menulis '3 kali a'? Setelah itu jumlahkan dengan bagian pakan.
- **Pembahasan:** 3 ekor itik = 3a dan 2 karung pakan = 2b, sehingga total uang = 3a + 2b.

### 7.2 Kuis Sub-bab B: Sifat-Sifat dan Operasi Aljabar

#### Soal B1 · jenis `jabarkan` · mode `langsung` · subtopik `sifat-distributif`

- **Soal:** Sebuah sawah rawa dibagi menjadi 3 petak. Setiap petak ditanami x baris padi dan 4 baris sayur. Banyak baris seluruhnya adalah 3(x + 4). Jabarkan bentuk aljabar 3(x + 4).
- **Variabel di papan tombol:** `x`
- **Ekspresi awal:** `3(x+4)`
- **Jawaban akhir (kunci):** `3x+12`
- **Hint cadangan:** Sifat distributif: angka di luar kurung mengalikan setiap suku di dalam kurung. Kalikan 3 dengan x, lalu kalikan 3 dengan 4.
- **Pembahasan:** 3(x + 4) = 3 × x + 3 × 4 = 3x + 12.

#### Soal B2 · jenis `sederhanakan` · mode `langkah` · subtopik `suku-sejenis`

- **Soal:** Di sebuah rawa terdapat 6x ekor ikan betok, 3x ekor ikan sepat, dan 5 ekor ikan haruan. Sederhanakan bentuk aljabar 6x + 3x + 5 untuk menyatakan banyak ikan seluruhnya.
- **Variabel di papan tombol:** `x`
- **Ekspresi awal:** `6x+3x+5`
- **Jawaban akhir (kunci):** `9x+5`
- **Hint cadangan:** Suku sejenis punya huruf yang sama, jadi koefisiennya bisa dijumlahkan. Suku mana yang punya x? Bilangan tanpa huruf tidak ikut digabung dengan x.
- **Pembahasan:**
  - Langkah 1: Gabungkan suku sejenis (6x dan 3x), sehingga 6x + 3x + 5 menjadi (6 + 3)x + 5.
  - Langkah 2: Jumlahkan koefisiennya, sehingga (6 + 3)x + 5 menjadi 9x + 5.
  - Jadi, jawabannya adalah 9x + 5.

#### Soal B3 · jenis `sederhanakan` · mode `langkah` · subtopik `suku-sejenis`

- **Soal:** Tim penggali menggali 12n meter handil, tetapi 5n meter tertimbun lumpur lagi. Panjang handil yang sudah ada sebelumnya adalah 8 meter. Sederhanakan bentuk aljabar 12n − 5n + 8.
- **Variabel di papan tombol:** `n`
- **Ekspresi awal:** `12n-5n+8`
- **Jawaban akhir (kunci):** `7n+8`
- **Hint cadangan:** Gabungkan dulu suku yang memiliki n. Kurangkan koefisiennya. Suku tanpa huruf tetap ditulis apa adanya.
- **Pembahasan:**
  - Langkah 1: Gabungkan suku sejenis (12n dan 5n), sehingga 12n − 5n + 8 menjadi (12 − 5)n + 8.
  - Langkah 2: Kurangkan koefisiennya, sehingga (12 − 5)n + 8 menjadi 7n + 8.
  - Jadi, jawabannya adalah 7n + 8.

#### Soal B4 · jenis `sederhanakan` · mode `langkah` · subtopik `distributif-dan-suku-sejenis`

- **Soal:** Ada 4 petak persemaian. Setiap petak berisi x semai padi ditambah 5 semai cadangan, tetapi x semai rusak. Banyak semai yang tersisa adalah 4(x + 5) − x. Jabarkan dan sederhanakan bentuk aljabar tersebut.
- **Variabel di papan tombol:** `x`
- **Ekspresi awal:** `4(x+5)-x`
- **Jawaban akhir (kunci):** `3x+20`
- **Hint cadangan:** Mulai dari kurung: angka 4 mengalikan semua isi kurung. Setelah itu cari suku-suku yang sejenis dan gabungkan. Ingat, x di belakang tanda minus berarti 1x yang dikurangkan.
- **Pembahasan:**
  - Langkah 1: Jabarkan kurung, sehingga 4(x + 5) − x menjadi 4x + 20 − x.
  - Langkah 2: Gabungkan suku sejenis (4x dan −x), sehingga 4x + 20 − x menjadi 3x + 20.
  - Jadi, jawabannya adalah 3x + 20.

#### Soal B5 · jenis `faktorkan` · mode `langsung` · subtopik `bentuk-faktor`

- **Soal:** Biaya merawat lahan rawa dinyatakan dengan bentuk aljabar 6x + 9 (dalam ribu rupiah). Tulislah 6x + 9 dalam bentuk faktor.
- **Variabel di papan tombol:** `x`
- **Ekspresi awal:** `6x+9`
- **Jawaban akhir (kunci):** `3(2x+3)`
- **Hint cadangan:** Cari bilangan terbesar yang bisa membagi 6x dan 9 sekaligus. Keluarkan bilangan itu di depan kurung.
- **Pembahasan:** 3 dapat membagi 6x dan 9. Maka 6x + 9 = 3(2x + 3).

### 7.3 Kuis Sub-bab C: Pemodelan dengan Bentuk Aljabar

#### Soal C1 · jenis `model` · mode `langsung` · subtopik `pemodelan-selisih`

- **Soal:** Hasil panen padi di petak pertama adalah p kuintal. Hasil panen petak kedua 4 kuintal lebih banyak dari petak pertama. Tulislah bentuk aljabar untuk hasil panen petak kedua.
- **Variabel di papan tombol:** `p`
- **Jawaban akhir (kunci):** `p+4`
- **Hint cadangan:** '4 kuintal lebih banyak' berarti hasil petak pertama ditambah 4. Hasil petak pertama dilambangkan dengan p.
- **Pembahasan:** Hasil petak kedua = hasil petak pertama + 4 = p + 4.

#### Soal C2 · jenis `model` · mode `langsung` · subtopik `pemodelan-kelipatan`

- **Soal:** Hasil panen ikan haruan Bu Rina adalah h kg. Hasil panen Pak Hasan adalah 3 kali hasil panen Bu Rina. Tulislah bentuk aljabar untuk hasil panen Pak Hasan.
- **Variabel di papan tombol:** `h`
- **Jawaban akhir (kunci):** `3h`
- **Hint cadangan:** '3 kali' berarti dikalikan 3. Hasil panen Bu Rina dilambangkan dengan h.
- **Pembahasan:** Hasil panen Pak Hasan = 3 × h = 3h.

#### Soal C3 · jenis `model` · mode `langsung` · subtopik `pemodelan-dua-langkah`

- **Soal:** Luas lahan rawa Pak Hasan adalah L hektare. Luas lahan Pak Ardi 2 hektare lebih sempit dari 3 kali luas lahan Pak Hasan. Tulislah bentuk aljabar untuk luas lahan Pak Ardi.
- **Variabel di papan tombol:** `L`
- **Jawaban akhir (kunci):** `3L-2`
- **Hint cadangan:** Ada dua langkah. Pertama, '3 kali luas lahan Pak Hasan'. Kedua, '2 hektare lebih sempit' berarti hasil langkah pertama dikurangi 2.
- **Pembahasan:** 3 kali luas lahan Pak Hasan = 3L. Lalu 2 hektare lebih sempit berarti dikurangi 2, sehingga hasilnya 3L − 2.

#### Soal C4 · jenis `model` · mode `langsung` · subtopik `pemodelan-biaya`

- **Soal:** Sebuah jukung wisata di pasar terapung disewa dengan biaya tetap 10000 rupiah ditambah tarif 4000 rupiah per jam. Tulislah bentuk aljabar untuk biaya sewa jukung selama j jam.
- **Variabel di papan tombol:** `j`
- **Jawaban akhir (kunci):** `10000+4000j`
- **Hint cadangan:** Biaya tetap dibayar satu kali saja. Tarif per jam dikalikan dengan banyak jam (j). Jumlahkan keduanya.
- **Pembahasan:** Biaya per jam seluruhnya = 4000 × j = 4000j. Ditambah biaya tetap, totalnya 10000 + 4000j.

#### Soal C5 · jenis `substitusi` · mode `langkah` · subtopik `pemodelan-lalu-substitusi`

- **Soal:** Seorang pedagang mendayung jukung menuju pasar terapung sejauh 3000 meter. Sisa jarak yang harus ditempuh setelah t detik dinyatakan dengan bentuk aljabar 3000 − 2t (dalam meter). Hitunglah sisa jarak setelah t = 400 detik.
- **Variabel di papan tombol:** `t`
- **Ekspresi awal:** `3000-2t`
- **Nilai variabel:** `t=400`
- **Jawaban akhir (kunci):** `2200`
- **Hint cadangan:** Ganti t dengan 400. Kerjakan perkalian 2 × 400 lebih dulu, baru kurangkan dari 3000.
- **Pembahasan:**
  - Langkah 1: Ganti t dengan 400, sehingga 3000 − 2t menjadi 3000 − 2(400).
  - Langkah 2: Kalikan 2 dengan 400, sehingga hasilnya 3000 − 800.
  - Langkah 3: Kurangkan, 3000 − 800 = 2200.
  - Jadi, jawabannya adalah 2200.

---

## 8. Soal Evaluasi Akhir (20 soal, tema lahan basah)

- **Isi:** 20 soal tetap dengan komposisi **6 soal sub-bab A, 8 soal sub-bab B, 6 soal sub-bab C**. Urutan tampil boleh diacak pada setiap percobaan; isi soal tidak berubah.
- **Format:** hanya jawaban akhir (tanpa lembar langkah), sehingga semua soal bermode `langsung`; diperiksa dengan mesin ekspresi yang sama dengan kuis.
- **Tidak ada** hint AI, hint cadangan, atau pembahasan pada Evaluasi Akhir.
- Soal Evaluasi **tidak mengulang** soal kuis latihan maupun contoh di materi: angka, konteks, dan bentuk aljabarnya berbeda.
- KKM 65 berarti minimal 13 dari 20 soal benar.
- Catatan: karena soal tetap, siswa yang mengulang Evaluasi akan bertemu soal yang sama. Bila kelak diperlukan variasi, tambahkan soal pengganti per kode (mis. EA1b) dan acak pilihannya.

### 8.1 Soal Sub-bab A (6 soal): Unsur-Unsur Bentuk Aljabar

| Kode | Jenis | Soal | Variabel | Ekspresi awal | Nilai variabel | Kunci | Subtopik |
| --- | --- | --- | --- | --- | --- | --- | --- |
| EA1 | `unsur` | Panjang handil (saluran air kecil di lahan rawa) yang sudah digali dinyatakan dengan bentuk aljabar 12t + 7 meter, dengan t adalah banyak hari penggalian. Berapakah koefisien dari t? | `t` | `12t+7` | - | `12` | koefisien |
| EA2 | `unsur` | Pak Darmo memelihara itik di a kandang besar dan b kandang kecil. Banyak itik seluruhnya dinyatakan dengan bentuk aljabar 15a + 9b + 20. Berapakah konstantanya? | `a,b` | `15a+9b+20` | - | `20` | konstanta |
| EA3 | `unsur` | Banyak ikat purun yang dikumpulkan Bu Aminah selama seminggu dinyatakan dengan bentuk aljabar 5k + 2m + n + 9. Berapa banyak suku pada bentuk aljabar tersebut? | `k,m,n` | `5k+2m+n+9` | - | `4` | suku |
| EA4 | `substitusi` | Banyak bibit padi Siam Unus (dalam ratus batang) untuk r petak persemaian dinyatakan dengan 9r + 7. Berapa ratus batang bibit yang diperlukan untuk 5 petak? | `r` | `9r+7` | `r=5` | `52` | substitusi |
| EA5 | `substitusi` | Setiap ikat ikan haruan beratnya 3 kg dan setiap ikat ikan betok beratnya 5 kg. Berat seluruh tangkapan Pak Ardi dinyatakan dengan 3a + 5b kg, dengan a banyak ikat haruan dan b banyak ikat betok. Berapa kg berat tangkapan jika a = 4 dan b = 6? | `a,b` | `3a+5b` | `a=4,b=6` | `42` | substitusi-dua-variabel |
| EA6 | `model` | Harga 1 kg ikan haruan adalah h rupiah dan harga 1 kg ikan betok adalah b rupiah. Bu Rina membeli 2 kg ikan haruan dan 5 kg ikan betok. Tulislah bentuk aljabar untuk total uang yang dibayar Bu Rina. | `h,b` | - | - | `2h+5b` | pemodelan-dasar |

### 8.2 Soal Sub-bab B (8 soal): Sifat-Sifat dan Operasi Aljabar

| Kode | Jenis | Soal | Variabel | Ekspresi awal | Nilai variabel | Kunci | Subtopik |
| --- | --- | --- | --- | --- | --- | --- | --- |
| EB1 | `sederhanakan` | Pak Hasan memanen 17n karung gabah, lalu menjual 9n karung. Sederhanakan bentuk aljabar 17n − 9n untuk menyatakan sisa gabahnya. | `n` | `17n-9n` | - | `8n` | suku-sejenis |
| EB2 | `sederhanakan` | Sebuah kolam rawa berisi 7a ekor ikan nila, 5 ekor ikan sepat, dan 3a ekor ikan haruan. Sederhanakan bentuk aljabar 7a + 5 + 3a. | `a` | `7a+5+3a` | - | `10a+5` | suku-sejenis |
| EB3 | `jabarkan` | Sebuah petak sawah rawa memiliki 6 baris tanam, dan setiap baris berisi (x + 5) rumpun padi. Jabarkan bentuk aljabar 6(x + 5). | `x` | `6(x+5)` | - | `6x+30` | sifat-distributif |
| EB4 | `jabarkan` | Ada 4 keranjang ikan. Setiap keranjang berisi 3x ekor ikan, tetapi 7 ekor di antaranya mati. Jabarkan bentuk aljabar 4(3x − 7). | `x` | `4(3x-7)` | - | `12x-28` | sifat-distributif |
| EB5 | `sederhanakan` | Banyak semai pada dua petak persemaian dinyatakan dengan (2/3)a + (1/3)a + 5. Sederhanakan bentuk aljabar tersebut. | `a` | `(2/3)a+(1/3)a+5` | - | `a+5` | koefisien-pecahan |
| EB6 | `sederhanakan` | Luas sawah Pak Hasan adalah (9x + 2) hektare dan luas sawah Pak Ardi adalah (4x − 5) hektare. Jabarkan dan sederhanakan bentuk aljabar selisih luasnya, yaitu (9x + 2) − (4x − 5). | `x` | `(9x+2)-(4x-5)` | - | `5x+7` | menjabarkan-kurung |
| EB7 | `faktorkan` | Biaya perawatan lahan rawa dinyatakan dengan bentuk aljabar 15x + 10 (dalam ribu rupiah). Tulislah 15x + 10 dalam bentuk faktor. | `x` | `15x+10` | - | `5(3x+2)` | bentuk-faktor |
| EB8 | `sederhanakan` | Banyak bibit dari dua persemaian dinyatakan dengan 5(x + 2) + 3(2x − 1). Jabarkan dan sederhanakan bentuk aljabar tersebut. | `x` | `5(x+2)+3(2x-1)` | - | `11x+7` | distributif-dan-suku-sejenis |

### 8.3 Soal Sub-bab C (6 soal): Pemodelan dengan Bentuk Aljabar

| Kode | Jenis | Soal | Variabel | Ekspresi awal | Nilai variabel | Kunci | Subtopik |
| --- | --- | --- | --- | --- | --- | --- | --- |
| EC1 | `model` | Tinggi air di sebuah handil pada pagi hari adalah h cm. Saat pasang naik, tinggi air 25 cm lebih tinggi dari tinggi pagi hari. Tulislah bentuk aljabar untuk tinggi air saat pasang naik. | `h` | - | - | `h+25` | pemodelan-selisih |
| EC2 | `model` | Bu Sari mengumpulkan s ikat purun. Pak Darmo mengumpulkan 4 kali lipat banyak ikat purun Bu Sari. Tulislah bentuk aljabar untuk banyak ikat purun Pak Darmo. | `s` | - | - | `4s` | pemodelan-kelipatan |
| EC3 | `model` | Banyak itik Pak Darmo adalah d ekor. Banyak itik Pak Joko 12 ekor lebih sedikit dari 5 kali banyak itik Pak Darmo. Tulislah bentuk aljabar untuk banyak itik Pak Joko. | `d` | - | - | `5d-12` | pemodelan-dua-langkah |
| EC4 | `model` | Sebuah kolam ikan berisi 900 liter air. Air dikuras 30 liter setiap menit. Tulislah bentuk aljabar untuk sisa air di kolam setelah m menit. | `m` | - | - | `900-30m` | pemodelan-kuantitas-berubah |
| EC5 | `model` | Ongkos mengangkut hasil panen padi terdiri atas biaya muat tetap 15000 rupiah ditambah 2500 rupiah untuk setiap karung. Tulislah bentuk aljabar untuk ongkos mengangkut k karung. | `k` | - | - | `15000+2500k` | pemodelan-biaya |
| EC6 | `substitusi` | Banyak ikan haruan yang tersisa di sebuah keramba dinyatakan dengan bentuk aljabar 240 − 12h ekor, dengan h adalah banyak hari. Berapa ekor ikan yang tersisa setelah 15 hari? | `h` | `240-12h` | `h=15` | `60` | pemodelan-lalu-substitusi |

---

## 9. Daftar Periksa untuk Guru Pemeriksa

- [ ] Bahasa pada materi mudah dipahami siswa kelas VII yang baru mengenal aljabar; tidak ada istilah yang dipakai sebelum diperkenalkan.
- [ ] Setiap contoh dan hasil hitung benar (kunci kuis dan evaluasi sudah diverifikasi otomatis; periksa kewajaran cerita dan satuan).
- [ ] Konteks lahan basah (rawa, sawah, handil, perikanan, purun, jukung) wajar dan tidak menyesatkan; semua angka hanya rekaan latihan, bukan data lapangan.
- [ ] Tingkat kesulitan 5 soal tiap kuis naik bertahap; tidak ada soal yang menuntut materi dari sub-bab berikutnya. Pada kuis C, soal C5 sengaja berupa menghitung dari model yang sudah diberikan.
- [ ] Soal `model` hanya meminta bentuk aljabar, dan semua bentuk ekuivalen yang wajar diterima (mis. `p+4` dan `4+p`).
- [ ] Hint cadangan membantu **tanpa** menyebutkan jawaban akhir.
- [ ] Pembahasan jelas, singkat, dan konsisten dengan materi.
- [ ] Pembagian `mode` masuk akal: 5 soal `langkah` (A4, B2, B3, B4, C5) memang punya dua baris atau lebih, dan tiap langkah pada pembahasannya bisa ditulis siswa sebagai satu baris; 10 soal lainnya `langsung`.
- [ ] Tidak ada soal yang jawabannya hanya bisa diketahui dari gambar.
- [ ] 20 soal Evaluasi tidak mengulang soal kuis, komposisi 6/8/6 terpenuhi, dan tingkat kesulitannya setara kuis.
- [ ] Keputusan pengayaan: apakah perkalian dua kurung dan pemfaktoran bentuk kuadrat dijadikan soal opsional pada versi berikutnya.
