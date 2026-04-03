<?php

echo __DIR__; die();


$servername = "jairespi-kartavya.c2gdfflgzebv.ap-south-1.rds.amazonaws.com";
$username = "kartavya";
$password = "Ja!56Kartvya#";
$dbname = "jairespi_kartavya";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT id FROM abm";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
    echo "id: " . $row["id"]. "<br>";
  }
} else {
  echo "0 results";
}
$conn->close();





?>