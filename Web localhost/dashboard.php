<?php
require_once 'koneksi.php';


// Query to get the latest PIR sensor data
$query = "SELECT * FROM pir ORDER BY timestamp ASC";
$result = $conn->query($query);


// Calculate total records
$totalRecords = $result->num_rows;


// Get unique PIR values and their counts
$pirStatsQuery = "SELECT pir, COUNT(*) as count FROM pir GROUP BY pir";
$pirStats = $conn->query($pirStatsQuery);


// Function to get movement status
function getMovementStatus($pirValue) {
    return $pirValue == '1' ?
        '<span class="badge bg-success">Ada Pergerakan</span>' :
        '<span class="badge bg-secondary">Tidak Ada Pergerakan</span>';
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PIR Sensor Dashboard</title>
    <!-- Google Fonts - Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.7.0/chart.min.js"></script>
</head>
<body>
    <div class="container">
        <h1>PIR Sensor Dashboard</h1>


        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card stats-card">
                    <div class="card-body d-flex align-items-center justify-content-center">
                        <div class="text-center">
                            <h5 class="card-title mb-3">Group Name</h5>
                            <p class="total-records mb-0">Group 2</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stats-card">
                    <div class="card-body d-flex align-items-center justify-content-center">
                        <div class="text-center">
                            <h5 class="card-title mb-3">Project Name</h5>
                            <p class="total-records mb-0">Otomatisasi Scarecrow</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stats-card">
                    <div class="card-body d-flex align-items-center justify-content-center">
                        <div class="text-center">
                            <h5 class="card-title mb-3">Collected Data</h5>
                            <p class="total-records mb-0"><?php echo $totalRecords; ?></p>
                            <p class="text-muted">Sensor Reading</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
       
        <!-- Recent Readings Table -->
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Recent Readings</h5>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>PIR Value</th>
                                <th>Status</th>
                                <th>Timestamp</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo $row['pir']; ?></td>
                                <td><?php echo getMovementStatus($row['pir']); ?></td>
                                <td><?php echo $row['timestamp']; ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>