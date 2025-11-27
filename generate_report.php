<?php include 'server/server.php'; ?>

<?php

error_reporting(E_ALL);
$state = $_GET['state'] ?? 'all';
$search = $_GET['search'] ?? '';

$query = "SELECT * FROM ratings WHERE 1=1";

if ($state != 'all') {
    $query .= " AND office='" . $conn->real_escape_string($state) . "'";
}

if (!empty($search)) {
    $query .= " AND office LIKE '%" . $conn->real_escape_string($search) . "%'";
}

$result = $conn->query($query);

$resident = array();
while ($row = $result->fetch_assoc()) {
    $resident[] = $row;
}

// Fetch departments for dropdown
$query1 = "SELECT * FROM department ORDER BY `office`";
$result1 = $conn->query($query1);
$office = array();
while ($row = $result1->fetch_assoc()) {
    $office[] = $row;
}

// Calculate overall average rating
$query_avg = "SELECT AVG(rating) AS overallAverage FROM ratings WHERE office = ";
$query_avg .= ($state == 'all') ? "'Office of the Mayor'" : "'" . $conn->real_escape_string($state) . "'";
$result_avg = $conn->query($query_avg);

$overallAverage = 0;
if ($result_avg->num_rows > 0) {
    $row_avg = $result_avg->fetch_assoc();
    $overallAverage = $row_avg['overallAverage'];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <?php include 'templates/header.php'; ?>
    <title>Generate Report - Customer Feedback System</title>
</head>

<body>
    <?php include 'templates/loading_screen.php'; ?>
    <div class="wrapper">
        <!-- Main Header -->
        <?php include 'templates/main-header.php'; ?>
        <!-- End Main Header -->

        <!-- Sidebar -->
        <?php include 'templates/sidebar.php'; ?>
        <!-- End Sidebar -->

        <div class="main-panel">
            <div class="content">
                <div class="panel-header bg-primary-gradient">
                    <div class="page-inner">
                        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
                            <div>
                                <h2 class="text-white fw-bold">Generate Report</h2>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="page-inner">
                    <div class="row mt--2">
                        <div class="col-md-12">

                            <?php if (isset($_SESSION['message'])) : ?>
                                <div class="alert alert-<?php echo $_SESSION['success']; ?> <?= $_SESSION['success'] == 'danger' ? 'bg-danger text-light' : null ?>" role="alert">
                                    <?php echo $_SESSION['message']; ?>
                                </div>
                                <?php unset($_SESSION['message']); ?>
                            <?php endif ?>

                            <div class="card">
                                <div class="card-header">
                                    <div class="card-head-row">
                                        <div class="card-title">Feedback Report</div>

                                        <div class="card-tools d-flex justify-content-end align-items-center">
                                            <!-- Search Form -->
                                            <form method="GET" action="" class="d-flex align-items-center me-2">
                                                <input type="text" name="search" placeholder="Search Department" value="<?= htmlspecialchars($_GET['search'] ?? '') ?>" class="form-control form-control-sm me-2">
                                                <button type="submit" class="btn btn-info btn-border btn-round btn-sm">Search</button>
                                            </form>
                                            <button class="btn btn-info btn-border btn-round btn-sm" onClick="printDiv('printThis')">
                                                <i class="fa fa-print"></i>
                                                Print Report
                                            </button>
                                        </div>

                                    </div>

                                    <div class="card-body m-5" id="printThis">

                                        <div class="text-center">
                                            <h3 class="mb-0">Republic of the Philippines</h3>
                                            <h3 class="mb-0">Province of <?= htmlspecialchars(ucwords($province)) ?></h3>
                                            <h3 class="mb-0">Municipality of <?= htmlspecialchars(ucwords($town)) ?></h3>
                                            <p><i>Mobile No. <?= htmlspecialchars($number) ?></i></p>
                                            <h1 class="fw-bold mb-3">Feedback Report</h1>
                                        </div>
                                        <div class="table-responsive">
                                            <table id="residenttable" class="display table table-striped">
                                                <thead>
                                                    <tr>
                                                        <th scope="col">Office</th>
                                                        <th scope="col">Ratings</th>
                                                        <th scope="col">Comments</th>
                                                        <th scope="col">Date</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php if (!empty($resident)) : ?>
                                                        <?php foreach ($resident as $row) : ?>
                                                            <tr>
                                                                <td><?= htmlspecialchars($row['office']) ?></td>
                                                                <td>
                                                                    <?php if ($_SESSION['role'] == 'administrator' || $_SESSION['role'] == 'superadmin') : ?>
                                                                        <?= htmlspecialchars($row['rating']) ?>
                                                                    <?php else : ?>
                                                                        <?= str_repeat("*", strlen($row['rating'])) ?>
                                                                    <?php endif; ?>
                                                                </td>
                                                                <td>
                                                                    <?php if ($_SESSION['role'] == 'administrator' || $_SESSION['role'] == 'superadmin') : ?>
                                                                        <?= htmlspecialchars($row['comment']) ?>
                                                                    <?php else : ?>
                                                                        <?= str_repeat("*", strlen($row['comment'])) ?>
                                                                    <?php endif; ?>
                                                                </td>
                                                                <td><?= htmlspecialchars($row['date']) ?></td>
                                                            </tr>
                                                        <?php endforeach; ?>
                                                    <?php else : ?>
                                                        <tr>
                                                            <td colspan="5">No residents found.</td>
                                                        </tr>
                                                    <?php endif; ?>
                                                </tbody>
                                                <tfoot>
                                                    <tr>
                                                        <th scope="col">Office</th>
                                                        <th scope="col">Ratings</th>
                                                        <th scope="col">Comments</th>
                                                        <th scope="col">Date</th>
                                                    </tr>
                                                </tfoot>
                                        </div>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Footer -->
                <?php include 'templates/main-footer.php'; ?>
                <!-- End Main Footer -->

            </div>

        </div>
        <?php include 'templates/footer.php'; ?>
        <script>
            function printDiv(divName) {
                var printContents = document.getElementById(divName).innerHTML;
                var originalContents = document.body.innerHTML;

                document.body.innerHTML = printContents;

                window.print();

                document.body.innerHTML = originalContents;
            }
        </script>
</body>

</html>