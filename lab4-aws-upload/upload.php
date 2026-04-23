<?php

require 'vendor/autoload.php';

use Aws\S3\S3Client;

// 🔑 НАСТРОЙКИ
define('BUCKET', 'cc-lab4-web-09'); // твой бакет!

$s3 = new S3Client([
    'region' => 'eu-central-1',
    'version' => 'latest'
]);

// 📁 файл
$fileTmp = $_FILES['fileToUpload']['tmp_name'];
$originalName = $_FILES['fileToUpload']['name'];

// 🔥 уникальное имя
$newName = time() . '_' . $originalName;

// 📌 путь в S3
$key = 'avatars/' . $newName;

// 🚀 загрузка в S3
$result = $s3->putObject([
    'Bucket' => BUCKET,
    'Key' => $key,
    'SourceFile' => $fileTmp,
    'ACL' => 'public-read'
]);

$url = $result['ObjectURL'];

// 💾 SQLite
$pdo = new PDO('sqlite:database.sqlite');

$pdo->exec("
CREATE TABLE IF NOT EXISTS uploads (
id INTEGER PRIMARY KEY,
original_name TEXT,
new_name TEXT,
url TEXT,
created_at TEXT
)");

$stmt = $pdo->prepare("
INSERT INTO uploads (original_name, new_name, url, created_at)
VALUES (?, ?, ?, ?)
");

$stmt->execute([
    $originalName,
    $newName,
    $url,
    date('Y-m-d H:i:s')
]);

echo "Uploaded successfully: <a href='$url'>open file</a>";