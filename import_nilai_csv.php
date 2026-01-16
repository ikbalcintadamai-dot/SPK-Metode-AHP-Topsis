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

// buka file CSV
$file = fopen($_FILES['file_csv']['tmp_name'], 'r');

// ambil header (C1,C2,C3,...)
$header = fgetcsv($file);

// ===============================
// AMBIL ALTERNATIF (URUTAN FIX)
// ===============================
$alternatif = $db->get_results("
    SELECT kode_alternatif 
    FROM alternatif 
    WHERE id_periode = '$PERIODE'
    ORDER BY kode_alternatif
");

if (!$alternatif) {
    die('Tidak ada alternatif pada periode ini');
}

// ===============================
// AMBIL SKEMA KRITERIA (URUTAN FIX)
// ===============================
$skemas = $db->get_results("
    SELECT id_skema, kode_kriteria 
    FROM skema_kriteria 
    WHERE id_periode = '$PERIODE'
    ORDER BY kode_kriteria
");

if (!$skemas) {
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

    for ($j = 0; $j < count($skemas); $j++) {

        if (!isset($nilai_csv[$j])) continue;

        $nilai = floatval($nilai_csv[$j]);
        $id_skema = $skemas[$j]->id_skema;

        $db->query("
            UPDATE penilaian 
            SET nilai = '$nilai'
            WHERE kode_alternatif = '$kode_alt'
              AND id_skema = '$id_skema'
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
