<?php
$host     = 'localhost';
$port     = '5432';
$dbname   = 'danus';
$user     = 'postgres';
$password = 'raranyaangkasa6';

$conn = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password");
if (!$conn) {
    die("Koneksi gagal: " . pg_last_error());
}

// Semua tabel proyek berada di skema public
pg_query($conn, "SET search_path TO public");
?>
