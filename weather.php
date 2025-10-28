<?php
if (!isset($_GET['city'])) {
    echo json_encode(["error" => "No city provided"]);
    exit;
}

$city = urlencode($_GET['city']);
$apiKey = "ed6eb057fe2a972bbff9751bcb2692ad";
$url = "https://api.openweathermap.org/data/2.5/weather?q={$city}&appid={$apiKey}&units=metric";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); 
$response = curl_exec($ch);
curl_close($ch);

echo $response;
