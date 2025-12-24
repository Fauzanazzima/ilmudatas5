<?php
// Ini adalah entry point aplikasi, mirip dengan di Laravel.
// Bertugas menerima request awal dan meneruskan ke controller yang sesuai.

require_once '../app/controllers/HomeController.php';

use App\Controllers\HomeController;

// Membuat instance controller dan memanggil method index().
// Di Laravel, ini mirip dengan route '/' yang diarahkan ke HomeController@index.
$controller = new HomeController();
$controller->index();