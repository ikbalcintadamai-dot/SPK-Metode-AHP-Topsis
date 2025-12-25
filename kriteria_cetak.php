<h1>Kriteria</h1>
<?php $periode = $db->get_row("SELECT * FROM tb_periode WHERE id_periode = '$PERIODE'"); ?>
<small>Periode <?= $periode->nama ?> - Tahun  <?= $periode->tahun ?> </small>
<table>
    <thead>
        <tr>
            <th>Kode</th>
            <th>Nama Kriteria</th>
            <th>Tahun</th>
            <th>Atribut</th>
        </tr>
    </thead>
    <?php
    $q = esc_field(get('q'));
    $rows = $db->get_results("SELECT * FROM tb_kriteria WHERE nama_kriteria LIKE '%$q%' and id_periode = '$PERIODE' ORDER BY kode_kriteria");
    $no = 0;
    foreach ($rows as $row) : ?>
        <tr>
            <td><?= $row->kode_kriteria ?></td>
            <td><?= $row->nama_kriteria ?></td>
            <td><?= $row->tahun ?></td>
            <td><?= $row->atribut ?></td>
        </tr>
    <?php endforeach; ?>
</table>