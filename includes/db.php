<?php
$conn = new mysqli("localhost", "root", "", "finder_db");
if ($conn->connect_error) {
    error_log("Connection failed: " . $conn->connect_error); // log error but don't print
    exit(); // silently exit instead of echoing
}
?>
