<?php
require_once 'db.php';


try {
    global $pdo;

    $url = "https://gnews.io/api/v4/top-headlines?category=general&lang=nl&country=nl&max=10&apikey=f2175a72e04d730e5b48f3e13b74ea31";

    $response = file_get_contents($url);
    $data = json_decode($response, true);

    for ($i = 0; $i < 10; $i++) { 
        $apiImg = $data["articles"][$i]["image"];
        $title = $data["articles"][$i]["title"];
        $description = $data["articles"][$i]["description"];


        $newsImg = file_get_contents($apiImg);


        $check = $pdo->prepare("SELECT COUNT(*) FROM news WHERE headline = :headline");
        $check->bindParam(':headline', $title);
        $check->execute();

        if ($check->fetchColumn() == 0) {
            $ins = $pdo->prepare("INSERT INTO news (headline, picture, description) VALUES (:headline, :picture, :description)");
            $ins->bindParam(':headline', $title);
            $ins->bindParam(':picture', $newsImg);
            $ins->bindParam(':description', $description);
            $ins->execute();
        }
    }

    dbMax20();
} catch (\Throwable $th) {
    echo $th->getMessage();
}
