<?php

include "apikeys.php";

$search = "Playland Amusement Park" . ", " . "British Columbia, Canada";

$url = "https://api.mapbox.com/search/searchbox/v1/forward?q=". $search . "&country=ca&bbox=-139.06,48.30,-114.03,60.00&limit=1&access_token=" . $mapbox_key;


//https://www.geeksforgeeks.org/php/how-to-make-a-request-using-http-basic-authentication-with-php-curl/
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);


$data = json_decode($response, true);

$place = $data["features"][0];


$lng = $place["geometry"]["coordinates"][0];
$lat = $place["geometry"]["coordinates"][1];

echo "Latitude: " . $lat . "<br>";
echo "Longitude: " . $lng . "<br>";

?>