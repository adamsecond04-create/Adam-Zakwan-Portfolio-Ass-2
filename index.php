<?php
include 'get_latest_data.php';
include 'db_connection.php'; 

// Kira jumlah feedback yang ada dalam database secara automatik
$count_sql = "SELECT COUNT(*) as total_fb FROM feedback";
$count_result = mysqli_query($conn, $count_sql);
$total_feedback = 0;
if ($count_result) {
    $count_row = mysqli_fetch_assoc($count_result);
    $total_feedback = $count_row['total_fb'];
}

// AMBIL DATA AWAL UNTUK GRAF
$chart_sql = "SELECT * FROM sensor_data ORDER BY id DESC LIMIT 10";
$chart_result = mysqli_query($conn, $chart_sql);
$chart_labels = [];
$chart_temp = [];
$chart_humid = [];
$chart_gas = [];

if ($chart_result && mysqli_num_rows($chart_result) > 0) {
    while ($c_row = mysqli_fetch_assoc($chart_result)) {
        $chart_labels[] = date('H:i:s', strtotime($c_row['created_at']));
        $chart_temp[] = $c_row['temperature'];
        $chart_humid[] = $c_row['humidity'];
        $chart_gas[] = isset($c_row['gas']) ? $c_row['gas'] : (isset($c_row['gas_level']) ? $c_row['gas_level'] : 0);
    }
    $chart_labels = array_reverse($chart_labels);
    $chart_temp = array_reverse($chart_temp);
    $chart_humid = array_reverse($chart_humid);
    $chart_gas = array_reverse($chart_gas);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Monitoring & Feedback System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/style.css">

    <style>
        body { background-color: #bde0fe !important; }
        .bg-ocean-panel { background-color: #e0f2fe !important; }
        .bg-sea-dark { background-color: #03045e !important; }
        .bg-sea-main { background-color: #0077b6 !important; }
        .nav-link:hover { color: #caf0f8 !important; }
        .table-ocean {
            --bs-table-bg: #e0f2fe !important;
            --bs-table-striped-bg: #d0e8ff !important;
            --bs-table-hover-bg: #b9ddff !important;
            color: #03045e !important;
        }
        .table-ocean th { background-color: #023e8a !important; color: #ffffff !important; }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-sea-dark shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-white" href="index.php">
                <i class="bi bi-cpu-fill text-info me-2"></i>kitchen_system
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link active fw-semibold mx-1" href="index.php"><i class="bi bi-speedometer2 me-1"></i> Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link fw-semibold mx-1 text-white-50" href="submit_feedback.php"><i class="bi bi-chat-square-text me-1"></i> Submit Feedback</a></li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold mx-1 text-white-50" href="feedback_list.php">
                            <i class="bi bi-list-stars me-1"></i> Feedback List 
                            <span class="badge bg-danger rounded-pill ms-1"><?= $total_feedback; ?></span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-5">

        <div class="dashboard-header p-4 mb-4 bg-ocean-panel border border-info rounded-3 shadow-sm d-flex justify-content-between align-items-center flex-wrap g-3" style="border-left: 5px solid #0077b6 !important;">
            <div>
                <h1 class="fw-bold m-0" style="color: #023e8a !important;">IoT Kitchen Sensor Dashboard</h1>
                <p class="mb-0 text-dark-50 mt-1 fw-medium">Real-time monitoring system.</p>
            </div>
            <span class="badge bg-success text-white px-3 py-2 rounded-pill fw-bold shadow-sm"><i class="bi bi-shield-check me-1"></i> System Online</span>
        </div>

        <section class="mb-4">
            <div class="row g-3" id="sensor-cards-container">
                <!-- Temperature Card -->
                <div class="col-md-4">
                    <div class="card h-100 border-0 border-start border-danger border-4 shadow-sm bg-ocean-panel">
                        <div class="card-body p-4 d-flex align-items-center">
                            <div class="bg-danger-subtle text-danger rounded-circle p-3 me-3"><i class="bi bi-thermometer-half fs-3"></i></div>
                            <div>
                                <h5 class="text-secondary small text-uppercase mb-1 fw-bold">Temperature</h5>
                                <h2 class="display-6 fw-bold text-danger m-0"><span id="txt-temp"><?= isset($temperature) ? number_format($temperature, 2) : '0.00'; ?></span> <small class="fs-5 text-dark">°C</small></h2>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Humidity Card -->
                <div class="col-md-4">
                    <div class="card h-100 border-0 border-start border-primary border-4 shadow-sm bg-ocean-panel">
                        <div class="card-body p-4 d-flex align-items-center">
                            <div class="bg-primary-subtle text-primary rounded-circle p-3 me-3"><i class="bi bi-droplet-half fs-3"></i></div>
                            <div>
                                <h5 class="text-secondary small text-uppercase mb-1 fw-bold">Humidity</h5>
                                <h2 class="display-6 fw-bold text-primary m-0"><span id="txt-humid"><?= isset($humidity) ? number_format($humidity, 2) : '0.00'; ?></span> <small class="fs-5 text-dark">%</small></h2>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Gas Card -->
                <div class="col-md-4">
                    <div class="card h-100 border-0 border-start border-warning border-4 shadow-sm bg-ocean-panel">
                        <div class="card-body p-4 d-flex align-items-center">
                            <div class="bg-warning-subtle text-warning rounded-circle p-3 me-3"><i class="bi bi-fire fs-3"></i></div>
                            <div>
                                <h5 class="text-secondary small text-uppercase mb-1 fw-bold">Gas/Smoke Level</h5>
                                <h2 class="display-6 fw-bold text-warning m-0"><span id="txt-gas"><?= isset($gas) ? htmlspecialchars($gas) : '0'; ?></span></h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="mb-4 text-end text-dark small fw-bold">
            <i class="bi bi-clock-history me-1"></i> Last updated: <span id="txt-timestamp"><?= date('Y-m-d H:i:s'); ?></span>
        </section>

        <div class="row g-4">
            <!-- LOGS TABLE (LEFT COLUMN) -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-3 overflow-hidden h-100 bg-ocean-panel">
                    <div class="card-header bg-sea-main text-white p-3">
                        <h5 class="mb-0 fw-bold"><i class="bi bi-list-ul me-2"></i>Recent Logs (Last 5)</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover table-striped mb-0 align-middle table-ocean" style="font-size: 0.9rem;">
                                <thead>
                                    <tr>
                                        <th>Timestamp</th>
                                        <th>Temp (°C)</th>
                                        <th>Humid (%)</th>
                                        <th>Gas</th>
                                    </tr>
                                </thead>
                                <tbody id="logs-table-body">
                                    <?php
                                    $log_sql = "SELECT * FROM sensor_data ORDER BY id DESC LIMIT 5";
                                    $log_result = mysqli_query($conn, $log_sql);
                                    if (mysqli_num_rows($log_result) > 0) {
                                        while($log_row = mysqli_fetch_assoc($log_result)) {
                                            $short_time = date('H:i:s', strtotime($log_row['created_at']));
                                            $row_gas = isset($log_row['gas']) ? $log_row['gas'] : (isset($log_row['gas_level']) ? $log_row['gas_level'] : 0);
                                            echo "<tr>";
                                            echo "<td class='fw-medium'>$short_time</td>";
                                            echo "<td class='text-danger fw-bold'>" . number_format($log_row['temperature'], 2) . "</td>";
                                            echo "<td class='text-primary fw-bold'>" . number_format($log_row['humidity'], 2) . "</td>";
                                            echo "<td class='text-warning-emphasis fw-bold'>" . htmlspecialchars($row_gas) . "</td>";
                                            echo "</tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='4' class='text-center p-3'>No data</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- THREE SEPARATE REAL-TIME CHARTS (RIGHT COLUMN) -->
            <div class="col-lg-7">
                
                <!-- 1. Temperature Chart Card -->
                <div class="card border-0 shadow-sm rounded-3 mb-3 bg-ocean-panel">
                    <div class="card-header bg-sea-main text-white py-2 px-3">
                        <div class="small fw-bold"><i class="bi bi-thermometer-half me-2"></i>Temperature Graph (°C)</div>
                    </div>
                    <div class="card-body p-2">
                        <div style="position: relative; height:140px; width:100%;">
                            <canvas id="tempChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- 2. Humidity Chart Card -->
                <div class="card border-0 shadow-sm rounded-3 mb-3 bg-ocean-panel">
                    <div class="card-header bg-sea-main text-white py-2 px-3">
                        <div class="small fw-bold"><i class="bi bi-droplet-half me-2"></i>Humidity Graph (%)</div>
                    </div>
                    <div class="card-body p-2">
                        <div style="position: relative; height:140px; width:100%;">
                            <canvas id="humidChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- 3. Gas/Smoke Chart Card -->
                <div class="card border-0 shadow-sm rounded-3 bg-ocean-panel">
                    <div class="card-header bg-sea-main text-white py-2 px-3">
                        <div class="small fw-bold"><i class="bi bi-fire me-2"></i>Gas & Smoke Level Graph</div>
                    </div>
                    <div class="card-body p-2">
                        <div style="position: relative; height:140px; width:100%;">
                            <canvas id="gasChart"></canvas>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>

    <footer class="text-center text-white-50 py-4 bg-sea-dark mt-5 border-top border-info shadow">
        Smart Monitoring System &copy; 2026 | TVETMARA Petaling Jaya
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        // ISI ATURAN GRAF ASAL (COMMON OPTIONS)
        const chartOptions = (color) => ({
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false }, ticks: { color: '#03045e', font: { size: 10 } } },
                y: { beginAtZero: false, grid: { color: 'rgba(3, 4, 94, 0.05)' }, ticks: { color: '#03045e', font: { size: 10 } } }
            }
        });

        const labelsInit = <?php echo json_encode($chart_labels); ?>;

        // INIALIZE GRAF 1: TEMPERATURE
        const tempChart = new Chart(document.getElementById('tempChart').getContext('2d'), {
            type: 'line',
            data: {
                labels: labelsInit,
                datasets: [{ label: 'Temp', borderColor: '#dc3545', backgroundColor: 'rgba(220, 53, 69, 0.1)', data: <?php echo json_encode($chart_temp); ?>, borderWidth: 2, tension: 0.3, fill: true }]
            },
            options: chartOptions('#dc3545')
        });

        // INIALIZE GRAF 2: HUMIDITY
        const humidChart = new Chart(document.getElementById('humidChart').getContext('2d'), {
            type: 'line',
            data: {
                labels: labelsInit,
                datasets: [{ label: 'Humid', borderColor: '#0d6efd', backgroundColor: 'rgba(13, 110, 253, 0.1)', data: <?php echo json_encode($chart_humid); ?>, borderWidth: 2, tension: 0.3, fill: true }]
            },
            options: chartOptions('#0d6efd')
        });

        // INIALIZE GRAF 3: GAS
        const gasChart = new Chart(document.getElementById('gasChart').getContext('2d'), {
            type: 'line',
            data: {
                labels: labelsInit,
                datasets: [{ label: 'Gas/Smoke', borderColor: '#f5b041', backgroundColor: 'rgba(245, 176, 65, 0.1)', data: <?php echo json_encode($chart_gas); ?>, borderWidth: 2, tension: 0.3, fill: true }]
            },
            options: chartOptions('#f5b041')
        });

        // FUNGSI FETCH AUTO REFRESH 5 SAAT (SERENTAK UNTUK 3 GRAF)
        function updateDashboardData() {
            fetch('get_chart_data.php?t=' + new Date().getTime())
                .then(response => response.json())
                .then(dataArray => {
                    if(Array.isArray(dataArray) && dataArray.length > 0) {
                        
                        // 1. Kemaskini Kad Nilai Atas
                        let latest = dataArray[dataArray.length - 1];
                        let latestGas = latest.gas !== undefined ? latest.gas : 0;

                        if(document.getElementById('txt-temp')) document.getElementById('txt-temp').innerText = parseFloat(latest.temperature || 0).toFixed(2);
                        if(document.getElementById('txt-humid')) document.getElementById('txt-humid').innerText = parseFloat(latest.humidity || 0).toFixed(2);
                        if(document.getElementById('txt-gas')) document.getElementById('txt-gas').innerText = latestGas;
                        if(document.getElementById('txt-timestamp')) document.getElementById('txt-timestamp').innerText = latest.created_at || '';

                        // 2. Kemaskini Jadual Log 
                        let tableBody = document.getElementById('logs-table-body');
                        if(tableBody) {
                            let tableHTML = '';
                            let displayData = [...dataArray].reverse().slice(0, 5);
                            displayData.forEach(row => {
                                let shortTime = row.created_at && row.created_at.includes(' ') ? row.created_at.split(' ')[1] : (row.created_at || '');
                                let rowGas = row.gas !== undefined ? row.gas : 0;
                                tableHTML += `<tr>
                                    <td class="fw-medium">${shortTime}</td>
                                    <td class="text-danger fw-bold">${parseFloat(row.temperature || 0).toFixed(2)}</td>
                                    <td class="text-primary fw-bold">${parseFloat(row.humidity || 0).toFixed(2)}</td>
                                    <td class="text-warning-emphasis fw-bold">${rowGas}</td>
                                </tr>`;
                            });
                            tableBody.innerHTML = tableHTML;
                        }

                        // 3. Kemaskini Data Ketiga-tiga Graf Secara Asing
                        let limitGraphData = dataArray.slice(-8); 
                        let timeLabels = limitGraphData.map(row => row.created_at && row.created_at.includes(' ') ? row.created_at.split(' ')[1] : (row.created_at || ''));

                        // Suntik data baru ke Graf Suhu
                        tempChart.data.labels = timeLabels;
                        tempChart.data.datasets[0].data = limitGraphData.map(row => row.temperature);
                        tempChart.update();

                        // Suntik data baru ke Graf Kelembapan
                        humidChart.data.labels = timeLabels;
                        humidChart.data.datasets[0].data = limitGraphData.map(row => row.humidity);
                        humidChart.update();

                        // Suntik data baru ke Graf Gas
                        gasChart.data.labels = timeLabels;
                        gasChart.data.datasets[0].data = limitGraphData.map(row => row.gas !== undefined ? row.gas : 0);
                        gasChart.update();
                    }
                })
                .catch(error => console.error('Ralat Fetch:', error));
        }

        // Jalankan auto-refresh secara berkala
        updateDashboardData();
        setInterval(updateDashboardData, 5000); 
    </script>
</body>
</html>