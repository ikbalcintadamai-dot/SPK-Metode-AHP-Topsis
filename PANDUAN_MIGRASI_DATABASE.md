# Panduan Migrasi Database: `spk.sql` → `spk_fix.sql`

Dokumen ini berisi panduan step-by-step untuk melakukan migrasi dari skema database lama ke skema database baru (`spk_fix.sql`) yang sudah berelasi dengan foreign key.

---

## 📋 Ringkasan Perubahan Struktur Database

### Perbandingan Nama Tabel

| Database Lama       | Database Baru    | Keterangan                                           |
| ------------------- | ---------------- | ---------------------------------------------------- |
| `tb_alternatif`     | `alternatif`     | Struktur berubah total                               |
| `tb_kriteria`       | `kriteria`       | Atribut dipindah ke `skema_kriteria`                 |
| `tb_rel_alternatif` | `penilaian`      | Relasi via `id_skema`                                |
| `tb_rel_kriteria`   | `nilai_kriteria` | Kolom `ID1/ID2` → `kode_kriteria1/kode_kriteria2`    |
| `tb_periode`        | `periode`        | Struktur sama                                        |
| `tb_user`           | `user`           | Struktur sama                                        |
| _(tidak ada)_       | `tahanan`        | **TABEL BARU** - data master tahanan                 |
| _(tidak ada)_       | `skema_kriteria` | **TABEL BARU** - kriteria per periode dengan atribut |
| _(tidak ada)_       | `hasil`          | **TABEL BARU** - menyimpan hasil perhitungan         |

### Perubahan Struktur Detail

#### 1. Tabel `alternatif` (sebelumnya `tb_alternatif`)

```sql
-- LAMA
CREATE TABLE tb_alternatif (
    kode_alternatif VARCHAR(16),
    tahun YEAR(4),
    nama_alternatif VARCHAR(256),
    jabatan VARCHAR(256),
    total DOUBLE,
    rank INT,
    id_periode INT,
    id_alternatif INT PRIMARY KEY
);

-- BARU
CREATE TABLE alternatif (
    kode_alternatif VARCHAR(16) PRIMARY KEY,
    kode_tahanan VARCHAR(20),  -- FK ke tahanan
    id_periode INT             -- FK ke periode
);
```

**Perubahan:**

- `nama_alternatif` dan `jabatan` dipindah ke tabel `tahanan`
- `total` dan `rank` dipindah ke tabel `hasil`
- Kolom `tahun` dan `id_alternatif` dihapus
- Primary key berubah ke `kode_alternatif`

#### 2. Tabel `kriteria` (sebelumnya `tb_kriteria`)

```sql
-- LAMA
CREATE TABLE tb_kriteria (
    kode_kriteria VARCHAR(16),
    tahun YEAR(4),
    nama_kriteria VARCHAR(256),
    atribut VARCHAR(256),
    id_periode INT,
    PRIMARY KEY (kode_kriteria, tahun)
);

-- BARU
CREATE TABLE kriteria (
    kode_kriteria VARCHAR(20) PRIMARY KEY,
    nama_kriteria VARCHAR(256)
);
```

**Perubahan:**

- `atribut` dipindah ke tabel `skema_kriteria`
- `tahun` dan `id_periode` dihapus (kriteria sekarang master data)

#### 3. Tabel `skema_kriteria` (TABEL BARU)

```sql
CREATE TABLE skema_kriteria (
    id_skema INT PRIMARY KEY AUTO_INCREMENT,
    id_periode INT,      -- FK ke periode
    kode_kriteria VARCHAR(20), -- FK ke kriteria
    atribute VARCHAR(10) -- 'benefit' atau 'cost'
);
```

**Fungsi:** Menghubungkan kriteria dengan periode dan menyimpan atribut (benefit/cost)

#### 4. Tabel `tahanan` (TABEL BARU)

```sql
CREATE TABLE tahanan (
    kode_tahanan VARCHAR(20) PRIMARY KEY,
    nama VARCHAR(100),
    kasus VARCHAR(255)
);
```

**Fungsi:** Master data tahanan yang sebelumnya tersebar di `tb_alternatif`

