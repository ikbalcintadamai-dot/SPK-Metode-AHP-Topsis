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

    // 1. Cek atau insert ke tabel tahanan
    $existingTahanan = $db->get_row("SELECT * FROM tahanan WHERE kode_tahanan='$kode'");
    if (!$existingTahanan) {
        $db->query("INSERT INTO tahanan (kode_tahanan, nama, kasus) VALUES ('$kode', '$nama', '$kasus')");
    }

    // 2. Insert ke tabel alternatif
    $sql = "
        INSERT INTO alternatif
        (kode_alternatif, kode_tahanan, id_periode)
        VALUES
        ('$kode', '$kode', '$PERIODE')
    ";

    $result = $db->query($sql);

    if (!$result) {
        die("GAGAL INSERT!<br><br>
             <b>SQL:</b><br>$sql<br><br>
             <b>Pesan DB:</b> " . $db->get_results("SELECT 1"));
    }

    // 3. Insert penilaian untuk semua skema kriteria
    $db->query("
        INSERT INTO penilaian (kode_alternatif, id_skema, nilai)
        SELECT '$kode', sk.id_skema, 0
        FROM skema_kriteria sk WHERE sk.id_periode='$PERIODE'
    ");
}

header("Location: index.php?m=alternatif&periode=$PERIODE");
exit;
