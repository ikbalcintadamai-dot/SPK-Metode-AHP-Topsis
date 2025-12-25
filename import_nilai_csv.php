<?php
// pastikan file dipanggil dari aksi.php
if (!defined('ABSPATH')) die('Akses ditolak');

// ambil periode
$PERIODE = get('periode');
if (!$PERIODE) {
    die('Periode tidak valid');
}

// validasi file
if (!isset($_FILES['file_csv']) || $_FILES['file_csv']['error'] != 0) {
    die('File CSV tidak ditemukan');
}

var_dump($_FILES['file_csv']);
die();

// buka file CSV
$file = fopen($_FILES['file_csv']['tmp_name'], 'r');

// ambil header (C1,C2,C3,...)
$header = fgetcsv($file);

// ===============================
// AMBIL ALTERNATIF (URUTAN FIX)
// ===============================
$alternatif = $db->get_results("
    SELECT kode_alternatif 
    FROM tb_alternatif 
    WHERE id_periode = '$PERIODE'
    ORDER BY kode_alternatif
");

if (!$alternatif) {
    die('Tidak ada alternatif pada periode ini');
}

// ===============================
// AMBIL KRITERIA (URUTAN FIX)
// ===============================
$kriteria = $db->get_results("
    SELECT kode_kriteria 
    FROM tb_kriteria 
    WHERE id_periode = '$PERIODE'
    ORDER BY kode_kriteria
");

if (!$kriteria) {
    die('Kriteria belum tersedia');
}

// ===============================
// HITUNG JUMLAH BARIS CSV
// ===============================
$csv_rows = [];
while (($row = fgetcsv($file)) !== false) {
    $csv_rows[] = $row;
}
fclose($file);

// VALIDASI JUMLAH BARIS
if (count($csv_rows) != count($alternatif)) {
    die('Jumlah baris CSV tidak sesuai dengan jumlah alternatif');
}

// ===============================
// PROSES UPDATE NILAI
// ===============================
for ($i = 0; $i < count($alternatif); $i++) {

    $kode_alt = $alternatif[$i]->kode_alternatif;
    $nilai_csv = $csv_rows[$i];

    for ($j = 0; $j < count($kriteria); $j++) {

        if (!isset($nilai_csv[$j])) continue;

        $nilai = floatval($nilai_csv[$j]);
        $kode_kri = $kriteria[$j]->kode_kriteria;

        $db->query("
            UPDATE tb_rel_alternatif 
            SET nilai = '$nilai'
            WHERE kode_alternatif = '$kode_alt'
              AND kode_kriteria = '$kode_kri'
              AND id_periode = '$PERIODE'
        ");
    }
}

// selesai
echo "
<script>
    alert('Import nilai CSV berhasil');
    window.location='?m=rel_alternatif&periode=$PERIODE';
</script>
";
