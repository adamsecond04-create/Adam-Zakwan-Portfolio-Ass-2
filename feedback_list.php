<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback List - Smart Monitoring System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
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
                    <li class="nav-item"><a class="nav-link fw-semibold mx-1 text-white-50" href="index.php"><i class="bi bi-speedometer2 me-1"></i> Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link fw-semibold mx-1 text-white-50" href="submit_feedback.php"><i class="bi bi-chat-square-text me-1"></i> Submit Feedback</a></li>
                    <li class="nav-item"><a class="nav-link active fw-semibold mx-1" href="feedback_list.php"><i class="bi bi-list-stars me-1"></i> Feedback List</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <div class="mb-4 p-4 bg-ocean-panel border border-info rounded-3 shadow-sm" style="border-left: 5px solid #0077b6 !important;">
            <h2 class="fw-bold" style="color: #023e8a !important;">Submitted Feedbacks & Requests</h2>
            <p class="text-dark-50 mb-0 fw-medium">Senarai penuh aduan dan cadangan sistem daripada pengguna .</p>
        </div>

        <div class="row">
            <?php
            include 'db_connection.php';
            
            $sql = "SELECT * FROM feedback ORDER BY id DESC";
            $result = mysqli_query($conn, $sql);

            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    
                    $badge_color = "bg-secondary";
                    if ($row['category'] == 'Complaint') $badge_color = "bg-danger";
                    if ($row['category'] == 'Suggestion') $badge_color = "bg-primary";
                    if ($row['category'] == 'Inquiry') $badge_color = "bg-info text-dark";

                    ?>
                    <div class="col-md-6 mb-4">
                        <div class="card h-100 border-0 shadow-sm rounded-3 bg-ocean-panel">
                            <div class="card-body p-4 d-flex flex-column justify-content-between">
                                <div>
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="badge <?php echo $badge_color; ?> px-3 py-2 rounded-pill fw-semibold">
                                            <?php echo $row['category']; ?>
                                        </span>
                                        <small class="text-dark fw-bold"><i class="bi bi-calendar3 me-1"></i> <?php echo $row['created_at']; ?></small>
                                    </div>
                                    <h5 class="fw-bold text-dark mb-1"><?php echo htmlspecialchars($row['name']); ?></h5>
                                    <p class="text-secondary small mb-3 fw-medium"><i class="bi bi-envelope me-1"></i> <?php echo htmlspecialchars($row['email']); ?></p>
                                    <p class="text-dark" style="white-space: pre-line; font-weight: 500;"><?php echo htmlspecialchars($row['message']); ?></p>
                                </div>

                                <?php if (!empty($row['image'])): ?>
                                    <div class="mt-3">
                                        <p class="small text-dark fw-bold mb-1"><i class="bi bi-image me-1"></i> Attachment Evidence:</p>
                                        <img src="uploads/<?php echo $row['image']; ?>" class="img-fluid rounded border border-info-subtle shadow-sm" style="max-height: 350px; width: 100%; object-fit: contain; background-color: rgba(0,0,0,0.02);" alt="Evidence">
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo '<div class="col-12"><div class="alert alert-info text-center p-4 shadow-sm border border-info bg-ocean-panel text-dark fw-bold"><i class="bi bi-folder-x fs-1 d-block mb-2"></i> Tiada sebarang maklum balas dijumpai di dalam pangkalan data.</div></div>';
            }
            ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>