<?php


//gets address and postal code in general.
function get_coordinates($address)
{

    //for storing apikeys in another file to prevent api key leaks
    include "apikeys.php";

    //test search it here only in the Playland Amusement Park)
    $search = urlencode($address . ", " . "British Columbia, Canada");

    //always tries to locate within canada, and within British Columbia coordinate range
    $url = "https://api.mapbox.com/search/searchbox/v1/forward?q=" . $search . "&country=ca&bbox=-139.06,48.30,-114.03,60.00&limit=1&access_token=" . $mapbox_key;


    //Uses the curl function to get the data from mapbox
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);

    if ($response === false) {
        die("cURL Error: " . curl_error($ch));
    }

    //needs this to convert the messy data into a JSON format
//easier to use in PHP
    $data = json_decode($response, true);

    //this section is where it initially has the data
    $place = $data["features"][0];

    //then, we need the geometry section, and then the coordinates section, then it has the two values of longitude and latitude
    $long = $place["geometry"]["coordinates"][0];
    $lat = $place["geometry"]["coordinates"][1];

    //if the coordinates return bad values, then defaults to Vancouver coordinates
    if ($long === null || $lat === null) {
        $long = -123;
        $lat = 49;

    }

    //returns the coordinates as an array to be used in map.php
    return [$long, $lat];
}

function appconvert($address, $postalcode)
{

    //for storing apikeys in another file to prevent api key leaks
    include "apikeys.php";

    //test search it here only in the Playland Amusement Park)
    $search = urlencode($address . ", " . $postalcode . ", " . "British Columbia, Canada");

    //always tries to locate within canada, and within British Columbia coordinate range
    $url = "https://api.mapbox.com/search/searchbox/v1/forward?q=" . $search . "&country=ca&bbox=-139.06,48.30,-114.03,60.00&limit=1&access_token=" . $mapbox_key;


    //Uses the curl function to get the data from mapbox
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);

    if ($response === false) {
        die("cURL Error: " . curl_error($ch));
    }

    //needs this to convert the messy data into a JSON format
//easier to use in PHP
    $data = json_decode($response, true);

    //this section is where it initially has the data
    $place = $data["features"][0];

    //then, we need the geometry section, and then the coordinates section, then it has the two values of longitude and latitude
    $long = $place["geometry"]["coordinates"][0];
    $lat = $place["geometry"]["coordinates"][1];

    //returns the coordinates as an array to be used in map.php
    return [$long, $lat];
}
?>