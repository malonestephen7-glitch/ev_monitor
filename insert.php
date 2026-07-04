<?php
$servername = "localhost";
$username = "evuser";
$password ="evpass123";
$database = "ev_monitor";

$conn = new mysqli($servername,$username,$password,$database);
if ($conn->connect_error) {
	die("Connection failed:" . $conn->connect_error);
}
$soc = $_GET['soc'];
$voltage=$_GET['voltage'];
$current=$_GET['current'];
$rpm=$_GET['rpm'];

$sql ="INSERT INTO ev_data (soc,voltage,current,rpm)
VALUES('$soc','$voltage','$current','$rpm')";
if ($conn->query($sql)===TRUE) {
	echo "Data inserted successfully";
} else {
	echo "ERROR:" . $conn->error;
}
$conn->close();
?>
