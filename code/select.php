<?php
require_once 'db.php';

$slctj = $pdo->prepare("SELECT joke FROM jokes ORDER BY id DESC LIMIT 20;");
    $slctj->execute();
    $rowj = $slctj->fetchAll(PDO::FETCH_ASSOC);

    $jokes = [];

    foreach ($rowj as $row) {
        $jokes[] = $row['joke'];
    }


    $slctn = $pdo->prepare("SELECT headline, picture, description FROM news ORDER BY id DESC LIMIT 20;");
    $slctn->execute();
    $rown = $slctn->fetchAll(PDO::FETCH_ASSOC);

    $headlines = [];
    $pictures = [];
    $descriptions = [];

    $fallback = 'https://cdn-icons-png.freepik.com/512/4588/4588164.png';


    $mimeType = '';
    foreach ($rown as $row) {
        $headlines[] = $row['headline'];
        $blob = $row['picture'];
        $descriptions[] = $row['description'];

        $fallback = "https://cdn-icons-png.freepik.com/512/4588/4588164.png";

        if (!empty($blob)) {
            $pic = $blob;

            if (str_ends_with($pic, '.png')) {
                $mimeType = 'image/png';
            } else if (str_ends_with($pic, '.jpg')) {
                $mimeType = 'image/jpg';
            } else if (str_ends_with($pic, '.jpeg')) {
                $mimeType = 'image/jpeg';
            }

            $base64 = base64_encode($blob);

            $dataUrl = "data:$mimeType;base64,$base64";

            $pic = $dataUrl;
        } else {
            $pic = $fallback;
        }
        $pictures[] = $pic;
    }

header('Content-type: application/json');

echo json_encode([
    'jokes' => $jokes,
    'headlines' => $headlines,
    'pictures' => $pictures,
    'descriptions' => $descriptions
])

?>