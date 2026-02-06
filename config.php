<?php
// Memuatkan library MongoDB
require_once __DIR__ . '/vendor/autoload.php'; 

try {
    // Sambungan ke server MongoDB
    $client = new MongoDB\Client("mongodb://localhost:27017");
    
    // Pilih database
    $db = $client->ivapproval_db;

    // Tentukan collection yang aktif secara dinamik (opsional)
    // Atau anda boleh buat variabel spesifik untuk setiap collection
    $appsCol = $db->applications;
    $facultiesCol = $db->faculties;
    $branchesCol = $db->branches;
    $semestersCol = $db->semesters;
    $programsCol = $db->programs;
    $usersCol = $db->users;

} catch (Exception $e) {
    die("Error sambungan: " . $e->getMessage());
}
?>