<h1>Hasil Perhitungan</h1>
<?php $periode = $db->get_row("SELECT * FROM periode WHERE id_periode = '$PERIODE'"); ?>
<small>Periode <?= $periode->nama ?> - Tahun <?= $periode->tahun ?></small>
<table class="table table-bordered table-hover table-striped">
    <thead>
        <tr>
            <th>Rank</th>
            <th>Kode</th>
            <th>Nama Alternatif</th>
            <th>Kasus</th>
            <th>Total</th>
        </tr>
    </thead>
    <?php
    $q = esc_field(get('q'));
    $rows = $db->get_results("
        SELECT a.kode_alternatif, t.nama AS nama_alternatif, t.kasus AS jabatan, h.total, h.peringkat
        FROM alternatif a
        INNER JOIN tahanan t ON t.kode_tahanan = a.kode_tahanan
        INNER JOIN penilaian p ON p.kode_alternatif = a.kode_alternatif
        INNER JOIN skema_kriteria sk ON sk.id_skema = p.id_skema AND sk.id_periode = a.id_periode
        INNER JOIN hasil h ON h.id_penilaian = p.id_penilaian
        WHERE a.id_periode = $PERIODE AND t.nama LIKE '%$q%'
        GROUP BY a.kode_alternatif
        ORDER BY h.peringkat ASC
    ");
    $no = 0;

    foreach ($rows as $row) : ?>
        <tr>
            <td><?= $row->peringkat ?></td>
            <td><?= $row->kode_alternatif ?></td>
            <td><?= $row->nama_alternatif ?></td>
            <td><?= $row->jabatan ?></td>
            <td><?= $row->total ?></td>
        </tr>
    <?php endforeach; ?>
</table>