<?php

include 'db_connection.php';

$sql = "
    SELECT *
    FROM sensor_data
    ORDER BY id DESC
    LIMIT 10
";

$result = mysqli_query($conn, $sql);

?>

<div class="table-responsive">

    <table class="table table-striped table-bordered">

        <thead>
            <tr>
                <th>ID</th>
                <th>Temperature</th>
                <th>Humidity</th>
                <th>Gas</th>
                <th>Date</th>
            </tr>
        </thead>

        <tbody>

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['temperature']; ?></td>
                    <td><?php echo $row['humidity']; ?></td>
                    <td><?php echo $row['gas']; ?></td>
                    <td><?php echo $row['created_at']; ?></td>
                </tr>

            <?php } ?>

        </tbody>

    </table>

</div>