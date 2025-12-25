<div class="page-header">
    <h1>Tambah Periode</h1>
</div>

<div class="row">
    <div class="col-sm-6">
        <?php if ($_POST) include 'aksi.php'; ?>

        <form method="post">
            <input type="hidden" name="act" value="periode_tambah">

            <div class="form-group">
                <label for="tahun">Tahun <span class="text-danger">*</span></label>
                <input class="form-control" type="number" name="tahun" id="tahun"
                       value="<?= set_value('tahun') ?>" required />
            </div>

            <div class="form-group">
                <label for="nama">Nama Periode <span class="text-danger">*</span></label>
                <input class="form-control" type="text" name="nama" id="nama"
                       value="<?= set_value('nama') ?>" required />
            </div>

            <div class="form-group">
                <label for="keterangan">Keterangan</label>
                <textarea name="keterangan" id="keterangan" cols="3"
                          class="form-control"><?= set_value('keterangan') ?></textarea>
            </div>

            <div class="form-group">
                <button class="btn btn-primary">
                    <span class="glyphicon glyphicon-save"></span> Simpan
                </button>

                <a class="btn btn-danger" href="?m=periode">
                    <span class="glyphicon glyphicon-arrow-left"></span> Kembali
                </a>
            </div>
        </form>
    </div>
</div>