#### 5. Tabel `penilaian` (sebelumnya `tb_rel_alternatif`)

```sql
-- LAMA
CREATE TABLE tb_rel_alternatif (
    ID INT PRIMARY KEY,
    tahun YEAR(4),
    kode_alternatif VARCHAR(16),
    kode_kriteria VARCHAR(16),
    nilai DOUBLE,
    id_periode INT
);

-- BARU
CREATE TABLE penilaian (
    id_penilaian INT PRIMARY KEY AUTO_INCREMENT,
    kode_alternatif VARCHAR(16), -- FK ke alternatif
    id_skema INT,                -- FK ke skema_kriteria
    nilai DOUBLE
);
```

**Perubahan:**

- `kode_kriteria` diganti dengan `id_skema` (reference ke `skema_kriteria`)
- `tahun` dan `id_periode` dihapus

#### 6. Tabel `nilai_kriteria` (sebelumnya `tb_rel_kriteria`)

```sql
-- LAMA
CREATE TABLE tb_rel_kriteria (
    ID INT PRIMARY KEY,
    tahun YEAR(4),
    ID1 VARCHAR(16),
    ID2 VARCHAR(16),
    nilai DOUBLE,
    id_periode INT
);

-- BARU
CREATE TABLE nilai_kriteria (
    id_nilai_kriteria INT PRIMARY KEY AUTO_INCREMENT,
    kode_kriteria1 VARCHAR(20), -- FK ke kriteria
    kode_kriteria2 VARCHAR(20), -- FK ke kriteria
    nilai DOUBLE
);
```

**Perubahan:**

- `ID1` dan `ID2` diganti menjadi `kode_kriteria1` dan `kode_kriteria2`
- `tahun` dan `id_periode` dihapus

#### 7. Tabel `hasil` (TABEL BARU)

```sql
CREATE TABLE hasil (
    id_hasil INT PRIMARY KEY AUTO_INCREMENT,
    total DOUBLE,
    peringkat INT,
    id_penilaian INT -- FK ke penilaian
);
```

**Fungsi:** Menyimpan hasil perhitungan (sebelumnya di `tb_alternatif.total` dan `tb_alternatif.rank`)

---

## 🔧 Tahap-Tahap Perubahan Code

### Tahap 1: Ubah File `config.php`

**File:** `config.php`

```php
// SEBELUM
$config["database_name"]='trial2';

// SESUDAH
$config["database_name"]='spk';
```

---

### Tahap 2: Ubah File `functions.php`

#### 2.1 Ubah Query Mengambil Alternatif (baris ~36)

```php
// SEBELUM
$rows = $db->get_results("SELECT kode_alternatif, nama_alternatif FROM tb_alternatif where id_periode = '".get('periode')."' ORDER BY kode_alternatif");

// SESUDAH
$rows = $db->get_results("
    SELECT a.kode_alternatif, t.nama AS nama_alternatif
    FROM alternatif a
    INNER JOIN tahanan t ON t.kode_tahanan = a.kode_tahanan
    WHERE a.id_periode = '".get('periode')."'
    ORDER BY a.kode_alternatif
");
```

#### 2.2 Ubah Query Mengambil Kriteria (baris ~41)

```php
// SEBELUM
$rows = $db->get_results("SELECT kode_kriteria, nama_kriteria, atribut FROM tb_kriteria where id_periode = '".get('periode')."' ORDER BY kode_kriteria");

// SESUDAH
$rows = $db->get_results("
    SELECT k.kode_kriteria, k.nama_kriteria, sk.atribute AS atribut
    FROM skema_kriteria sk
    INNER JOIN kriteria k ON k.kode_kriteria = sk.kode_kriteria
    WHERE sk.id_periode = '".get('periode')."'
    ORDER BY k.kode_kriteria
");
```

#### 2.3 Ubah Fungsi `AHP_get_relkriteria()` (baris ~50)

