<?php
session_start();

// Identify user by IP (you can change to session/user ID)
$ip = $_SERVER['REMOTE_ADDR'];
$today = date("Y-m-d");

// DB connection (procedural)
$conn = mysqli_connect("localhost", "root", "", "trials");

if (!$conn) {
    die("DB connection failed: " . mysqli_connect_error());
}

/* 1. CHECK HOW MANY DOWNLOADS TODAY */
$sql = "SELECT COUNT(*) AS total FROM download_logs WHERE ip='$ip' AND date='$today'";
$result = mysqli_query($conn, $sql);

$row = mysqli_fetch_assoc($result);
$count = $row['total'];

/* 2. IF LIMIT REACHED */
if ($count >= 3) {
    echo "LIMIT";
    exit;
}

/* 3. INSERT NEW DOWNLOAD LOG */
$sql = "INSERT INTO download_logs (ip, date) VALUES ('$ip', '$today')";
mysqli_query($conn, $sql);

echo "ALLOW";

?>