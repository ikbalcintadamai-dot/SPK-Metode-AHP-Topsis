<?php
$PERIODE = esc_field(get('periode'));
$ID = esc_field(get('ID'));

$row = $db->get_row("
    SELECT * FROM tb_alternatif 
    WHERE kode_alternatif='$ID'
      AND id_periode='$PERIODE'
");
$periode = $db->get_row("SELECT * FROM tb_periode WHERE id_periode = '$PERIODE'");
?>

<div class="page-header">
    <h1>Ubah Nilai Bobot &raquo; 
        <small><?= $row ? $row->nama_alternatif : 'Tidak ditemukan' ?></small>
    </h1>
    <small>Periode <?= $periode->nama ?> - Tahun  <?= $periode->tahun ?> </small>
</div>

<div class="row">
    <div class="col-sm-4">
        <?php if ($_POST) include 'aksi.php'; ?>

        <form method="post">

            <?php
            $rows = $db->get_results("
                SELECT 
                    ra.ID,
                    k.kode_kriteria,
                    k.nama_kriteria,
                    ra.nilai
                FROM tb_rel_alternatif ra
                INNER JOIN tb_kriteria k 
                    ON k.kode_kriteria = ra.kode_kriteria
                WHERE ra.id_periode = '$PERIODE'
                  AND k.id_periode  = '$PERIODE'
                  AND ra.kode_alternatif = '$ID'
                ORDER BY k.kode_kriteria ASC
            ");

            if (!$rows) {
                echo "<div class='alert alert-warning'>
                        Tidak ada data kriteria untuk periode ini.
                      </div>";
            } else {
                foreach ($rows as $r) : ?>
                    <div class="form-group">
                        <label><?= $r->nama_kriteria ?> (<?= $r->kode_kriteria ?>)</label>
                        <input class="form-control" 
                               type="number" 
                               min="1" 
                               max="10" 
                               name="ID-<?= $r->ID ?>" 
                               value="<?= $r->nilai ?>" 
                               required />
                    </div>
                <?php endforeach; ?>

                <button class="btn btn-primary">
                    <span class="glyphicon glyphicon-save"></span> Simpan
                </button>

                <a class="btn btn-danger" href="?m=rel_alternatif&periode=<?= $PERIODE ?>">
                    <span class="glyphicon glyphicon-arrow-left"></span> Kembali
                </a>
            <?php } ?>
        </form>
    </div>
</div>