```php
// SEBELUM
$rows = $db->get_results("SELECT k.nama_kriteria, rk.ID1, rk.ID2, nilai
    FROM tb_rel_kriteria rk INNER JOIN tb_kriteria k ON k.kode_kriteria=rk.ID1
    where rk.id_periode=$PERIODE
    ORDER BY ID1, ID2");
foreach ($rows as $row) {
    $data[$row->ID1][$row->ID2] = $row->nilai;
}

// SESUDAH
$rows = $db->get_results("
    SELECT k.nama_kriteria, nk.kode_kriteria1, nk.kode_kriteria2, nk.nilai
    FROM nilai_kriteria nk
    INNER JOIN kriteria k ON k.kode_kriteria = nk.kode_kriteria1
    ORDER BY kode_kriteria1, kode_kriteria2
");
foreach ($rows as $row) {
    $data[$row->kode_kriteria1][$row->kode_kriteria2] = $row->nilai;
}
```

#### 2.4 Ubah Fungsi `TOPSIS_get_hasil_analisa()` (baris ~254)

```php
// SEBELUM
$rows = $db->get_results("SELECT
        a.kode_alternatif,
        k.kode_kriteria,
        ra.nilai
    FROM tb_alternatif a
    INNER JOIN tb_rel_alternatif ra
        ON ra.kode_alternatif = a.kode_alternatif
        AND ra.id_periode = a.id_periode
    INNER JOIN tb_kriteria k
        ON k.kode_kriteria = ra.kode_kriteria
        AND k.id_periode = a.id_periode
    WHERE a.id_periode = '$PERIODE'
    ORDER BY a.kode_alternatif, k.kode_kriteria");

// SESUDAH
$rows = $db->get_results("
    SELECT
        a.kode_alternatif,
        k.kode_kriteria,
        p.nilai
    FROM alternatif a
    INNER JOIN penilaian p ON p.kode_alternatif = a.kode_alternatif
    INNER JOIN skema_kriteria sk ON sk.id_skema = p.id_skema AND sk.id_periode = a.id_periode
    INNER JOIN kriteria k ON k.kode_kriteria = sk.kode_kriteria
    WHERE a.id_periode = '$PERIODE'
    ORDER BY a.kode_alternatif, k.kode_kriteria
");
```

#### 2.5 Ubah Fungsi `AHP_get_alternatif_option()` (baris ~128)

```php
// SEBELUM
$rows = $db->get_results("SELECT kode_alternatif, nama_alternatif FROM tb_alternatif ORDER BY kode_alternatif");

// SESUDAH
$rows = $db->get_results("
    SELECT a.kode_alternatif, t.nama AS nama_alternatif
    FROM alternatif a
    INNER JOIN tahanan t ON t.kode_tahanan = a.kode_tahanan
    ORDER BY a.kode_alternatif
");
```

---

### Tahap 3: Ubah File `aksi.php`

#### 3.1 Ubah Blok LOGIN (baris ~14)

```php
// SEBELUM
$row = $db->get_row("SELECT * FROM tb_user WHERE user='$user' AND pass='$pass'");

// SESUDAH
$row = $db->get_row("SELECT * FROM user WHERE user='$user' AND pass='$pass'");
```

#### 3.2 Ubah Blok GANTI PASSWORD (baris ~33 dan ~43)

```php
// SEBELUM
$row = $db->get_row("SELECT * FROM tb_user WHERE user='{$_SESSION['login']}' AND pass='$pass1'");
$db->query("UPDATE tb_user SET pass='$pass2' WHERE user='{$_SESSION['login']}'");

// SESUDAH
$row = $db->get_row("SELECT * FROM user WHERE user='{$_SESSION['login']}' AND pass='$pass1'");
$db->query("UPDATE user SET pass='$pass2' WHERE user='{$_SESSION['login']}'");
```

#### 3.3 Ubah Blok ALTERNATIF TAMBAH (baris ~59-89)

