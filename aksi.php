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

    $row = $db->get_row("SELECT * FROM tb_user WHERE user='$user' AND pass='$pass'");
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

    $row = $db->get_row("SELECT * FROM tb_user 
        WHERE user='{$_SESSION['login']}' AND pass='$pass1'");

    if ($pass1 == '' || $pass2 == '' || $pass3 == '')
        print_msg("Field bertanda * tidak boleh kosong!");
    elseif (!$row)
        print_msg('Password lama salah.');
    elseif ($pass2 != $pass3)
        print_msg('Password baru dan konfirmasi tidak sama.');
    else {
        $db->query("UPDATE tb_user SET pass='$pass2' WHERE user='{$_SESSION['login']}'");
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

    $periode = $db->get_row("SELECT tahun FROM tb_periode WHERE id_periode='$PERIODE'");
    $tahun = $periode->tahun;

    if ($kode == '' || $nama == '')
        print_msg("Field bertanda * tidak boleh kosong!");
    elseif ($db->get_row("SELECT 1 FROM tb_alternatif 
        WHERE kode_alternatif='$kode' AND id_periode='$PERIODE'"))
        print_msg("Kode alternatif sudah ada!");
    else {

        $db->query("
            INSERT INTO tb_alternatif (tahun, kode_alternatif, nama_alternatif, jabatan, id_periode)
            VALUES ('$tahun', '$kode', '$nama', '$jabatan', '$PERIODE')
        ");

        $db->query("
            INSERT INTO tb_rel_alternatif (tahun, kode_alternatif, kode_kriteria, nilai, id_periode)
            SELECT '$tahun', '$kode', k.kode_kriteria, 0, '$PERIODE'
            FROM tb_kriteria k
            WHERE k.id_periode='$PERIODE'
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

        $db->query("
            UPDATE tb_alternatif
            SET nama_alternatif='$nama', jabatan='$jabatan'
            WHERE kode_alternatif='" . esc_field(get('ID')) . "'
              AND id_periode='$PERIODE'
        ");

        redirect_js("index.php?m=alternatif&periode=$PERIODE");
    }
}

/* ============================================================
 *  ALTERNATIF HAPUS
 * ============================================================ */
elseif ($act == 'alternatif_hapus') {

    $id = esc_field(get('ID'));

    $db->query("DELETE FROM tb_alternatif 
                WHERE kode_alternatif='$id' AND id_periode='$PERIODE'");

    $db->query("DELETE FROM tb_rel_alternatif 
                WHERE kode_alternatif='$id' AND id_periode='$PERIODE'");

    redirect_js("index.php?m=alternatif&periode=$PERIODE");
}

/* ============================================================
 *  ALTERNATIF IMPORT CSV (diperbaiki)
 *  Format CSV yang diharapkan:
 *  kode,nama,jabatan,tahun,id_periode
 *  - id_periode boleh dikosongkan => fallback ke $PERIODE
 * ============================================================ */
// elseif ($act == '_alternatif') {

//     if (!isset($_FILES['file']['tmp_name']) || $_FILES['file']['tmp_name'] == '') {
//         echo "File tidak ditemukan!";
//         exit;
//     }

//     $file = $_FILES['file']['tmp_name'];

//     if (($handle = fopen($file, "r")) !== FALSE) {

//         // Baca header (jika ada). Jika CSV tidak memiliki header, header akan berisi baris pertama.
//         $header = fgetcsv($handle, 1000, ",");

//         $success = 0;
//         $failed = 0;
//         $line = 1;

//         while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
//             $line++;

//             // Pastikan index aman sebelum baca
//             $kode    = isset($data[0]) ? esc_field(trim($data[0])) : '';
//             $nama    = isset($data[1]) ? esc_field(trim($data[1])) : '';
//             $jabatan = isset($data[2]) ? esc_field(trim($data[2])) : '';
//             $tahun   = isset($data[3]) ? esc_field(trim($data[3])) : '';
//             $periodeX = (isset($data[4]) && trim($data[4]) !== '') ? esc_field(trim($data[4])) : $PERIODE;

//             // Hapus BOM jika ada di kolom pertama
//             $kode = preg_replace('/^\xEF\xBB\xBF/', '', $kode);

//             // Validasi minimal
//             if ($kode === '' || $nama === '') {
//                 $failed++;
//                 // optional: log error untuk debugging
//                 // error_log("Import baris $line gagal: kode atau nama kosong.");
//                 continue;
//             }

//             // Cek duplikasi (kode + periode)
//             $cek = $db->get_row("SELECT 1 FROM tb_alternatif
//                 WHERE kode_alternatif='$kode' AND id_periode='$periodeX'");

//             if ($cek) {
//                 $failed++;
//                 continue;
//             }

//             // Jika tahun kosong, ambil dari tb_periode (jika ada)
//             if ($tahun === '') {
//                 $p = $db->get_row("SELECT tahun FROM tb_periode WHERE id_periode='$periodeX'");
//                 $tahun = $p ? $p->tahun : '';
//             }

//             // Insert alternatif
//             $ins = $db->query("
//                 INSERT INTO tb_alternatif (tahun, kode_alternatif, nama_alternatif, jabatan, id_periode)
//                 VALUES ('$tahun', '$kode', '$nama', '$jabatan', '$periodeX')
//             ");

//             if ($ins) {
//                 // Insert relasi alternatif terhadap semua kriteria periode tersebut
//                 $db->query("
//                     INSERT INTO tb_rel_alternatif (tahun, kode_alternatif, kode_kriteria, nilai, id_periode)
//                     SELECT '$tahun', '$kode', k.kode_kriteria, 0, '$periodeX'
//                     FROM tb_kriteria k
//                     WHERE k.id_periode='$periodeX'
//                 ");
//                 $success++;
//             } else {
//                 $failed++;
//                 // optional: error_log("Insert gagal pada baris $line untuk kode $kode");
//             }
//         }

//         fclose($handle);

//         echo "
//             <script>
//                 alert('Import selesai! Berhasil: $success | Gagal: $failed');
//                 window.location='index.php?m=alternatif&periode=$PERIODE';
//             </script>
//         ";
//     } else {
//         echo "Tidak bisa membuka file CSV.";
//         exit;
//     }
// }
elseif ($act == 'import_alternatif') {

    if (!isset($_FILES['file']['tmp_name']) || $_FILES['file']['tmp_name'] == '') {
        echo "<script>alert('File tidak ditemukan!'); history.back();</script>";
        exit;
    }

    $file = $_FILES['file']['tmp_name'];

    if (($handle = fopen($file, "r")) !== FALSE) {

        // Deteksi otomatis apakah menggunakan titik koma (;) atau koma (,)
        $firstLine = fgets($handle);
        $delimiter = (strpos($firstLine, ';') !== false) ? ';' : ',';
        rewind($handle); // Kembali ke baris pertama

        $rows = [];
        $baris = 0;

        while (($data = fgetcsv($handle, 1000, $delimiter)) !== FALSE) {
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
            $kasus    = esc_field(trim($data[2])); // simpan ke kolom jabatan
            $tahun    = esc_field(trim($data[3]));
            $periodeX = esc_field(trim($data[4])) !== "" ? esc_field(trim($data[4])) : $PERIODE;

            // Hilangkan BOM di kolom pertama
            $kode = preg_replace('/^\xEF\xBB\xBF/', '', $kode);

            // Abaikan baris kosong
            if ($kode === "" || $nama === "") {
                $failed++;
                continue;
            }

            // Cek duplikasi
            $cek = $db->get_row("SELECT 1 FROM tb_alternatif
                WHERE kode_alternatif='$kode' AND id_periode='$periodeX'");

            if ($cek) {
                $failed++;
                continue;
            }

            // Jika tahun kosong → ambil dari tb_periode
            if ($tahun === "") {
                $p = $db->get_row("SELECT tahun FROM tb_periode WHERE id_periode='$periodeX'");
                $tahun = $p ? $p->tahun : "";
            }

            // INSERT DATA ALTERNATIF
            $ins = $db->query("
                INSERT INTO tb_alternatif (tahun, kode_alternatif, nama_alternatif, jabatan, id_periode)
                VALUES ('$tahun', '$kode', '$nama', '$kasus', '$periodeX')
            ");

            if ($ins) {

                // INSERT RELASI KE SEMUA KRITERIA
                $db->query("
                    INSERT INTO tb_rel_alternatif (tahun, kode_alternatif, kode_kriteria, nilai, id_periode)
                    SELECT '$tahun', '$kode', k.kode_kriteria, 0, '$periodeX'
                    FROM tb_kriteria k
                    WHERE k.id_periode='$periodeX'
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

    $periode = $db->get_row("SELECT tahun FROM tb_periode WHERE id_periode='$PERIODE'");
    $tahun = $periode->tahun;

    if ($kode == '' || $nama == '' || $atribut == '')
        print_msg("Field bertanda * tidak boleh kosong!");
    elseif ($db->get_row("SELECT 1 FROM tb_kriteria 
        WHERE kode_kriteria='$kode' AND id_periode='$PERIODE'"))
        print_msg("Kode kriteria sudah ada!");
    else {

        $db->query("
            INSERT INTO tb_kriteria (tahun, kode_kriteria, nama_kriteria, atribut, id_periode)
            VALUES ('$tahun', '$kode', '$nama', '$atribut', '$PERIODE')
        ");

        $db->query("
            INSERT INTO tb_rel_kriteria (tahun, ID1, ID2, nilai, id_periode)
            SELECT '$tahun', '$kode', k.kode_kriteria, 1, '$PERIODE'
            FROM tb_kriteria k
            WHERE k.id_periode='$PERIODE'
        ");

        $db->query("
            INSERT INTO tb_rel_kriteria (tahun, ID1, ID2, nilai, id_periode)
            SELECT '$tahun', k.kode_kriteria, '$kode', 1, '$PERIODE'
            FROM tb_kriteria k
            WHERE k.id_periode='$PERIODE'
        ");

        $db->query("
            INSERT INTO tb_rel_alternatif (tahun, kode_alternatif, kode_kriteria, nilai, id_periode)
            SELECT '$tahun', a.kode_alternatif, '$kode', 0, '$PERIODE'
            FROM tb_alternatif a
            WHERE a.id_periode='$PERIODE'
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
    elseif ($db->get_row("SELECT 1 FROM tb_kriteria 
        WHERE kode_kriteria='$kode' AND id_periode='$PERIODE' AND kode_kriteria<>'$old'"))
        print_msg("Kode sudah digunakan!");
    else {

        $db->query("
            UPDATE tb_kriteria
            SET kode_kriteria='$kode', nama_kriteria='$nama', atribut='$atribut'
            WHERE kode_kriteria='$old' AND id_periode='$PERIODE'
        ");

        redirect_js("index.php?m=kriteria&periode=$PERIODE");
    }
}

/* ============================================================
 *  KRITERIA HAPUS
 * ============================================================ */
elseif ($act == 'kriteria_hapus') {

    $id = esc_field(get('ID'));

    $db->query("DELETE FROM tb_kriteria 
                WHERE kode_kriteria='$id' AND id_periode='$PERIODE'");

    $db->query("DELETE FROM tb_rel_kriteria 
                WHERE id_periode='$PERIODE' 
                  AND (ID1='$id' OR ID2='$id')");

    $db->query("DELETE FROM tb_rel_alternatif 
                WHERE kode_kriteria='$id' AND id_periode='$PERIODE'");

    redirect_js("index.php?m=kriteria&periode=$PERIODE");
}

/* ============================================================
 *  UPDATE RELASI ALTERNATIF
 * ============================================================ */
elseif ($mod == 'rel_alternatif_ubah') {

    $periode = esc_field(get('periode'));

    foreach ($_POST as $key => $value) {

        if (strpos($key, 'ID-') === 0) {

            $ID = str_replace('ID-', '', $key);
            $nilai = esc_field($value);

            $db->query("
                UPDATE tb_rel_alternatif
                SET nilai='$nilai'
                WHERE ID='$ID' 
                  AND id_periode='$periode'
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

        $db->query("
            UPDATE tb_rel_kriteria
            SET nilai='$nilai'
            WHERE ID1='$ID1' AND ID2='$ID2' AND id_periode='$PERIODE'
        ");

        $db->query("
            UPDATE tb_rel_kriteria
            SET nilai=1/$nilai
            WHERE ID1='$ID2' AND ID2='$ID1' AND id_periode='$PERIODE'
        ");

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
            INSERT INTO tb_periode (tahun, nama, keterangan)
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
            UPDATE tb_periode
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

    $db->query("DELETE FROM tb_periode WHERE id_periode='$id'");

    redirect_js("index.php?m=periode");
}
/* ============================================================
 *  import nilai alternatif
 * ============================================================ */
elseif ($act == 'import_nilai_csv') {

    // pastikan file dikirim
    if (!isset($_FILES['file'])) {
        die('File tidak ditemukan');
    }

    $periode = get('periode');
    $file = $_FILES['file']['tmp_name'];

    if (($handle = fopen($file, "r")) !== FALSE) {

        // Deteksi otomatis apakah menggunakan titik koma (;) atau koma (,)
        $firstLine = fgets($handle);
        $delimiter = (strpos($firstLine, ';') !== false) ? ';' : ',';
        rewind($handle); // Kembali ke baris pertama

        // ambil semua alternatif berdasarkan periode
        $alternatifs = $db->get_results("
            SELECT kode_alternatif 
            FROM tb_alternatif 
            WHERE id_periode = '$periode'
            ORDER BY kode_alternatif
        ");

        // ambil semua kriteria periode aktif
        $kriterias = $db->get_results("
            SELECT kode_kriteria 
            FROM tb_kriteria 
            WHERE id_periode = '$periode'
            ORDER BY kode_kriteria
        ");

        $baris = 0;

        while (($data = fgetcsv($handle, 1000, $delimiter)) !== FALSE) {

            // Bersihkan BOM (Byte Order Mark) dari kolom pertama jika ada
            if (isset($data[0])) {
                $data[0] = preg_replace('/^\xEF\xBB\xBF/', '', $data[0]);
            }

            $kode_alt = $alternatifs[$baris]->kode_alternatif;

            foreach ($kriterias as $i => $k) {
                $nilai = isset($data[$i]) ? $data[$i] : 0;     

                $db->query("
                    UPDATE tb_rel_alternatif 
                    SET nilai = '$nilai'
                    WHERE kode_alternatif = '$kode_alt'
                      AND kode_kriteria = '{$k->kode_kriteria}'
                      AND id_periode = '$periode'
                ");
            }

            $baris++;
        }

        fclose($handle);
    }

    header("location:index.php?m=rel_alternatif&period=$periode");
}


?>
