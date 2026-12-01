<?php
$host     = 'DB_HOST';
$port     = 'DB_PORT';
$dbname   = 'DB_NAME';
$user     = 'DB_USER';
$password = 'DB_PASSWORD';

$conn = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password");
if (!$conn) {
    die("Koneksi gagal: " . pg_last_error());
}

// Semua tabel proyek berada di skema public
pg_query($conn, "SET search_path TO public");
?>