```php
// SEBELUM
$db->query("
    INSERT INTO tb_alternatif (tahun, kode_alternatif, nama_alternatif, jabatan, id_periode)
    VALUES ('$tahun', '$kode', '$nama', '$jabatan', '$PERIODE')
");
$db->query("
    INSERT INTO tb_rel_alternatif (tahun, kode_alternatif, kode_kriteria, nilai, id_periode)
    SELECT '$tahun', '$kode', k.kode_kriteria, 0, '$PERIODE'
    FROM tb_kriteria k WHERE k.id_periode='$PERIODE'
");

// SESUDAH
// 1. Cek atau insert ke tabel tahanan
$existingTahanan = $db->get_row("SELECT * FROM tahanan WHERE kode_tahanan='$kode'");
if (!$existingTahanan) {
    $db->query("INSERT INTO tahanan (kode_tahanan, nama, kasus) VALUES ('$kode', '$nama', '$jabatan')");
}

// 2. Insert ke tabel alternatif
$db->query("
    INSERT INTO alternatif (kode_alternatif, kode_tahanan, id_periode)
    VALUES ('$kode', '$kode', '$PERIODE')
");

// 3. Insert ke tabel penilaian (untuk setiap skema kriteria pada periode ini)
$db->query("
    INSERT INTO penilaian (kode_alternatif, id_skema, nilai)
    SELECT '$kode', sk.id_skema, 0
    FROM skema_kriteria sk WHERE sk.id_periode='$PERIODE'
");
```

> **Catatan:** Anda perlu menentukan logic bagaimana `kode_tahanan` ditentukan. Contoh di atas mengasumsikan `kode_alternatif` sama dengan `kode_tahanan`.

#### 3.4 Ubah Blok ALTERNATIF UBAH (baris ~94-113)

```php
// SEBELUM
$db->query("
    UPDATE tb_alternatif
    SET nama_alternatif='$nama', jabatan='$jabatan'
    WHERE kode_alternatif='".esc_field(get('ID'))."' AND id_periode='$PERIODE'
");

// SESUDAH
// Dapatkan kode_tahanan dari alternatif
$alt = $db->get_row("SELECT kode_tahanan FROM alternatif WHERE kode_alternatif='".esc_field(get('ID'))."' AND id_periode='$PERIODE'");
if ($alt) {
    $db->query("
        UPDATE tahanan
        SET nama='$nama', kasus='$jabatan'
        WHERE kode_tahanan='{$alt->kode_tahanan}'
    ");
}
```

#### 3.5 Ubah Blok ALTERNATIF HAPUS (baris ~118-129)

```php
// SEBELUM
$db->query("DELETE FROM tb_alternatif WHERE kode_alternatif='$id' AND id_periode='$PERIODE'");
$db->query("DELETE FROM tb_rel_alternatif WHERE kode_alternatif='$id' AND id_periode='$PERIODE'");

// SESUDAH (Foreign Key dengan ON DELETE CASCADE akan menangani penilaian)
$db->query("DELETE FROM alternatif WHERE kode_alternatif='$id' AND id_periode='$PERIODE'");
// penilaian akan terhapus otomatis karena FK CASCADE
```

#### 3.6 Ubah Blok KRITERIA TAMBAH (baris ~327-370)

```php
// SEBELUM
$db->query("
    INSERT INTO tb_kriteria (tahun, kode_kriteria, nama_kriteria, atribut, id_periode)
    VALUES ('$tahun', '$kode', '$nama', '$atribut', '$PERIODE')
");
$db->query("
    INSERT INTO tb_rel_kriteria (tahun, ID1, ID2, nilai, id_periode)
    SELECT '$tahun', '$kode', k.kode_kriteria, 1, '$PERIODE'
    FROM tb_kriteria k WHERE k.id_periode='$PERIODE'
");
// ... dan seterusnya

// SESUDAH
// 1. Cek atau insert ke tabel kriteria (master data)
$existingKriteria = $db->get_row("SELECT * FROM kriteria WHERE kode_kriteria='$kode'");
if (!$existingKriteria) {
    $db->query("INSERT INTO kriteria (kode_kriteria, nama_kriteria) VALUES ('$kode', '$nama')");
}

// 2. Insert ke tabel skema_kriteria
$db->query("
    INSERT INTO skema_kriteria (id_periode, kode_kriteria, atribute)
    VALUES ('$PERIODE', '$kode', '$atribut')
");
$newSkemaId = $db->insert_id(); // atau gunakan LAST_INSERT_ID()

// 3. Insert ke nilai_kriteria (matriks AHP)
$db->query("
    INSERT INTO nilai_kriteria (kode_kriteria1, kode_kriteria2, nilai)
    SELECT '$kode', k.kode_kriteria, 1
    FROM kriteria k
    INNER JOIN skema_kriteria sk ON sk.kode_kriteria = k.kode_kriteria
    WHERE sk.id_periode='$PERIODE'
");
$db->query("
    INSERT INTO nilai_kriteria (kode_kriteria1, kode_kriteria2, nilai)
    SELECT k.kode_kriteria, '$kode', 1
    FROM kriteria k
    INNER JOIN skema_kriteria sk ON sk.kode_kriteria = k.kode_kriteria
    WHERE sk.id_periode='$PERIODE'
");

// 4. Insert penilaian untuk semua alternatif
$db->query("
    INSERT INTO penilaian (kode_alternatif, id_skema, nilai)
    SELECT a.kode_alternatif, '$newSkemaId', 0
    FROM alternatif a WHERE a.id_periode='$PERIODE'
");
```

