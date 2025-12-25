<?php
// Ambil periode dari parameter GET, jika tidak ada ambil periode terbaru
$PERIODE = get('periode');
if (!$PERIODE) {
    $PERIODE = $db->get_var("SELECT id_periode FROM tb_periode ORDER BY id_periode DESC LIMIT 1");
}



// Ambil kata kunci pencarian jika ada
$q = is_null(get('q')) ? '' : get('q');

// Ambil daftar alternatif berdasarkan PERIODE
$rows = $db->get_results("
    SELECT * FROM tb_alternatif 
    WHERE nama_alternatif LIKE '%$q%' 
      AND id_periode = '$PERIODE'
    ORDER BY kode_alternatif
");

// ============================================
// 🔧 INISIALISASI RELASI OTOMATIS
// ============================================
foreach ($rows as $alt) {
    $cek = $db->get_var("
        SELECT COUNT(*) 
        FROM tb_rel_alternatif 
        WHERE kode_alternatif='$alt->kode_alternatif' 
          AND id_periode='$PERIODE'
    ");

    if (!$cek) {
        // Ambil semua kriteria untuk periode aktif
        $kriterias = $db->get_results("
            SELECT kode_kriteria 
            FROM tb_kriteria 
            WHERE id_periode ='$PERIODE'
        ");

        foreach ($kriterias as $k) {
            $db->query("
                INSERT INTO tb_rel_alternatif 
                    (kode_alternatif, kode_kriteria, nilai, id_periode)
                VALUES 
                    ('$alt->kode_alternatif', '$k->kode_kriteria', 0, '$PERIODE')
            ");
        }
    }
}

// Ambil hasil analisa TOPSIS untuk menampilkan nilai C1, C2, dst.
$data = TOPSIS_get_hasil_analisa();

?>

<div class="page-header">
    <h1>Nilai Bobot Alternatif</h1>
    <form class="form-inline" action="" method="get">
        <?php
        $periodes = $db->get_results("SELECT * FROM tb_periode ORDER BY id_periode");
        ?>
        <input type="hidden" name="m" value="<?= get('m') ?>">
        <div class="form-group">
            <select class="form-control" name="periode">
                <?php foreach ($periodes as $periode) { ?>
                    <option value="<?= $periode->id_periode ?>" <?= $periode->id_periode == $PERIODE ? 'selected' : '' ?>>
                        <?= $periode->nama ?>
                    </option>
                <?php } ?>
            </select>
        </div>
        <div class="form-group">
            <button class="btn btn-primary" type="submit">
                <span class="glyphicon glyphicon-list-alt"></span> Set Periode
            </button>
        </div>
    </form>
</div>

<div class="panel panel-default">
    <div class="panel-heading">
        <form class="form-inline">
            <input type="hidden" name="m" value="rel_alternatif" />
            <input type="hidden" name="periode" value="<?= $PERIODE ?>" />
            <div class="form-group">
                <input class="form-control" type="text" name="q" value="<?= get('q') ?>" placeholder="Pencarian" />
            </div>
            <div class="form-group">
                <button class="btn btn-success"><span class="glyphicon glyphicon-refresh"></span> Refresh</button>
            </div>
            <div class="form-group">
    <a href="#" class="btn btn-primary" data-toggle="modal" data-target="#modalImportNilai">
        <span class="glyphicon glyphicon-upload"></span> Import CSV Nilai
    </a>
</div>

        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover table-striped">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Kandidat</th>
                    <?php
                        $heads = $db->get_results("SELECT nama_kriteria, kode_kriteria FROM tb_kriteria WHERE id_periode = '$PERIODE'");
                        if ($heads > 0) :
                            foreach ($heads as $head) {
                            echo "<th>$head->nama_kriteria ($head->kode_kriteria)</th>";
                        }
                        endif;


                    ?>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php
                $alternaif = $db->query("SELECT * FROM tb_rel_alternatif");
                if (!$rows) {
                    echo "<tr><td colspan='10' class='text-center'>Tidak ada data alternatif untuk periode ini.</td></tr>";
                } else {
                    foreach ($rows as $row) :
                ?>
                        <tr>
                            <td><?= $row->kode_alternatif ?></td>
                            <td><?= $row->nama_alternatif ?></td>
                            <?php
                            if (isset($data[$row->kode_alternatif])) {
                                
                                foreach ($data[$row->kode_alternatif] as $key => $val) {
                                    echo "<td>$val</td>";
                                }
                            } else {
                                for ($a = 1; $a <= $heads; $a++) echo "<td>-</td>";
                            }
                            ?>
                            <td>
                                <a class="btn btn-xs btn-warning" 
                                   href="?m=rel_alternatif_ubah&ID=<?= $row->kode_alternatif ?>&periode=<?= $PERIODE ?>">
                                    <span class="glyphicon glyphicon-edit"></span> Ubah
                                </a>
                            </td>
                        </tr>
                <?php
                    endforeach;
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
<div class="modal fade" id="modalImportNilai" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <form method="post" enctype="multipart/form-data"
                  action="aksi.php?act=import_nilai_csv&periode=<?= $PERIODE ?>">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Import Nilai Alternatif (CSV)</h4>
                </div>

                <div class="modal-body">
                    <p><strong>Format CSV (tanpa kode/nama alternatif):</strong></p>
                    <pre>C1,C2,C3,C4
8,10,8,9
9,10,10,9</pre>

                    <input type="file"
                           name="file"
                           class="form-control"
                           accept=".csv"
                           required>

                    <small class="text-muted">
                        Jumlah baris harus sama dengan jumlah alternatif pada periode aktif.
                    </small>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">
                        <span class="glyphicon glyphicon-ok"></span> Import
                    </button>
                    <button type="button" class="btn btn-default" data-dismiss="modal">
                        Batal
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

