<?php
// Mengambil data kriteria dengan JOIN ke skema_kriteria
$row = $db->get_row("
    SELECT k.kode_kriteria, k.nama_kriteria, sk.atribute AS atribut
    FROM skema_kriteria sk
    INNER JOIN kriteria k ON k.kode_kriteria = sk.kode_kriteria
    WHERE sk.kode_kriteria='" . get('ID') . "' AND sk.id_periode = '$PERIODE'
");
$periode = $db->get_row("SELECT * FROM periode WHERE id_periode = '$PERIODE'");
?>
<div class="page-header">
    <h1>Ubah kriteria</h1>
    <small>Periode <?= $periode->nama ?> - Tahun  <?= $periode->tahun ?> </small>
</div>
<div class="row">
    <div class="col-sm-6">
        <?php if ($_POST) include 'aksi.php' ?>
        <form method="post">
            <div class="form-group">
                <label>Kode <span class="text-danger">*</span></label>
                <input class="form-control" type="text" name="kode" readonly="readonly" value="<?= $row->kode_kriteria ?>" />
            </div>
            <div class="form-group">
                <label>Nama kriteria <span class="text-danger">*</span></label>
                <input class="form-control" type="text" name="nama" value="<?= $row->nama_kriteria ?>" />
            </div>
            <div class="form-group">
                <label>Atribut <span class="text-danger">*</span></label>
                <select class="form-control" name="atribut">
                    <option></option>
                    <?= get_atribut_option($row->atribut) ?>
                </select>
            </div>
            <div class="form-group">
                <button class="btn btn-primary"><span class="glyphicon glyphicon-save"></span> Simpan</button>
                <a class="btn btn-danger" href="?m=kriteria&periode=<?= get('periode') ?>"><span class="glyphicon glyphicon-arrow-left"></span> Kembali</a>
            </div>
        </form>
    </div>
</div>