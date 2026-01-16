<?php
$PERIODE = esc_field(get('periode'));
$ID = esc_field(get('ID'));

// Ambil alternatif dengan JOIN ke tahanan
$row = $db->get_row("
    SELECT a.kode_alternatif, t.nama AS nama_alternatif 
    FROM alternatif a
    INNER JOIN tahanan t ON t.kode_tahanan = a.kode_tahanan
    WHERE a.kode_alternatif='$ID'
      AND a.id_periode='$PERIODE'
");
$periode = $db->get_row("SELECT * FROM periode WHERE id_periode = '$PERIODE'");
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
            // Ambil penilaian dengan JOIN ke skema_kriteria dan kriteria
            $rows = $db->get_results("
                SELECT 
                    p.id_penilaian AS ID,
                    k.kode_kriteria,
                    k.nama_kriteria,
                    p.nilai
                FROM penilaian p
                INNER JOIN skema_kriteria sk ON sk.id_skema = p.id_skema
                INNER JOIN kriteria k ON k.kode_kriteria = sk.kode_kriteria
                WHERE sk.id_periode = '$PERIODE'
                  AND p.kode_alternatif = '$ID'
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
