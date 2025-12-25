<?php
// Ambil periode aktif
$PERIODE = get('periode');
if (!$PERIODE) {
    $PERIODE = $db->get_var("SELECT id_periode FROM tb_periode ORDER BY id_periode DESC LIMIT 1");
}
?>

<div class="page-header">
    <h1>Nilai Bobot Kriteria</h1>
    <form class="form-inline" action="" method="get">
        <?php
        $periodes = $db->get_results("SELECT * FROM tb_periode ORDER BY id_periode");
        ?>
        <input type="hidden" name="m" value="<?= get('m') ?>">
        <div class="form-group">
            <select class="form-control" name="periode">
                <?php foreach ($periodes as $periode): ?>
                    <option value="<?= $periode->id_periode ?>"
                        <?= $periode->id_periode == $PERIODE ? 'selected' : '' ?>>
                        <?= $periode->nama ?>
                    </option>
                <?php endforeach ?>
            </select>
        </div>

        <div class="form-group">
            <button class="btn btn-primary" type="submit">
                <span class="glyphicon glyphicon-list-alt"></span> Set Periode
            </button>
        </div>
    </form>
</div>

<?php
// Jika melakukan update nilai
if ($_POST) include 'aksi.php';

// AMBIL RELASI KRITERIA BERDASARKAN PERIODE
$rows = $db->get_results("
    SELECT k.nama_kriteria, rk.ID1, rk.ID2, rk.nilai
    FROM tb_rel_kriteria rk 
        INNER JOIN tb_kriteria k ON k.kode_kriteria = rk.ID1
    WHERE rk.id_periode = '$PERIODE'
    ORDER BY rk.ID1, rk.ID2
");

// FORMAT DATA MENJADI MATRIX
$criterias = [];
$data = [];

foreach ($rows as $row) {
    $criterias[$row->ID1] = $row->nama_kriteria;
    $data[$row->ID1][$row->ID2] = $row->nilai;
}
?>

<div class="panel panel-default">
    <div class="panel-heading">

        <form class="form-inline" action="?m=rel_kriteria&periode=<?= $PERIODE ?>" method="post">

            <!-- Dropdown Kriteria 1 -->
            <div class="form-group">
                <select class="form-control" name="ID1">
                    <?= get_kriteria_option(post('ID1'), $PERIODE) ?>
                </select>
            </div>

            <!-- Dropdown Nilai AHP -->
            <div class="form-group">
                <select class="form-control" name="nilai">
                    <?= AHP_get_nilai_option(post('nilai')) ?>
                </select>
            </div>

            <!-- Dropdown Kriteria 2 -->
            <div class="form-group">
                <select class="form-control" name="ID2">
                    <?= get_kriteria_option(post('ID2'), $PERIODE) ?>
                </select>
            </div>

            <div class="form-group">
                <button class="btn btn-primary">
                    <span class="glyphicon glyphicon-edit"></span> Ubah
                </button>
            </div>
        </form>

    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover table-striped">

            <thead>
                <tr>
                    <th>Kode</th>
                    <?php foreach ($data as $key => $value): ?>
                        <th><?= $key ?></th>
                    <?php endforeach ?>
                </tr>
            </thead>

            <tbody>
                <?php
                $a = 1;
                foreach ($data as $key => $value):
                ?>
                <tr>
                    <th class="nw"><?= $key ?></th>

                    <?php
                    $b = 1;
                    foreach ($value as $k => $dt):

                        if ($key == $k)
                            $class = 'success';   // diagonal hijau
                        elseif ($b > $a)
                            $class = 'danger';    // segitiga merah
                        else
                            $class = '';

                        echo "<td class='$class'>" . round($dt, 3) . "</td>";
                        $b++;

                    endforeach;
                    ?>
                </tr>

                <?php
                $a++;
                endforeach;
                ?>
            </tbody>
        </table>
    </div>
</div>

<div class="panel panel-default" style="width: 30%;">
    <div class="panel-heading">
        <h3 class="panel-title">Keterangan</h3>
    </div>
    <div class="panel-body">
        <?php foreach ($criterias as $key => $value): ?>
            <p><?= $key ?>: <?= $value ?></p>
        <?php endforeach ?>
    </div>
</div>
