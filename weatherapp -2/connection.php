<?php
header('Content-Type: application/json');

$serverName = "localhost";
$userName = "root";
$password = "";
$conn = mysqli_connect($serverName, $userName, $password);


if (!$conn) {
    echo json_encode(["error"=>"connection Failed: ".mysqli_connect_error()]);
    exit();
}

$createDatabase = "CREATE DATABASE IF NOT EXISTS prototype2";
if (mysqli_query($conn, $createDatabase)) {
    echo "Database Created or already Exists <br>";
} else {
    echo "Failed to create database <br>" . mysqli_connect_error();
}

mysqli_select_db($conn, 'prototype2');

$createTable = "CREATE TABLE IF NOT EXISTS weather (
    city VARCHAR(255) NOT NULL,
    humidity FLOAT NOT NULL,
    wind FLOAT NOT NULL,
    pressure FLOAT NOT NULL,
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if (mysqli_query($conn, $createTable)) {
    echo "Table Created or already Exists <br>";
} else {
    echo "Failed to create database <br>" . mysqli_connect_error();
}

// Retrieve the city name from the URL parameter or set default to "Lahan".
if (isset($_GET['q'])) {
       $cityName = mysqli_real_escape_string($conn,$_GET['q']);
} else {
    $cityName = "Lahan";
}

// Select data from weather table for the given city
$selectAllData = "SELECT * FROM weather WHERE city = '$cityName'";
$result = mysqli_query($conn, $selectAllData);

// Check if data exists in the database
if (mysqli_num_rows($result) == 0) {
    // Fetch data from OpenWeatherMap API
    $apiKey = '824cb4f7f40ed09caf190cd65b4e7fed';
    $url = "https://api.openweathermap.org/data/2.5/weather?q=$cityName&appid=$apiKey&units=metric";
    $response = file_get_contents($url);
    $data = json_decode($response, true);
    $humidity = $data['main']['humidity'];
    $wind = $data['wind']['speed'];
    $pressure = $data['main']['pressure'];

    // Insert new weather data into the database
$insertData = "INSERT INTO weather (city, humidity, wind, pressure)
        VALUES ('$cityName', $humidity', '$wind', '$pressure')";

    if (mysqli_query($conn, $insertData)) {
        echo "Data inserted Successfully";
    } else {
        echo "Failed to insert data" . mysqli_error($conn);
    }
}
// Fetching data from weather table based on city name again after insertion
$result = mysqli_query($conn, $selectAllData);
while ($row = mysqli_fetch_assoc($result)) {
    $rows[] = $row;
}

// Encoding fetched data to JSON and sending as response
$json_data = json_encode($rows);
header('Content-Type: application/json');
echo $json_data;
?>