#### 3.7 Ubah Blok KRITERIA UBAH (baris ~376-397)

```php
// SEBELUM
$db->query("
    UPDATE tb_kriteria
    SET kode_kriteria='$kode', nama_kriteria='$nama', atribut='$atribut'
    WHERE kode_kriteria='$old' AND id_periode='$PERIODE'
");

// SESUDAH
// Update tabel kriteria (master)
$db->query("UPDATE kriteria SET kode_kriteria='$kode', nama_kriteria='$nama' WHERE kode_kriteria='$old'");
// Update tabel skema_kriteria (atribut)
$db->query("UPDATE skema_kriteria SET kode_kriteria='$kode', atribute='$atribut' WHERE kode_kriteria='$old' AND id_periode='$PERIODE'");
```

#### 3.8 Ubah Blok KRITERIA HAPUS (baris ~403-417)

```php
// SEBELUM
$db->query("DELETE FROM tb_kriteria WHERE kode_kriteria='$id' AND id_periode='$PERIODE'");
$db->query("DELETE FROM tb_rel_kriteria WHERE id_periode='$PERIODE' AND (ID1='$id' OR ID2='$id')");
$db->query("DELETE FROM tb_rel_alternatif WHERE kode_kriteria='$id' AND id_periode='$PERIODE'");

// SESUDAH (FK CASCADE akan menangani penilaian dan nilai_kriteria)
$db->query("DELETE FROM skema_kriteria WHERE kode_kriteria='$id' AND id_periode='$PERIODE'");
// penilaian akan terhapus otomatis
// nilai_kriteria akan terhapus otomatis
```

#### 3.9 Ubah Blok UPDATE RELASI ALTERNATIF (baris ~423-443)

```php
// SEBELUM
$db->query("
    UPDATE tb_rel_alternatif
    SET nilai='$nilai'
    WHERE ID='$ID' AND id_periode='$periode'
");

// SESUDAH
$db->query("
    UPDATE penilaian
    SET nilai='$nilai'
    WHERE id_penilaian='$ID'
");
```

#### 3.10 Ubah Blok RELASI KRITERIA AHP (baris ~449-472)

```php
// SEBELUM
$db->query("UPDATE tb_rel_kriteria SET nilai='$nilai' WHERE ID1='$ID1' AND ID2='$ID2' AND id_periode='$PERIODE'");
$db->query("UPDATE tb_rel_kriteria SET nilai=1/$nilai WHERE ID1='$ID2' AND ID2='$ID1' AND id_periode='$PERIODE'");

// SESUDAH
$db->query("UPDATE nilai_kriteria SET nilai='$nilai' WHERE kode_kriteria1='$ID1' AND kode_kriteria2='$ID2'");
$db->query("UPDATE nilai_kriteria SET nilai=1/$nilai WHERE kode_kriteria1='$ID2' AND kode_kriteria2='$ID1'");
```

#### 3.11 Ubah Blok PERIODE (tidak banyak berubah)

```php
// SEBELUM
tb_periode

// SESUDAH
periode
```

#### 3.12 Ubah Blok IMPORT (baris ~225-322 dan ~535-592)

