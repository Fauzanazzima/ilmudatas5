<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CardioRisk Predictor - Upload</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body class="bg-light">
    
    <nav class="navbar navbar-expand-lg navbar-dark bg-danger shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">
                <i class="bi bi-heart-pulse-fill me-2"></i>CardioRisk Predictor
            </a>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                
                <div class="text-center mb-5">
                    <h2 class="fw-bold text-dark">Analisis Risiko Jantung</h2>
                    <p class="text-muted">Upload data medis pasien (CSV) untuk melakukan prediksi otomatis.</p>
                </div>

                <div class="card shadow border-0 rounded-4">
                    <div class="card-body p-5">
                        
                        <form action="prediction_process.php" method="POST" enctype="multipart/form-data">
                            
                            <div class="mb-4 text-center">
                                <label for="csvFile" class="form-label fw-bold mb-3" style="font-size: 1.1rem;">
                                    Pilih File Dataset (.csv)
                                </label>
                                
                                <input class="form-control form-control-lg" type="file" id="csvFile" name="csvFile" accept=".csv" required>
                                
                                <div class="form-text mt-2">
                                    <i class="bi bi-info-circle me-1"></i>
                                    Pastikan file memiliki kolom: Age, Gender, Heart rate, Systolic BP, dll.
                                </div>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-danger btn-lg shadow-sm">
                                    <i class="bi bi-cloud-upload-fill me-2"></i>
                                    Upload & Analisis Sekarang
                                </button>
                            </div>
                            
                        </form>
                        </div>
                </div>

                <div class="mt-4 text-center">
                    <p class="small text-muted">
                        Format file bermasalah? Gunakan pemisah koma (,) atau titik koma (;).<br>
                        Sistem akan mendeteksi otomatis.
                    </p>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>