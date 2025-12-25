<?php
include 'functions.php';

$PERIODE = esc_field(get('periode'));

if (!isset($_FILES['csv_file'])) {
    die("File tidak ditemukan.");
}

if ($_FILES['csv_file']['error'] !== 0) {
    die("Upload error: " . $_FILES['csv_file']['error']);
}

$file = $_FILES['csv_file']['tmp_name'];
$csv = array_map('str_getcsv', file($file));

unset($csv[0]); // hapus header

foreach ($csv as $row) {

    if (count($row) < 3) {
        die("CSV tidak valid. Format harus: kode_alternatif, nama_alternatif, kasus");
    }

    $kode = esc_field($row[0]);
    $nama = esc_field($row[1]);
    $kasus = esc_field($row[2]);

    // INSERT tanpa modifikasi apapun
    $sql = "
        INSERT INTO tb_alternatif
        (kode_alternatif, nama_alternatif, kasus, id_periode, tahun, rank, total)
        VALUES
        ('$kode', '$nama', '$kasus', '$PERIODE', '', 0, 0)
    ";

    $result = $db->query($sql);

    if (!$result) {
        die("GAGAL INSERT!<br><br>
             <b>SQL:</b><br>$sql<br><br>
             <b>Pesan DB:</b> " . $db->get_results("SELECT 1"));
    }
}

header("Location: index.php?m=alternatif&periode=$PERIODE");
exit;
