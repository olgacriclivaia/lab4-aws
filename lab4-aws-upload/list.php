<?php

$pdo = new PDO('sqlite:database.sqlite');

$stmt = $pdo->query("SELECT * FROM uploads ORDER BY id DESC");
$files = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<h2>Uploaded files</h2>

<table border="1">
<tr>
  <th>ID</th>
  <th>Original</th>
  <th>New</th>
  <th>File</th>
  <th>Date</th>
</tr>

<?php foreach ($files as $f): ?>
<tr>
  <td><?= $f['id'] ?></td>
  <td><?= $f['original_name'] ?></td>
  <td><?= $f['new_name'] ?></td>
  <td><a href="<?= $f['url'] ?>" target="_blank">open</a></td>
  <td><?= $f['created_at'] ?></td>
</tr>
<?php endforeach; ?>
</table>