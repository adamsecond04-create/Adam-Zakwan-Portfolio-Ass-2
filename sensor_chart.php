<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sensor Charts (Real-Time)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-light">

<div class="container my-5">
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card p-3 shadow-sm">
                <canvas id="temperatureChart"></canvas>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card p-3 shadow-sm">
                <canvas id="humidityChart"></canvas>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card p-3 shadow-sm">
                <canvas id="gasChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script>
    // Sediakan pembolehubah global untuk menyimpan instance Chart
    let tempChart, humChart, gChart;

    // Fungsi untuk membina graf kosong pada permulaan (First load)
    function initCharts() {
        const ctxTemp = document.getElementById('temperatureChart').getContext('2d');
        const ctxHum = document.getElementById('humidityChart').getContext('2d');
        const ctxGas = document.getElementById('gasChart').getContext('2d');

        tempChart = new Chart(ctxTemp, {
            type: 'line',
            data: { labels: [], datasets: [{ label: 'Temperature (°C)', data: [], borderColor: '#dc3545', backgroundColor: '#dc35451A', fill: true, tension: 0.3 }] },
            options: { responsive: true }
        });

        humChart = new Chart(ctxHum, {
            type: 'line',
            data: { labels: [], datasets: [{ label: 'Humidity (%)', data: [], borderColor: '#0d6efd', backgroundColor: '#0d6efd1A', fill: true, tension: 0.3 }] },
            options: { responsive: true }
        });

        gChart = new Chart(ctxGas, {
            type: 'line',
            data: { labels: [], datasets: [{ label: 'Gas Level', data: [], borderColor: '#fd7e14', backgroundColor: '#fd7e141A', fill: true, tension: 0.3 }] },
            options: { responsive: true }
        });
    }

    // Fungsi utama menggunakan JavaScript Fetch untuk ambil data secara dynamic dari PHP
    function updateChartsData() {
        fetch('get_chart_data.php')
            .then(response => response.json())
            .then(data => {
                // Masukkan data baru ke dalam graf Temperature
                tempChart.data.labels = data.labels;
                tempChart.data.datasets[0].data = data.temperature;
                tempChart.update();

                // Masukkan data baru ke dalam graf Humidity
                humChart.data.labels = data.labels;
                humChart.data.datasets[0].data = data.humidity;
                humChart.update();

                // Masukkan data baru ke dalam graf Gas
                gChart.data.labels = data.labels;
                gChart.data.datasets[0].data = data.gas;
                gChart.update();
                
                console.log("Data graf dikemaskini pada: " + new Date().toLocaleTimeString());
            })
            .catch(error => console.error('Ralat ketika menarik data:', error));
    }

    // Jalankan sistem pembinaan graf sewaktu page dibuka
    initCharts();
    
    // Tarik data buat kali pertama
    updateChartsData();

    // Setkan masa AUTO REFRESH setiap 5000 milisaat (5 saat) - Memenuhi kriteria < 10 saat!
    setInterval(updateChartsData, 5000);
</script>

</body>
</html>