<?php
$conn = pg_pconnect('host=localhost port=5432 dbname=hospital_managment user=postgres password=password1'); 

if ($conn) {
    echo "Connected to PostgreSQL successfully!";
} else {
    echo "Connection failed.";
}
?>