Semua query yang referensi `tb_alternatif`, `tb_rel_alternatif`, `tb_kriteria` harus diubah sesuai struktur baru.

---

### Tahap 4: Ubah File `alternatif.php`

#### 4.1 Ubah Query Periode (baris ~5)

```php
// SEBELUM
$periodes = $db->get_results("SELECT * FROM tb_periode ORDER BY tahun");

// SESUDAH
$periodes = $db->get_results("SELECT * FROM periode ORDER BY tahun");
```

#### 4.2 Ubah Query Alternatif (baris ~61)

```php
// SEBELUM
$rows = $db->get_results("SELECT * FROM tb_alternatif WHERE (nama_alternatif LIKE '%$q%' and id_periode = $PERIODE) ORDER BY kode_alternatif");

// SESUDAH
$rows = $db->get_results("
    SELECT a.kode_alternatif, t.nama AS nama_alternatif, t.kasus AS jabatan
    FROM alternatif a
    INNER JOIN tahanan t ON t.kode_tahanan = a.kode_tahanan
    WHERE t.nama LIKE '%$q%' AND a.id_periode = $PERIODE
    ORDER BY a.kode_alternatif
");
```

---

### Tahap 5: Ubah File `kriteria.php`

#### 5.1 Ubah Query Periode (baris ~5)

```php
// SEBELUM
$periodes = $db->get_results("SELECT * FROM tb_periode ORDER BY tahun");

// SESUDAH
$periodes = $db->get_results("SELECT * FROM periode ORDER BY tahun");
```

#### 5.2 Ubah Query Kriteria (baris ~52)

```php
// SEBELUM
$rows = $db->get_results("SELECT * FROM tb_kriteria WHERE nama_kriteria LIKE '%$q%' and id_periode = '$PERIODE' ORDER BY kode_kriteria");

// SESUDAH
$rows = $db->get_results("
    SELECT k.kode_kriteria, k.nama_kriteria, sk.atribute AS atribut
    FROM skema_kriteria sk
    INNER JOIN kriteria k ON k.kode_kriteria = sk.kode_kriteria
    WHERE k.nama_kriteria LIKE '%$q%' AND sk.id_periode = '$PERIODE'
    ORDER BY k.kode_kriteria
");
```

---

### Tahap 6: Ubah File `rel_alternatif.php`

#### 6.1 Ubah Query Periode (baris ~5-6)

```php
// SEBELUM
$PERIODE = $db->get_var("SELECT id_periode FROM tb_periode ORDER BY id_periode DESC LIMIT 1");

// SESUDAH
$PERIODE = $db->get_var("SELECT id_periode FROM periode ORDER BY id_periode DESC LIMIT 1");
```

#### 6.2 Ubah Query Alternatif (baris ~14-19)

```php
// SEBELUM
$rows = $db->get_results("SELECT * FROM tb_alternatif WHERE nama_alternatif LIKE '%$q%' AND id_periode = '$PERIODE' ORDER BY kode_alternatif");

// SESUDAH
$rows = $db->get_results("
    SELECT a.kode_alternatif, t.nama AS nama_alternatif
    FROM alternatif a
    INNER JOIN tahanan t ON t.kode_tahanan = a.kode_tahanan
    WHERE t.nama LIKE '%$q%' AND a.id_periode = '$PERIODE'
    ORDER BY a.kode_alternatif
");
```

#### 6.3 Ubah Blok Inisialisasi Relasi Otomatis (baris ~24-48)

```php
// SEBELUM
$cek = $db->get_var("SELECT COUNT(*) FROM tb_rel_alternatif WHERE kode_alternatif='$alt->kode_alternatif' AND id_periode='$PERIODE'");
$kriterias = $db->get_results("SELECT kode_kriteria FROM tb_kriteria WHERE id_periode ='$PERIODE'");
$db->query("INSERT INTO tb_rel_alternatif (kode_alternatif, kode_kriteria, nilai, id_periode) VALUES ('$alt->kode_alternatif', '$k->kode_kriteria', 0, '$PERIODE')");

// SESUDAH
$cek = $db->get_var("
    SELECT COUNT(*) FROM penilaian p
    INNER JOIN skema_kriteria sk ON sk.id_skema = p.id_skema
    WHERE p.kode_alternatif='$alt->kode_alternatif' AND sk.id_periode='$PERIODE'
");
$skemas = $db->get_results("SELECT id_skema FROM skema_kriteria WHERE id_periode ='$PERIODE'");
$db->query("INSERT INTO penilaian (kode_alternatif, id_skema, nilai) VALUES ('$alt->kode_alternatif', '$sk->id_skema', 0)");
```

