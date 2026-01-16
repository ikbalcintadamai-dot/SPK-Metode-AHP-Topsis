<h1>Kriteria</h1>
<?php $periode = $db->get_row("SELECT * FROM periode WHERE id_periode = '$PERIODE'"); ?>
<small>Periode <?= $periode->nama ?> - Tahun  <?= $periode->tahun ?> </small>
<table>
    <thead>
        <tr>
            <th>Kode</th>
            <th>Nama Kriteria</th>
            <th>Atribut</th>
        </tr>
    </thead>
    <?php
    $q = esc_field(get('q'));
    $rows = $db->get_results("
        SELECT k.kode_kriteria, k.nama_kriteria, sk.atribute AS atribut
        FROM skema_kriteria sk
        INNER JOIN kriteria k ON k.kode_kriteria = sk.kode_kriteria
        WHERE k.nama_kriteria LIKE '%$q%' AND sk.id_periode = '$PERIODE'
        ORDER BY k.kode_kriteria
    ");
    $no = 0;
    foreach ($rows as $row) : ?>
        <tr>
            <td><?= $row->kode_kriteria ?></td>
            <td><?= $row->nama_kriteria ?></td>
            <td><?= $row->atribut ?></td>
        </tr>
    <?php endforeach; ?>
</table>