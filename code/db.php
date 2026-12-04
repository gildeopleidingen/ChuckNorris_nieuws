<?php
$host = 'localhost';
$db = 'api_news';
$user = 'root';
$pass = '';
$pdo = new PDO("mysql:host=$host;dbname=$db", "$user", "$pass");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

function dbMax20() {
    global $pdo;

    $del = $pdo->prepare("DELETE FROM news WHERE id NOT IN ( SELECT id FROM (SELECT id FROM news ORDER BY id DESC LIMIT 20) AS temp);");
    $del->execute();
}
?>