#### 6.4 Ubah Query Count Kriteria (baris ~107)

```php
// SEBELUM
$heads = $db->get_var("SELECT COUNT(*) FROM tb_kriteria WHERE id_periode = '$PERIODE'");

// SESUDAH
$heads = $db->get_var("SELECT COUNT(*) FROM skema_kriteria WHERE id_periode = '$PERIODE'");
```

---

### Tahap 7: Ubah File `rel_kriteria.php`

#### 7.1 Ubah Query Periode (baris ~5-6 dan ~13)

```php
// SEBELUM
$PERIODE = $db->get_var("SELECT id_periode FROM tb_periode ORDER BY id_periode DESC LIMIT 1");
$periodes = $db->get_results("SELECT * FROM tb_periode ORDER BY id_periode");

// SESUDAH
$PERIODE = $db->get_var("SELECT id_periode FROM periode ORDER BY id_periode DESC LIMIT 1");
$periodes = $db->get_results("SELECT * FROM periode ORDER BY id_periode");
```

#### 7.2 Ubah Query Relasi Kriteria (baris ~40-46)

```php
// SEBELUM
$rows = $db->get_results("
    SELECT k.nama_kriteria, rk.ID1, rk.ID2, rk.nilai
    FROM tb_rel_kriteria rk
        INNER JOIN tb_kriteria k ON k.kode_kriteria = rk.ID1
    WHERE rk.id_periode = '$PERIODE'
    ORDER BY rk.ID1, rk.ID2
");

// SESUDAH
$rows = $db->get_results("
    SELECT k.nama_kriteria, nk.kode_kriteria1 AS ID1, nk.kode_kriteria2 AS ID2, nk.nilai
    FROM nilai_kriteria nk
    INNER JOIN kriteria k ON k.kode_kriteria = nk.kode_kriteria1
    ORDER BY nk.kode_kriteria1, nk.kode_kriteria2
");
```

---

### Tahap 8: Ubah File `hitung.php`

#### 8.1 Ubah Query Periode (baris ~10)

```php
// SEBELUM
$periodes = $db->get_results("SELECT * FROM tb_periode ORDER BY tahun");

// SESUDAH
$periodes = $db->get_results("SELECT * FROM periode ORDER BY tahun");
```

#### 8.2 Ubah Query Cek Nilai (baris ~26)

```php
// SEBELUM
$c = $db->get_results("SELECT * FROM tb_rel_alternatif WHERE nilai>0 and id_periode=$PERIODE");

// SESUDAH
$c = $db->get_results("
    SELECT p.* FROM penilaian p
    INNER JOIN skema_kriteria sk ON sk.id_skema = p.id_skema
    WHERE p.nilai > 0 AND sk.id_periode = $PERIODE
");
```

#### 8.3 Ubah Query Update Hasil Ranking (baris ~360)

```php
// SEBELUM
$db->query("UPDATE tb_alternatif SET total='$value', rank='$no' WHERE kode_alternatif='$key'");

// SESUDAH
// Dapatkan id_penilaian untuk alternatif ini
$penilaianId = $db->get_var("
    SELECT p.id_penilaian FROM penilaian p
    INNER JOIN skema_kriteria sk ON sk.id_skema = p.id_skema
    WHERE p.kode_alternatif = '$key' AND sk.id_periode = $PERIODE
    LIMIT 1
");
// Cek apakah sudah ada hasil
$existingHasil = $db->get_row("SELECT * FROM hasil WHERE id_penilaian = '$penilaianId'");
if ($existingHasil) {
    $db->query("UPDATE hasil SET total='$value', peringkat='$no' WHERE id_penilaian = '$penilaianId'");
} else {
    $db->query("INSERT INTO hasil (total, peringkat, id_penilaian) VALUES ('$value', '$no', '$penilaianId')");
}
```

