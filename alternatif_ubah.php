<?php
// Ambil alternatif dengan JOIN ke tahanan
$row = $db->get_row("
    SELECT a.kode_alternatif, t.nama AS nama_alternatif, t.kasus AS jabatan
    FROM alternatif a 
    INNER JOIN tahanan t ON t.kode_tahanan = a.kode_tahanan
    WHERE a.kode_alternatif='" . get('ID') . "' 
    AND a.id_periode='$PERIODE'
");
?>
<div class="page-header">
    <h1>Ubah Alternatif</h1>
</div>
<div class="row">
    <div class="col-sm-6">
        <?php if ($_POST) include 'aksi.php' ?>
        <form method="post">
            <div class="form-group">
                <label>Kode <span class="text-danger">*</span></label>
                <input class="form-control" type="text" name="kode" readonly value="<?= $row->kode_alternatif ?>" />
            </div>

            <div class="form-group">
                <label>Nama Alternatif <span class="text-danger">*</span></label>
                <input class="form-control" type="text" name="nama" value="<?= $row->nama_alternatif ?>" required />
            </div>

            <div class="form-group">
                <label>Kasus</label>
                <textarea class="form-control" name="jabatan"><?= $row->jabatan ?></textarea>
            </div>

            <div class="form-group">
                <button class="btn btn-primary">
                    <span class="glyphicon glyphicon-save"></span> Simpan
                </button>

                <!-- kembali tetap membawa periode aktif -->
                <a class="btn btn-danger" href="?m=alternatif&periode=<?= $PERIODE ?>">
                    <span class="glyphicon glyphicon-arrow-left"></span> Kembali
                </a>
            </div>
        </form>
    </div>
</div>
