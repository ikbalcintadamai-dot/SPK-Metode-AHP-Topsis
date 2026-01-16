<div class="page-header">
    <h1>Tahanan</h1>
    <form class="form-inline" action="" method="get">
        <?php
        $periodes = $db->get_results("SELECT * FROM periode ORDER BY tahun");
        ?>
        <input type="hidden" name="m" value="<?= get('m') ?>">
        <div class="form-group">
            <select class="form-control" name="periode">
                <?php foreach ($periodes as $periode) { ?>
                    <option value="<?= $periode->id_periode ?>" <?= $periode->id_periode == get('periode') ? 'selected' : '' ?>><?= $periode->nama ?></option>
                <?php } ?>
            </select>
        </div>
        <div class="form-group">
            <button class="btn btn-primary" type="submit"><span class="glyphicon glyphicon-list-alt"></span> Set Periode</button>
        </div>
    </form>
</div>
<div class="panel panel-default">
    <div class="panel-heading">
        <form class="form-inline">
            <input type="hidden" name="m" value="alternatif" />
            <input type="hidden" name="periode" value="<?= get('periode') ?>" />
            <div class="form-group">
                <input class="form-control" type="search" placeholder="Pencarian. . ." name="q" value="<?= get('q') ?>" />
            </div>
            <div class="form-group">
                <button class="btn btn-success"><span class="glyphicon glyphicon-refresh"></span> Refresh</button>
            </div>
            <div class="form-group">
                <a class="btn btn-primary" href="?m=alternatif_tambah&periode=<?= get('periode') ?>"><span class="glyphicon glyphicon-plus"></span> Tambah</a>
            </div>
            <div class="form-group">
                <a class="btn btn-default" target="_blank" href="cetak.php?m=alternatif&periode=<?= get('periode') ?>"><span class="glyphicon glyphicon-print"></span> Cetak</a>
            </div>
            <div><a href="#" class="btn btn-primary" data-toggle="modal" data-target="#modalImport">
    Import CSV
</a>

            </div>

        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-hover table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Tahanan</th>
                    <th>Nama Kandidat</th>
                    <th>Kasus</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <?php
            $q = esc_field(get('q'));
            $rows = $db->get_results("
                SELECT a.kode_alternatif, t.nama AS nama_alternatif, t.kasus AS jabatan
                FROM alternatif a
                INNER JOIN tahanan t ON t.kode_tahanan = a.kode_tahanan
                WHERE t.nama LIKE '%$q%' AND a.id_periode = $PERIODE
                ORDER BY a.kode_alternatif
            ");
            $no = 0;

            foreach ($rows as $row) : ?>
                <tr>
                    <td><?= ++$no ?></td>
                    <td><?= $row->kode_alternatif ?></td>
                    <td><?= $row->nama_alternatif ?></td>
                    <td><?= $row->jabatan ?></td>
                    <td>
                        <a class="btn btn-xs btn-warning" href="?m=alternatif_ubah&ID=<?= $row->kode_alternatif ?>&periode=<?= get('periode') ?>"><span class="glyphicon glyphicon-edit"></span></a>
                        <a class="btn btn-xs btn-danger" href="aksi.php?act=alternatif_hapus&ID=<?= $row->kode_alternatif ?>&periode=<?= get('periode') ?>" onclick="return confirm('Hapus data?')"><span class="glyphicon glyphicon-trash"></span></a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>
<div class="modal fade" id="modalImport">
    <div class="modal-dialog">
        <div class="modal-content">

            <form method="post" enctype="multipart/form-data" 
                  action="aksi.php?act=import_alternatif&periode=<?= $PERIODE ?>">

                <div class="modal-header">
                    <h4 class="modal-title">Import Alternatif (CSV)</h4>
                </div>

                <div class="modal-body">
                    <p>Format CSV:</p>
                    <pre>kode;nama;kasus;;id_periode</pre>

                    <input type="file" name="file" class="form-control" required>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-success">Upload</button>
                    <button class="btn btn-default" data-dismiss="modal">Batal</button>
                </div>

            </form>

        </div>
    </div>
</div>