---

### Tahap 9: Ubah File Lainnya

#### 9.1 File `periode.php`

- Ubah semua referensi `tb_periode` menjadi `periode`

#### 9.2 File `login.php`

- Ubah referensi `tb_user` menjadi `user` jika ada

#### 9.3 File Cetak (`cetak.php`, `alternatif_cetak.php`, `kriteria_cetak.php`, `hitung_cetak.php`, `periode_cetak.php`)

- Ubah semua query sesuai struktur baru

#### 9.4 File Form (`alternatif_tambah.php`, `alternatif_ubah.php`, `kriteria_tambah.php`, `kriteria_ubah.php`, `periode_tambah.php`, `periode_ubah.php`, `rel_alternatif_ubah.php`)

- Ubah query SELECT untuk mengambil data sesuai struktur baru

---

## ⚠️ Catatan Penting

### 1. Perhatian pada Foreign Key

Database baru menggunakan `ON DELETE CASCADE` dan `ON UPDATE CASCADE`. Artinya:

- Menghapus `periode` akan menghapus semua `alternatif`, `skema_kriteria` terkait
- Menghapus `alternatif` akan menghapus semua `penilaian` terkait
- Menghapus `skema_kriteria` akan menghapus semua `penilaian` terkait

### 2. Perubahan Logic Nilai Kriteria

Di database baru, `nilai_kriteria` tidak lagi per-periode. Jika Anda ingin nilai perbandingan kriteria berbeda per-periode, Anda perlu menambahkan kolom `id_periode` ke tabel tersebut.

### 3. Migrasi Data

Sebelum menjalankan sistem dengan database baru, Anda perlu:

1. Backup database lama
2. Migrasi data dari tabel lama ke tabel baru
3. Khususnya, extract data `nama_alternatif` dan `jabatan` ke tabel `tahanan`
4. Buat mapping dari `kode_kriteria` lama ke `id_skema` baru

### 4. Testing

Setelah semua perubahan dilakukan:

1. Test CRUD Periode
2. Test CRUD Kriteria
3. Test CRUD Alternatif
4. Test Input Nilai Bobot Alternatif
5. Test Input Nilai Bobot Kriteria (AHP)
6. Test Perhitungan TOPSIS
7. Test Cetak Laporan

---

## 📁 Daftar File yang Perlu Diubah

| No  | File                      | Prioritas |
| --- | ------------------------- | --------- |
| 1   | `config.php`              | Tinggi    |
| 2   | `functions.php`           | Tinggi    |
| 3   | `aksi.php`                | Tinggi    |
| 4   | `alternatif.php`          | Tinggi    |
| 5   | `kriteria.php`            | Tinggi    |
| 6   | `rel_alternatif.php`      | Tinggi    |
| 7   | `rel_kriteria.php`        | Tinggi    |
| 8   | `hitung.php`              | Tinggi    |
| 9   | `periode.php`             | Medium    |
| 10  | `login.php`               | Medium    |
| 11  | `alternatif_tambah.php`   | Medium    |
| 12  | `alternatif_ubah.php`     | Medium    |
| 13  | `kriteria_tambah.php`     | Medium    |
| 14  | `kriteria_ubah.php`       | Medium    |
| 15  | `periode_tambah.php`      | Medium    |
| 16  | `periode_ubah.php`        | Medium    |
| 17  | `rel_alternatif_ubah.php` | Medium    |
| 18  | `cetak.php`               | Rendah    |
| 19  | `alternatif_cetak.php`    | Rendah    |
| 20  | `kriteria_cetak.php`      | Rendah    |
| 21  | `hitung_cetak.php`        | Rendah    |
| 22  | `periode_cetak.php`       | Rendah    |
| 23  | `import_nilai_csv.php`    | Rendah    |

---

Selamat belajar! 🎉

Jika ada pertanyaan atau butuh klarifikasi lebih lanjut, silakan tanyakan.
