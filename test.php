<?php

require_once "confing/database.php";


$sql = "SELECT * FROM formation";

$stmt = $pdo->query($sql);

$formations = $stmt->fetchAll();

echo "<pre>";
print_r($formations);
echo "</pre>";

require_once "confing/database.php";


$sql = "SELECT * FROM members";

$stmt = $pdo->query($sql);

$formations = $stmt->fetchAll();

echo "<pre>";
print_r($formations);
echo "</pre>";