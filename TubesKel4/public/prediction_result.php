<?php
// Endpoint untuk menampilkan hasil prediksi yang sudah ada.
// Mirip dengan route GET di Laravel yang menampilkan hasil dari proses sebelumnya.

require_once __DIR__ . '/../app/controllers/PredictController.php';

use App\Controllers\PredictController;

// Memanggil method showResult() untuk menampilkan hasil prediksi.
// Di Laravel, ini mirip dengan route GET ke /show-prediction yang diarahkan ke PredictController@showResult.
$controller = new PredictController();
$controller->getPredictionResult();