<?php

$stmt = $pdo->query("SELECT * FROM tahun_ajaran ORDER BY id DESC");
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Data Tahun Ajaran</h2>

<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Nama Tahun</th>
        <th>Status</th>
    </tr>

    <?php foreach($data as $row): ?>
    <tr>
        <td><?= htmlspecialchars($row['id']) ?></td>
        <td><?= htmlspecialchars($row['nama_tahun']) ?></td>
        <td>
            <?= $row['is_active'] ? 'Aktif' : 'Tidak Aktif' ?>
        </td>
    </tr>
    <?php endforeach; ?>

</table>