<?php
// Endpoint untuk menampilkan form prediksi ke user.
// Mirip dengan route GET ke /predict di Laravel yang diarahkan ke PredictController@predict.

require_once __DIR__ . '/../app/controllers/PredictController.php';

use App\Controllers\PredictController;

// Membuat instance controller dan memanggil method predict().
// Di Laravel, ini mirip dengan route GET ke /predict yang diarahkan ke PredictController@predict.
$controller = new PredictController();
$controller->getPredictionForm();