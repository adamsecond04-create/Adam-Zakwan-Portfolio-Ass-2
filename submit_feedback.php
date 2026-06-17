<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Feedback - Smart Monitoring System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- CUSTOM CSS TEMA BIRU LAUT (BEBAS PUTIH) -->
    <style>
        body {
            background-color: #bde0fe !important;
        }
        .bg-ocean-panel {
            background-color: #e0f2fe !important;
        }
        .bg-sea-dark {
            background-color: #03045e !important;
        }
        .bg-sea-main {
            background-color: #0077b6 !important;
        }
        .nav-link:hover {
            color: #caf0f8 !important;
        }
        /* Tukar warna background input box supaya tak putih melepak */
        .form-control, .form-select {
            background-color: #f0f8ff !important;
            border: 1px solid #a3c1ad !important;
            color: #03045e !important;
        }
        .form-control:focus, .form-select:focus {
            background-color: #e6f2ff !important;
            border-color: #0077b6 !important;
            box-shadow: 0 0 0 0.25rem rgba(0, 119, 182, 0.25) !important;
        }
    </style>
</head>
<body>

    <!-- NAVIGATION BAR -->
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
                    <li class="nav-item"><a class="nav-link fw-semibold mx-1 text-white-50" href="index.php"><i class="bi bi-speedometer2 me-1"></i> Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link active fw-semibold mx-1" href="submit_feedback.php"><i class="bi bi-chat-square-text me-1"></i> Submit Feedback</a></li>
                    <li class="nav-item"><a class="nav-link fw-semibold mx-1 text-white-50" href="feedback_list.php"><i class="bi bi-list-stars me-1"></i> Feedback List</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-5" style="max-width: 700px;">
        
        <?php if (isset($_GET['status'])): ?>
            <?php if ($_GET['status'] == 'success'): ?>
                <div class="alert alert-success alert-dismissible fade show shadow-sm border border-success" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> <strong>Berjaya!</strong> Maklum balas telah dihantar.
                    <button type="button" class="btn-close" data-bs-alert="dismiss"></button>
                </div>
            <?php elseif ($_GET['status'] == 'error'): ?>
                <div class="alert alert-danger alert-dismissible fade show shadow-sm border border-danger" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> <strong>Ralat!</strong> Gagal dihantar atau format gambar salah.
                    <button type="button" class="btn-close" data-bs-alert="dismiss"></button>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <div class="card border-0 shadow-sm rounded-3 bg-ocean-panel">
            <div class="card-header bg-sea-main text-white p-3">
                <h4 class="mb-0 fw-bold"><i class="bi bi-chat-left-text-fill me-2"></i>Submit System Feedback</h4>
            </div>
            <div class="card-body p-4">
                <form action="process_feedback.php" method="POST" enctype="multipart/form-data">
                    
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold text-dark">Nama Penuh</label>
                        <input type="text" class="form-control" id="name" name="name" required placeholder="Masukkan nama">
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold text-dark">Alamat Emel</label>
                        <input type="email" class="form-control" id="email" name="email" required placeholder="contoh@email.com">
                    </div>

                    <div class="mb-3">
                        <label for="category" class="form-label fw-semibold text-dark">Kategori Maklum Balas</label>
                        <select class="form-select" id="category" name="category" required>
                            <option value="" selected disabled>-- Pilih Kategori --</option>
                            <option value="Complaint">Aduan Ringkas (Complaint)</option>
                            <option value="Suggestion">Cadangan Penambahbaikan (Suggestion)</option>
                            <option value="Inquiry">Pertanyaan Am (Inquiry)</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="message" class="form-label fw-semibold text-dark">Mesej / Deskripsi</label>
                        <textarea class="form-control" id="message" name="message" rows="4" required placeholder="Tulis aduan di sini..."></textarea>
                    </div>

                    <div class="mb-4">
                        <label for="image" class="form-label fw-semibold text-dark">Muat Naik Gambar Evidens (Opsional)</label>
                        <input class="form-control" type="file" id="image" name="image" accept="image/*">
                        <div class="form-text text-dark-50 fw-medium">Format diterima: JPG, JPEG, PNG sahaja.</div>
                    </div>

                    <!-- NOTIS PRIVASI DATA (UNTUK MARKAH ETIKA & INTEGRITI DATA CLO3) -->
                    <div class="mb-4 p-3 rounded-2 border border-info-subtle bg-light shadow-sm">
                        <p class="text-muted small m-0" style="line-height: 1.5;">
                            <i class="bi bi-shield-lock-fill text-primary me-1"></i> 
                            <strong>Notis Privasi:</strong> Pihak pengurusan sistem komited dalam melindungi data peribadi anda. Segala maklumat (Nama & Emel) yang dihantar menerusi borang ini akan disimpan secara selamat dalam pangkalan data dan hanya digunakan bagi tujuan rekod penambahbaikan serta penyelenggaraan sistem keselamatan dapur sahaja.
                        </p>
                    </div>

                    <div class="d-grid">
                        <button type="submit" name="submit" class="btn btn-primary fw-bold btn-lg shadow-sm bg-sea-dark border-0">
                            <i class="bi bi-send-fill me-2"></i> Hantar Maklum Balas
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>