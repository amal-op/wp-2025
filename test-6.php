<?php

// List of image filenames
$images = [
    "Kategorie-Schmuck.jpg",
    "Kategorie-Pakete58a36817ea83f.jpg",
    "Kategorie-Wein258a315830439f.jpg",
    "Kategorie-Wurst58a31674789cc.jpg",
    "Kategorie-PastaOnline58a358f370299.jpg",
    "Kategorie-LeckereienOnline.jpg",
    "Kategorie-Essig-OelOnline58a337230ea9e.jpg",
    "Kategorie-SaftOnline.jpg",
    "Kategorie-GeschenkideenOnline5da8b82a72303.jpg",
    "Kategorie-PostkartenOnline58a33a602bbce.jpg",
    "SmileysOnline58a33bf0145f6.jpg",
    "Weinst-cke.jpg",
    "Kategorie-Flammkuchen58a34d3a98d53.jpg",
    "Kategorie-KaffeeOnline58a358532584f.jpg",
    "Wuerfeldubbe5da8afb270343.jpg",
    "Die-Anonyme-Giddarischde1tJZKBDyv1oRMy.jpg",
    "Kategoriebild-Weisswein.jpg",
    "111Kategoriebild-sekt.jpg",
    "Kategorie-Wein2.jpg",
    "Kategorie-Flammkuchen-fen58a356966e96f.jpg",
    "Kategorie-FlammkuchenTeig-Bretter-Gew-rz1.jpg",
    "Kategorie-FlammkuchenZubeh-r-Gestelle58a356cacf68e.jpg",
    "Kategorie-LeckereienOnline.jpg",
    "Gutes-im-Glas-1.jpg",
    "Kategorie-GeleeOnline59bad4381db7c.jpg"
];

// Base domain path
$baseUrl = "https://pfalz-shop.de/media/image/";

// Save folder
$saveDir = __DIR__ . "/category-images";

// Create folder if not exists
if (!is_dir($saveDir)) {
    mkdir($saveDir, 0777, true);
}

foreach ($images as $image) {

    $url = $baseUrl . $image;
    $savePath = $saveDir . "/" . $image;

    echo "Downloading: $url\n";

    // Download file
    $fileData = file_get_contents($url);

    if ($fileData !== false) {
        file_put_contents($savePath, $fileData);
        echo "Saved: $savePath\n";
    } else {
        echo "❌ Failed to download: $image\n";
    }
}

echo "Done!\n";
