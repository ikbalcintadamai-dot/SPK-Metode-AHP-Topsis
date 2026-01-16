<?php
require_once 'functions.php';

// PERIODE aktif
$PERIODE = esc_field(get('periode') ?: $PERIODE);

/* ============================================================
 *  LOGIN
 * ============================================================ */
if ($act == 'login') {
    $user = esc_field($_POST['user']);
    $pass = esc_field($_POST['pass']);

    $row = $db->get_row("SELECT * FROM user WHERE user='$user' AND pass='$pass'");
    if ($row) {
        $_SESSION['login'] = $row->user;
        $_SESSION['level'] = strtolower($row->level);
        redirect_js("index.php");
    } else {
        print_msg("Salah kombinasi username dan password.");
    }
}

/* ============================================================
 *  GANTI PASSWORD
 * ============================================================ */
elseif ($mod == 'password') {

    $pass1 = $_POST['pass1'];
    $pass2 = $_POST['pass2'];
    $pass3 = $_POST['pass3'];

    $row = $db->get_row("SELECT * FROM user 
        WHERE user='{$_SESSION['login']}' AND pass='$pass1'");

    if ($pass1 == '' || $pass2 == '' || $pass3 == '')
        print_msg("Field bertanda * tidak boleh kosong!");
    elseif (!$row)
        print_msg('Password lama salah.');
    elseif ($pass2 != $pass3)
        print_msg('Password baru dan konfirmasi tidak sama.');
    else {
        $db->query("UPDATE user SET pass='$pass2' WHERE user='{$_SESSION['login']}'");
        print_msg('Password berhasil diubah.', 'success');
    }
}

/* ============================================================
 *  LOGOUT
 * ============================================================ */
elseif ($act == 'logout') {
    unset($_SESSION['login']);
    header("location:login.php");
}

/* ============================================================
 *  ALTERNATIF TAMBAH
 * ============================================================ */
elseif ($mod == 'alternatif_tambah') {

    $kode = esc_field($_POST['kode']);
    $nama = esc_field($_POST['nama']);
    $jabatan = esc_field($_POST['jabatan']);

    if ($kode == '' || $nama == '')
        print_msg("Field bertanda * tidak boleh kosong!");
    elseif ($db->get_row("SELECT 1 FROM alternatif 
        WHERE kode_alternatif='$kode' AND id_periode='$PERIODE'"))
        print_msg("Kode alternatif sudah ada!");
    else {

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

        redirect_js("index.php?m=alternatif&periode=$PERIODE");
    }
}

/* ============================================================
 *  ALTERNATIF UBAH
 * ============================================================ */
elseif ($mod == 'alternatif_ubah') {

    $kode = esc_field($_POST['kode']);
    $nama = esc_field($_POST['nama']);
    $jabatan = esc_field($_POST['jabatan']);

    if ($nama == '')
        print_msg("Nama tidak boleh kosong!");
    else {

        // Dapatkan kode_tahanan dari alternatif
        $alt = $db->get_row("SELECT kode_tahanan FROM alternatif WHERE kode_alternatif='".esc_field(get('ID'))."' AND id_periode='$PERIODE'");
        if ($alt) {
            $db->query("
                UPDATE tahanan
                SET nama='$nama', kasus='$jabatan'
                WHERE kode_tahanan='{$alt->kode_tahanan}'
            ");
        }

        redirect_js("index.php?m=alternatif&periode=$PERIODE");
    }
}

/* ============================================================
 *  ALTERNATIF HAPUS
 * ============================================================ */
elseif ($act == 'alternatif_hapus') {

    $id = esc_field(get('ID'));

    // Foreign Key dengan ON DELETE CASCADE akan menangani penilaian
    $db->query("DELETE FROM alternatif WHERE kode_alternatif='$id' AND id_periode='$PERIODE'");

    redirect_js("index.php?m=alternatif&periode=$PERIODE");
}

/* ============================================================
 *  ALTERNATIF IMPORT CSV
 * ============================================================ */
elseif ($act == 'import_alternatif') {

    if (!isset($_FILES['file']['tmp_name']) || $_FILES['file']['tmp_name'] == '') {
        echo "<script>alert('File tidak ditemukan!'); history.back();</script>";
        exit;
    }

    $file = $_FILES['file']['tmp_name'];

    // ==== BACA CSV DENGAN PEMISAH ; ====
    if (($handle = fopen($file, "r")) !== FALSE) {

        $rows = [];
        while (($data = fgetcsv($handle, 1000, ";")) !== FALSE) {
            // Buat minimal 5 kolom agar tidak error
            for ($i = 0; $i < 5; $i++) {
                if (!isset($data[$i])) $data[$i] = "";
            }
            $rows[] = $data;
        }

        fclose($handle);

        if (count($rows) == 0) {
            echo "<script>alert('File kosong!'); history.back();</script>";
            exit;
        }

        $success = 0;
        $failed = 0;

        foreach ($rows as $index => $data) {

            $kode     = esc_field(trim($data[0]));
            $nama     = esc_field(trim($data[1]));
            $kasus    = esc_field(trim($data[2]));
            $periodeX = esc_field(trim($data[4])) !== "" ? esc_field(trim($data[4])) : $PERIODE;

            // Hilangkan BOM di kolom pertama
            $kode = preg_replace('/^\xEF\xBB\xBF/', '', $kode);

            // Abaikan baris kosong
            if ($kode === "" || $nama === "") {
                $failed++;
                continue;
            }

            // Cek duplikasi
            $cek = $db->get_row("SELECT 1 FROM alternatif
                WHERE kode_alternatif='$kode' AND id_periode='$periodeX'");

            if ($cek) {
                $failed++;
                continue;
            }

            // 1. Cek atau insert ke tabel tahanan
            $existingTahanan = $db->get_row("SELECT * FROM tahanan WHERE kode_tahanan='$kode'");
            if (!$existingTahanan) {
                $db->query("INSERT INTO tahanan (kode_tahanan, nama, kasus) VALUES ('$kode', '$nama', '$kasus')");
            }

            // 2. Insert ke tabel alternatif
            $ins = $db->query("
                INSERT INTO alternatif (kode_alternatif, kode_tahanan, id_periode)
                VALUES ('$kode', '$kode', '$periodeX')
            ");

            if ($ins) {

                // 3. Insert penilaian untuk semua skema kriteria
                $db->query("
                    INSERT INTO penilaian (kode_alternatif, id_skema, nilai)
                    SELECT '$kode', sk.id_skema, 0
                    FROM skema_kriteria sk WHERE sk.id_periode='$periodeX'
                ");

                $success++;
            } else {
                $failed++;
            }
        }

        echo "
            <script>
                alert('Import selesai! Berhasil: $success | Gagal: $failed');
                window.location='index.php?m=alternatif&periode=$PERIODE';
            </script>
        ";
        exit;

    } else {
        echo "<script>alert('Tidak bisa membuka file CSV.'); history.back();</script>";
        exit;
    }
}

/* ============================================================
 *  KRITERIA TAMBAH
 * ============================================================ */
elseif ($mod == 'kriteria_tambah') {

    $kode = esc_field($_POST['kode']);
    $nama = esc_field($_POST['nama']);
    $atribut = esc_field($_POST['atribut']);

    if ($kode == '' || $nama == '' || $atribut == '')
        print_msg("Field bertanda * tidak boleh kosong!");
    elseif ($db->get_row("SELECT 1 FROM skema_kriteria 
        WHERE kode_kriteria='$kode' AND id_periode='$PERIODE'"))
        print_msg("Kode kriteria sudah ada!");
    else {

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
        $newSkemaId = $db->insert_id;

        // 3. Insert ke nilai_kriteria (matriks AHP)
        $db->query("
            INSERT INTO nilai_kriteria (kode_kriteria1, kode_kriteria2, nilai)
            SELECT '$kode', sk.kode_kriteria, 1
            FROM skema_kriteria sk
            WHERE sk.id_periode='$PERIODE'
        ");
        $db->query("
            INSERT INTO nilai_kriteria (kode_kriteria1, kode_kriteria2, nilai)
            SELECT sk.kode_kriteria, '$kode', 1
            FROM skema_kriteria sk
            WHERE sk.id_periode='$PERIODE' AND sk.kode_kriteria <> '$kode'
        ");

        // 4. Insert penilaian untuk semua alternatif
        $db->query("
            INSERT INTO penilaian (kode_alternatif, id_skema, nilai)
            SELECT a.kode_alternatif, '$newSkemaId', 0
            FROM alternatif a WHERE a.id_periode='$PERIODE'
        ");

        redirect_js("index.php?m=kriteria&periode=$PERIODE");
    }
}

/* ============================================================
 *  KRITERIA UBAH
 * ============================================================ */
elseif ($mod == 'kriteria_ubah') {

    $kode = esc_field($_POST['kode']);
    $nama = esc_field($_POST['nama']);
    $atribut = esc_field($_POST['atribut']);
    $old = esc_field(get('ID'));

    if ($kode == '' || $nama == '' || $atribut == '')
        print_msg("Field bertanda * tidak boleh kosong!");
    elseif ($db->get_row("SELECT 1 FROM skema_kriteria 
        WHERE kode_kriteria='$kode' AND id_periode='$PERIODE' AND kode_kriteria<>'$old'"))
        print_msg("Kode sudah digunakan!");
    else {

        // Update tabel kriteria (master)
        $db->query("UPDATE kriteria SET kode_kriteria='$kode', nama_kriteria='$nama' WHERE kode_kriteria='$old'");
        // Update tabel skema_kriteria (atribut)
        $db->query("UPDATE skema_kriteria SET kode_kriteria='$kode', atribute='$atribut' WHERE kode_kriteria='$old' AND id_periode='$PERIODE'");

        redirect_js("index.php?m=kriteria&periode=$PERIODE");
    }
}

/* ============================================================
 *  KRITERIA HAPUS
 * ============================================================ */
elseif ($act == 'kriteria_hapus') {

    $id = esc_field(get('ID'));

    // FK CASCADE akan menangani penilaian dan nilai_kriteria
    $db->query("DELETE FROM skema_kriteria WHERE kode_kriteria='$id' AND id_periode='$PERIODE'");

    redirect_js("index.php?m=kriteria&periode=$PERIODE");
}

/* ============================================================
 *  UPDATE RELASI ALTERNATIF (PENILAIAN)
 * ============================================================ */
elseif ($mod == 'rel_alternatif_ubah') {

    $periode = esc_field(get('periode'));

    foreach ($_POST as $key => $value) {

        if (strpos($key, 'ID-') === 0) {

            $ID = str_replace('ID-', '', $key);
            $nilai = esc_field($value);

            $db->query("
                UPDATE penilaian
                SET nilai='$nilai'
                WHERE id_penilaian='$ID'
            ");
        }
    }

    redirect_js("index.php?m=rel_alternatif&periode=$periode");
}

/* ============================================================
 *  RELASI KRITERIA AHP
 * ============================================================ */
elseif ($mod == 'rel_kriteria') {

    $ID1 = esc_field($_POST['ID1']);
    $ID2 = esc_field($_POST['ID2']);
    $nilai = abs($_POST['nilai']);

    if ($ID1 == $ID2 && $nilai != 1)
        print_msg("Jika kriteria sama, nilai harus = 1.");
    else {

        $db->query("UPDATE nilai_kriteria SET nilai='$nilai' WHERE kode_kriteria1='$ID1' AND kode_kriteria2='$ID2'");
        $db->query("UPDATE nilai_kriteria SET nilai=1/$nilai WHERE kode_kriteria1='$ID2' AND kode_kriteria2='$ID1'");

        print_msg("Nilai berhasil diubah.", "success");
    }
}

/* ============================================================
 *  PERIODE TAMBAH
 * ============================================================ */
elseif ($mod == 'periode_tambah') {

    $tahun = esc_field($_POST['tahun']);
    $nama = esc_field($_POST['nama']);
    $keterangan = esc_field($_POST['keterangan']);

    if ($tahun == '' || $nama == '')
        print_msg("Field bertanda * tidak boleh kosong!");
    else {

        $db->query("
            INSERT INTO periode (tahun, nama, keterangan)
            VALUES ('$tahun', '$nama', '$keterangan')
        ");

        redirect_js("index.php?m=periode");
    }
}

/* ============================================================
 *  PERIODE UBAH
 * ============================================================ */
elseif ($mod == 'periode_ubah') {

    $id = esc_field(get('id_periode'));
    $tahun = esc_field($_POST['tahun']);
    $nama = esc_field($_POST['nama']);
    $keterangan = esc_field($_POST['keterangan']);

    if ($tahun == '' || $nama == '')
        print_msg("Field bertanda * tidak boleh kosong!");
    else {

        $db->query("
            UPDATE periode
            SET tahun='$tahun', nama='$nama', keterangan='$keterangan'
            WHERE id_periode='$id'
        ");

        redirect_js("index.php?m=periode");
    }
}

/* ============================================================
 *  PERIODE HAPUS
 * ============================================================ */
elseif ($act == 'periode_hapus') {

    $id = esc_field(get('id_periode'));

    $db->query("DELETE FROM periode WHERE id_periode='$id'");

    redirect_js("index.php?m=periode");
}

/* ============================================================
 *  IMPORT NILAI ALTERNATIF (CSV)
 * ============================================================ */
elseif ($act == 'import_nilai_csv') {

    // pastikan file dikirim
    if (!isset($_FILES['file'])) {
        die('File tidak ditemukan');
    }

    $periode = get('periode');
    $file = $_FILES['file']['tmp_name'];

    if (($handle = fopen($file, "r")) !== FALSE) {

        // ambil semua alternatif berdasarkan periode
        $alternatifs = $db->get_results("
            SELECT kode_alternatif 
            FROM alternatif 
            WHERE id_periode = '$periode'
            ORDER BY kode_alternatif
        ");

        // ambil semua skema kriteria periode aktif
        $skemas = $db->get_results("
            SELECT id_skema, kode_kriteria 
            FROM skema_kriteria 
            WHERE id_periode = '$periode'
            ORDER BY kode_kriteria
        ");

        $baris = 0;
        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {

            // baris ke-0 = header (lewati)
            if ($baris == 0) {
                $baris++;
                continue;
            }

            $kode_alt = $alternatifs[$baris - 1]->kode_alternatif;

            foreach ($skemas as $i => $sk) {
                $nilai = isset($data[$i]) ? $data[$i] : 0;

                $db->query("
                    UPDATE penilaian 
                    SET nilai = '$nilai'
                    WHERE kode_alternatif = '$kode_alt'
                      AND id_skema = '{$sk->id_skema}'
                ");
            }

            $baris++;
        }

        fclose($handle);
    }

    header("location:index.php?m=rel_alternatif&periode=$periode");
}


?>
