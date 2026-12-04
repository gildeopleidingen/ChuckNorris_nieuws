<?php
require_once 'db.php';

try {
    $url = "https://api.chucknorris.io/jokes/random";
    global $pdo;

    $response = file_get_contents($url);
    $data = json_decode($response, true);

    $grap = $data["value"];

    $check = $pdo->prepare("SELECT COUNT(*) FROM jokes WHERE joke = :joke");
    $check->bindParam(':joke', $grap);
    $check->execute();

    if ($check->fetchColumn() == 0) {
        $ins = $pdo->prepare("INSERT INTO jokes (joke) VALUES (:joke)");
        $ins->bindParam(':joke', $grap);
        $ins->execute();
    }
} catch (\Throwable $th) {
    echo $th->getMessage();
}
