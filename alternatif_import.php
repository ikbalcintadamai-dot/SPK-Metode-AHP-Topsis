<?php
// Pastikan sudah ada $PERIODE dari index.php
$PERIODE = get('periode');
?>

<div class="page-header">
    <h1>Import Data Alternatif</h1>
</div>

<div class="panel panel-primary">
    <div class="panel-heading">
        <strong>Upload File CSV</strong>
    </div>

    <div class="panel-body">
        <p><b>Format CSV yang benar:</b></p>
        <pre>
<!-- nama_alternatif
Joko Widodo
Andi Samsuri
Budi Santoso -->
        </pre>

        <form method="post" enctype="multipart/form-data"
              action="index.php?m=aksi_import_alternatif&periode=<?= $PERIODE ?>"
            <div class="form-group">
                <label>Pilih File CSV</label>
                <input type="file" name="csv_file" class="form-control" required>
            </div>

            <button class="btn btn-success">
                <span class="glyphicon glyphicon-upload"></span> Import
            </button>

            <a href="?m=alternatif&periode=<?= $PERIODE ?>" class="btn btn-default">
                Kembali
            </a>
        </form>
    </div>
</div>
