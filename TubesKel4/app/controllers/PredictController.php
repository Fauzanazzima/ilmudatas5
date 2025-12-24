<?php
namespace App\Controllers;

class PredictController
{
    // Fungsi untuk menampilkan Form Upload (HOME)
    public function getPredictionForm()
    {
        // Pastikan path ini mengarah ke file home_view.php Anda
        require_once __DIR__ . '/../views/home_view.php';
    }

    // Fungsi untuk menampilkan Hasil Prediksi
    public function getPredictionResult()
    {
        $result = '';
        $error = '';
        $outputDir = __DIR__ . '/../../data/results/';
        $outputCsv = $outputDir . 'prediction_result.csv';

        if (file_exists($outputCsv)) {
            $result = file_get_contents($outputCsv);
        } else {
            $error = 'Belum ada hasil prediksi. Silakan upload file terlebih dahulu.';
        }
        
        // Tampilkan view hasil
        require __DIR__ . '/../views/prediction_result_view.php';
    }
    
    // Fungsi Utama: MENANGANI UPLOAD & PREDIKSI
    public function handlePrediction()
    {
        $result = '';
        $error = '';
        $baseDir = __DIR__ . '/../../'; // Root folder project

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['csvFile'])) {
            
            if ($_FILES['csvFile']['error'] !== UPLOAD_ERR_OK) {
                $error = 'Upload error code: ' . $_FILES['csvFile']['error'];
            } else {
                // 1. Siapkan Folder
                $uploadDir = $baseDir . 'data/uploads/';
                $resultsDir = $baseDir . 'data/results/';
                
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
                if (!is_dir($resultsDir)) mkdir($resultsDir, 0777, true);
                
                // 2. Pindahkan File Upload
                $filename = uniqid('data_') . '_' . basename($_FILES['csvFile']['name']);
                $targetPath = $uploadDir . $filename;

                if (move_uploaded_file($_FILES['csvFile']['tmp_name'], $targetPath)) {
                    
                    // 3. Setup Path File (SESUAIKAN DENGAN NAMA FILE DARI COLAB)
                    $pythonScript = $baseDir . 'python/predict.py';
                    $modelPath = $baseDir . 'data/models/gradient_boosting_smote.pkl';
                    $scalerPath = $baseDir . 'data/models/scaler_gb.pkl'; 
                    $outputCsv = $resultsDir . 'prediction_result.csv';

                    // 4. Validasi File Sistem
                    if (!file_exists($pythonScript)) {
                        $error = "Script Python tidak ditemukan di: python/predict.py";
                    } elseif (!file_exists($modelPath)) {
                        $error = "Model tidak ditemukan. Pastikan 'gradient_boosting_smote.pkl' ada di folder data/models/";
                    } elseif (!file_exists($scalerPath)) {
                        $error = "Scaler tidak ditemukan. Pastikan 'scaler_gb.pkl' ada di folder data/models/";
                    } else {
                        // 5. Jalankan Python
                        $pythonCommand = $this->getPythonCommand();
                        
                        // Buat perintah terminal
                        $cmd = $pythonCommand . " " .
                            escapeshellarg($pythonScript) . " " .
                            escapeshellarg($targetPath) . " " .
                            escapeshellarg($modelPath) . " " .
                            escapeshellarg($scalerPath) . " " .
                            escapeshellarg($outputCsv) . " 2>&1";

                        // Eksekusi
                        $pyOutput = shell_exec($cmd);

                        // 6. Cek Keberhasilan
                        if (strpos($pyOutput, 'Prediksi sukses!') !== false) {
                            // Jika sukses, baca hasilnya
                            if (file_exists($outputCsv)) {
                                $result = file_get_contents($outputCsv);
                            }
                        } else {
                            // Jika gagal, tampilkan error dari Python
                            $error = "Gagal memproses prediksi.<br>";
                            $error .= "<strong>System Output:</strong><pre>" . htmlspecialchars($pyOutput) . "</pre>";
                        }
                    }

                } else {
                    $error = 'Gagal menyimpan file upload ke folder data/uploads.';
                }
            }
        } else {
            $error = 'Silakan pilih file CSV untuk diupload.';
        }
        
        // Tampilkan halaman hasil (baik sukses maupun error)
        require __DIR__ . '/../views/prediction_result_view.php';
    }

    // Deteksi OS (Windows vs Linux/Mac)
    private function getPythonCommand()
    {
        if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
            return 'python'; // Coba 'py' jika 'python' gagal
        } else {
            return 'python3';
        }
    }
}