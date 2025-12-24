<?php
// FILE: prediction_process.php

// 1. Aktifkan Pelaporan Error (Agar tidak blank jika ada masalah)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 2. Cari Lokasi PredictController.php secara otomatis
// Cek jika folder 'app' ada di folder yang sama (Root Project)
if (file_exists(__DIR__ . '/app/controllers/PredictController.php')) {
    require_once __DIR__ . '/app/controllers/PredictController.php';
} 
// Cek jika 'app' ada di folder luar (jika file ini ada di dalam folder public)
elseif (file_exists(__DIR__ . '/../app/controllers/PredictController.php')) {
    require_once __DIR__ . '/../app/controllers/PredictController.php';
} 
// Jika tidak ketemu di keduanya
else {
    die("<div style='color:red; font-weight:bold; padding:20px; border:1px solid red;'>
        FATAL ERROR: File PredictController.php tidak ditemukan!<br>
        Sistem mencari di:<br>
        1. " . __DIR__ . "/app/controllers/PredictController.php<br>
        2. " . __DIR__ . "/../app/controllers/PredictController.php<br>
        <br>
        Pastikan struktur folder Anda benar: <br>
        TubesKel4/<br>
        ├── app/controllers/PredictController.php<br>
        └── prediction_process.php (File ini harus disini)
        </div>");
}

use App\Controllers\PredictController;

// 3. Jalankan Proses
try {
    // Debugging: Munculkan pesan ini sebentar untuk memastikan file terpanggil
    // echo "Sedang memproses... (Jika berhenti disini, berarti error di Controller)"; 
    
    $controller = new PredictController();
    $controller->handlePrediction();
    
} catch (Exception $e) {
    echo "Terjadi Error Sistem: " . $e->getMessage();
}