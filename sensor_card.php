<?php
include 'get_latest_data.php';
?>

<div class="row">
    <div class="col-md-4 mb-3">
        <div class="card h-100 shadow-sm border-start border-danger border-3">
            <div class="card-body text-center">
                <h6 class="text-muted fw-bold text-uppercase">
                    🌡️ Temperature
                </h6>
                <h2 class="text-danger display-6 fw-bold my-2">
                    <?php echo isset($temperature) ? $temperature : '0.00'; ?> °C
                </h2>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card h-100 shadow-sm border-start border-primary border-3">
            <div class="card-body text-center">
                <h6 class="text-muted fw-bold text-uppercase">
                    💧 Humidity
                </h6>
                <h2 class="text-primary display-6 fw-bold my-2">
                    <?php echo isset($humidity) ? $humidity : '0.00'; ?> %
                </h2>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card h-100 shadow-sm border-start border-warning border-3">
            <div class="card-body text-center">
                <h6 class="text-muted fw-bold text-uppercase">
                    🔥 Gas Level
                </h6>
                <h2 class="text-warning display-6 fw-bold my-2">
                    <?php echo isset($gas) ? $gas : '0.00'; ?>
                </h2>
            </div>
        </div>
    </div>
</div>