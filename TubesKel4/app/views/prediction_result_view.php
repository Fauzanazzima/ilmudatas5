<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CardioRisk Predictor - Prediction Results</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Custom CSS -->
    <style>
        :root {
            --medical-blue: #0d6efd;
            --medical-teal: #20c997;
            --medical-dark: #212529;
            --medical-light: #f8f9fa;
            --medical-red: #dc3545;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f8ff;
            color: #333;
        }

        .navbar {
            background: linear-gradient(135deg, #0d6efd, #0b5ed7);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .card {
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            border: none;
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card-header {
            background-color: white;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            font-weight: 600;
        }

        .btn-medical {
            background-color: var(--medical-blue);
            color: white;
            font-weight: 500;
            border-radius: 8px;
            padding: 10px 20px;
        }

        .btn-medical:hover {
            background-color: #0b5ed7;
            color: white;
        }

        .medical-icon {
            font-size: 2.5rem;
            color: var(--medical-blue);
            margin-bottom: 1rem;
        }

        .feature-icon {
            width: 50px;
            height: 50px;
            background-color: rgba(13, 110, 253, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
        }

        .alert-medical {
            border-left: 4px solid var(--medical-blue);
            background-color: rgba(13, 110, 253, 0.05);
        }

        .risk-positive {
            background-color: rgba(220, 53, 69, 0.1) !important;
            color: #dc3545 !important;
        }

        .risk-negative {
            background-color: rgba(25, 135, 84, 0.1) !important;
            color: #198754 !important;
        }

        .badge-medical {
            background-color: rgba(13, 110, 253, 0.1);
            color: var(--medical-blue);
            font-weight: 500;
        }

        .chart-container {
            max-width: 300px;
            margin: 0 auto;
        }

        .table-medical th {
            background-color: #f8f9fa;
            font-weight: 600;
            color: #495057;
        }

        footer {
            background: linear-gradient(135deg, #212529, #343a40);
            color: white;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="bi bi-heart-pulse me-2"></i>
                CardioRisk Predictor
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php"><i class="bi bi-house-door me-1"></i> Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#"><i class="bi bi-clipboard2-data me-1"></i> Dataset</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="prediction_result.php"><i class="bi bi-bar-chart-line me-1"></i>
                            Analysis</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row mb-4">
            <div class="col-lg-10 mx-auto text-center">
                <div class="feature-icon mx-auto">
                    <i class="bi bi-clipboard2-pulse" style="font-size: 1.5rem; color: var(--medical-blue);"></i>
                </div>
                <h1 class="fw-bold mb-3" style="color: var(--medical-dark);">
                    Prediction Results
                </h1>
                <p class="lead text-muted">Cardiovascular risk assessment for your patient cohort</p>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-10 mx-auto">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <?php echo htmlspecialchars($error); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php else: ?>
                    <div class="card shadow-sm mb-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0 fw-bold">
                                <i class="bi bi-check-circle me-2" style="color: var(--medical-teal);"></i>Prediction Completed
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-success d-flex align-items-center">
                                <i class="bi bi-check-circle-fill me-2" style="font-size: 1.5rem;"></i>
                                <div>
                                    <strong>Analysis successful!</strong> The cardiovascular risk assessment has been completed for all patients.
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php
                    $lines = explode("\n", trim($result));
                    $predictions = [];
                    $tableHtml = "<div class='table-responsive'><table class='table table-medical table-hover mb-0'>";
                    foreach ($lines as $i => $line) {
                        $cols = str_getcsv($line);
                        if ($i == 0) {
                            $tableHtml .= "<thead><tr>";
                            foreach ($cols as $col) {
                                $tableHtml .= "<th class='align-middle text-center'>" . htmlspecialchars($col) . "</th>";
                            }
                            $tableHtml .= "</tr></thead><tbody>";
                        } else {
                            $tableHtml .= "<tr>";
                            foreach ($cols as $j => $cell) {
                                $cellClass = '';
                                if ($j === 0 && ($cell === '0' || $cell === '1')) {
                                    $cellClass = $cell === '0' ? 'risk-positive' : 'risk-negative';
                                }
                                $tableHtml .= "<td class='align-middle text-center $cellClass'>" . htmlspecialchars($cell) . "</td>";
                            }
                            $tableHtml .= "</tr>";
                            if (isset($cols[0]) && ($cols[0] === '0' || $cols[0] === '1')) {
                                $predictions[] = $cols[0];
                            }
                        }
                    }
                    $tableHtml .= "</tbody></table></div>";

                    $count0 = count(array_filter($predictions, fn($v) => $v == '0'));
                    $count1 = count(array_filter($predictions, fn($v) => $v == '1'));
                    $total = $count0 + $count1;
                    $percent0 = $total > 0 ? round($count0 / $total * 100, 2) : 0;
                    $percent1 = $total > 0 ? round($count1 / $total * 100, 2) : 0;
                    ?>

                    <div class="card shadow-sm mb-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0 fw-bold">
                                <i class="bi bi-pie-chart me-2" style="color: var(--medical-teal);"></i>Risk Distribution
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="alert alert-medical">
                                        <h6 class="fw-bold"><i class="bi bi-info-circle me-2"></i>Prediction Key</h6>
                                        <ul class="mb-0">
                                            <li><span class="badge risk-positive me-2">0</span> Positive (High cardiovascular risk)</li>
                                            <li><span class="badge risk-negative me-2">1</span> Negative (Low cardiovascular risk)</li>
                                        </ul>
                                    </div>

                                    <div class="alert alert-light">
                                        <h6 class="fw-bold"><i class="bi bi-graph-up me-2"></i>Statistics</h6>
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="text-center p-2">
                                                    <div class="fs-3 fw-bold"><?php echo $total; ?></div>
                                                    <div class="text-muted small">Total Patients</div>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="text-center p-2">
                                                    <div class="fs-3 fw-bold risk-positive"><?php echo $count0; ?></div>
                                                    <div class="text-muted small">Positive (High Risk) (<?php echo $percent0; ?>%)</div>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="text-center p-2">
                                                    <div class="fs-3 fw-bold risk-negative"><?php echo $count1; ?></div>
                                                    <div class="text-muted small">Negative (Low Risk) (<?php echo $percent1; ?>%)</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="chart-container">
                                        <canvas id="predictionChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow-sm mb-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0 fw-bold">
                                <i class="bi bi-table me-2" style="color: var(--medical-blue);"></i>Patient Results
                            </h5>
                        </div>
                        <div class="card-body p-0">
                            <?php echo $tableHtml; ?>
                        </div>
                        <div class="card-footer">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="badge badge-medical me-2"><i class="bi bi-people me-1"></i>Patients: <?php echo $total; ?></span>
                                </div>
                                <a href="index.php" class="btn btn-medical">
                                    <i class="bi bi-arrow-left me-2"></i>Back to Prediction
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <footer class="py-5" style="background: linear-gradient(135deg, #212529, #343a40);">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mb-4">
                    <h5 class="fw-bold mb-3 text-white"> <!-- Teks putih -->
                        <i class="bi bi-heart-pulse me-2"></i>CardioRisk Predictor
                    </h5>
                    <p class="text-white-70"> <!-- Opacity 70% untuk readability -->
                        Clinical decision support tool for cardiovascular risk assessment using machine learning.
                    </p>
                    <div class="mt-3">
                        <a href="#" class="text-white me-3"><i class="bi bi-envelope"></i></a> <!-- Icon putih -->
                        <a href="#" class="text-white me-3"><i class="bi bi-twitter"></i></a>
                        <a href="#" class="text-white"><i class="bi bi-linkedin"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <h6 class="fw-bold mb-3 text-white">Clinical</h6> <!-- Teks putih -->
                    <ul class="list-unstyled text-white-70"> <!-- Opacity 70% -->
                        <li class="mb-2">Risk Factors</li>
                        <li class="mb-2">Biomarkers</li>
                        <li class="mb-2">Guidelines</li>
                        <li>Research</li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <h6 class="fw-bold mb-3 text-white">Technical</h6> <!-- Teks putih -->
                    <ul class="list-unstyled text-white-70"> <!-- Opacity 70% -->
                        <li class="mb-2">API</li>
                        <li class="mb-2">Documentation</li>
                        <li class="mb-2">Integration</li>
                        <li>Security</li>
                    </ul>
                </div>
            </div>
            <hr class="my-4 bg-light"> <!-- Garis pemisah lebih terang -->
            <div class="text-center text-white-50"> <!-- Teks putih dengan opacity 50% -->
                <small>&copy; 2025 CardioRisk Predictor. For Assesment 3 Data Science.</small>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('predictionChart').getContext('2d');
        const chart = new Chart(ctx, {
            type: 'pie',
            data: {
                labels: ['High Risk (0)', 'Low Risk (1)'],
                datasets: [{
                    data: [<?php echo $count0; ?>, <?php echo $count1; ?>],
                    backgroundColor: ['rgba(220, 53, 69, 0.8)', 'rgba(25, 135, 84, 0.8)'],
                    borderColor: ['rgba(220, 53, 69, 1)', 'rgba(25, 135, 84, 1)'],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            padding: 20
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.raw || 0;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = Math.round((value / total) * 100);
                                return `${label}: ${value} (${percentage}%)`;
                            }
                        }
                    }
                },
                cutout: '60%',
                animation: {
                    animateScale: true,
                    animateRotate: true
                }
            }
        });
    </script>
</body>

</html>