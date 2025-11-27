<?php include 'server/server.php' ?>
<?php
error_reporting(E_ALL);
$state = $_GET['state'] ?? 'all';

if ($state == 'mayor') {
    $query = "SELECT * FROM ratings WHERE office='Office of the Mayor'";
    $result = $conn->query($query);
} elseif ($state == 'treasurer') {
    $query = "SELECT * FROM ratings WHERE office='Office of the Treasurer'";
    $result = $conn->query($query);
} elseif ($state == 'accountant') {
    $query = "SELECT * FROM ratings WHERE office='Office of the Accountant'";
    $result = $conn->query($query);
} elseif ($state == 'mswd') {
    $query = "SELECT * FROM ratings WHERE office='Office of the MSWD'";
    $result = $conn->query($query);
} elseif ($state == 'budget') {
    $query = "SELECT * FROM ratings WHERE office='Office of the Budget Officer'";
    $result = $conn->query($query);
} elseif ($state == 'mpdc') {
    $query = "SELECT * FROM ratings WHERE office='Office of the MPDC'";
    $result = $conn->query($query);
} elseif ($state == 'engineer') {
    $query = "SELECT * FROM ratings WHERE office='Office of the Municipal Engineer'";
    $result = $conn->query($query);
} elseif ($state == 'assessor') {
    $query = "SELECT * FROM ratings WHERE office='Office of the Municipal Assessor'";
    $result = $conn->query($query);
} elseif ($state == 'registrar') {
    $query = "SELECT * FROM ratings WHERE office='Office of the Municipal Civil Registrar'";
    $result = $conn->query($query);
} elseif ($state == 'ldrrmo') {
    $query = "SELECT * FROM ratings WHERE office='Office of the Local Disaster Risk Reduction Management Officer'";
    $result = $conn->query($query);
} elseif ($state == 'menro') {
    $query = "SELECT * FROM ratings WHERE office='Office of the Municipal Environment and Natural Resources Officer'";
    $result = $conn->query($query);
} elseif ($state == 'agriculturist') {
    $query = "SELECT * FROM ratings WHERE office='Office of the Municipal Agriculturist'";
    $result = $conn->query($query);
} elseif ($state == 'gso') {
    $query = "SELECT * FROM ratings WHERE office='Office of the Municipal General Services Officer'";
    $result = $conn->query($query);
} elseif ($state == 'mho') {
    $query = "SELECT * FROM ratings WHERE office='Office of the Municipal Health Officer'";
    $result = $conn->query($query);
} else {
    $query = "SELECT * FROM ratings";
    $result = $conn->query($query);
}

$resident = array();
while ($row = $result->fetch_assoc()) {
    $resident[] = $row;
}

$query1 = "SELECT * FROM department ORDER BY `office`";
$result1 = $conn->query($query1);
$office = array();
while ($row = $result1->fetch_assoc()) {
    $office[] = $row;
}

$query_avg = "SELECT AVG(rating) AS overallAverage FROM ratings WHERE office = ";
$query_avg .= ($state == 'all') ? "'Office of the Mayor'" : "'" . $state . "'";
$result_avg = $conn->query($query_avg);

$overallAverage = 0;
if ($result_avg->num_rows > 0) {
    $row_avg = $result_avg->fetch_assoc();
    $overallAverage = $row_avg['overallAverage'];
}
?>

<?php
$state = $_GET['state'];
if ($state == 'budget') {
    $query2 = "SELECT * FROM ratings where office ='Office of the Budget Officer' ORDER BY rating";
    $result2 = $conn->query($query2);

    $totalSum = 0;
    $totalEntries = $result2->num_rows;

    while ($row = $result2->fetch_assoc()) {
        $totalSum += $row['rating'];
    }

    if ($totalEntries > 0) {
        $overallAverage = $totalSum / $totalEntries;
    } else {
        $overallAverage = 0; // To avoid division by zero error
    }
} elseif ($state == 'mayor') {
    $query3 = "select * from ratings where office = 'Office of the Mayor' order by rating";
    $result3 = $conn->query($query3);
    $totalSum = 0;
    $totalEntries = $result3->num_rows;

    while ($row = $result3->fetch_assoc()) {
        $totalSum += $row['rating'];
    }

    if ($totalEntries > 0) {
        $overallAverage = $totalSum / $totalEntries;
    } else {
        $overallAverage = 0; // To avoid division by zero error
    }
} elseif ($state == 'treasurer') {
    $query4 = "select * from ratings where office = 'Office of the Treasurer' order by rating";
    $result4 = $conn->query($query4);
    $totalSum = 0;
    $totalEntries = $result4->num_rows;

    while ($row = $result4->fetch_assoc()) {
        $totalSum += $row['rating'];
    }

    if ($totalEntries > 0) {
        $overallAverage = $totalSum / $totalEntries;
    } else {
        $overallAverage = 0; // To avoid division by zero error
    }
} elseif ($state == 'accountant') {
    $query5 = "select * from ratings where office = 'Office of the Accountant' order by rating";
    $result5 = $conn->query($query5);
    $totalSum = 0;
    $totalEntries = $result5->num_rows;

    while ($row = $result5->fetch_assoc()) {
        $totalSum += $row['rating'];
    }

    if ($totalEntries > 0) {
        $overallAverage = $totalSum / $totalEntries;
    } else {
        $overallAverage = 0; // To avoid division by zero error
    }
} elseif ($state == 'mswd') {
    $query6 = "select * from ratings where office = 'Office of the MSWD' order by rating";
    $result6 = $conn->query($query6);
    $totalSum = 0;
    $totalEntries = $result6->num_rows;

    while ($row = $result6->fetch_assoc()) {
        $totalSum += $row['rating'];
    }

    if ($totalEntries > 0) {
        $overallAverage = $totalSum / $totalEntries;
    } else {
        $overallAverage = 0; // To avoid division by zero error
    }
} elseif ($state == 'mpdc') {
    $query7 = "SELECT * FROM ratings WHERE office='Office of the MPDC' ORDER BY rating";
    $result7 = $conn->query($query7);

    $totalSum = 0;
    $totalEntries = $result7->num_rows;

    while ($row = $result7->fetch_assoc()) {
        $totalSum += $row['rating'];
    }

    if ($totalEntries > 0) {
        $overallAverage = $totalSum / $totalEntries;
    } else {
        $overallAverage = 0; // To avoid division by zero error
    }
} elseif ($state == 'engineer') {
    $query8 = "SELECT * FROM ratings WHERE office='Office of the Municipal Engineer' ORDER BY rating";
    $result8 = $conn->query($query8);

    $totalSum = 0;
    $totalEntries = $result8->num_rows;

    while ($row = $result8->fetch_assoc()) {
        $totalSum += $row['rating'];
    }

    if ($totalEntries > 0) {
        $overallAverage = $totalSum / $totalEntries;
    } else {
        $overallAverage = 0; // To avoid division by zero error
    }
} elseif ($state == 'assessor') {
    $query9 = "SELECT * FROM ratings WHERE office='Office of the Municipal Assessor' ORDER BY rating";
    $result9 = $conn->query($query9);

    $totalSum = 0;
    $totalEntries = $result9->num_rows;

    while ($row = $result9->fetch_assoc()) {
        $totalSum += $row['rating'];
    }

    if ($totalEntries > 0) {
        $overallAverage = $totalSum / $totalEntries;
    } else {
        $overallAverage = 0; // To avoid division by zero error
    }
} elseif ($state == 'registrar') {
    $query10 = "SELECT * FROM ratings WHERE office='Office of the Municipal Civil Registrar' ORDER BY rating";
    $result10 = $conn->query($query10);

    $totalSum = 0;
    $totalEntries = $result10->num_rows;

    while ($row = $result10->fetch_assoc()) {
        $totalSum += $row['rating'];
    }

    if ($totalEntries > 0) {
        $overallAverage = $totalSum / $totalEntries;
    } else {
        $overallAverage = 0; // To avoid division by zero error
    }
} elseif ($state == 'ldrrmo') {
    $query11 = "SELECT * FROM ratings WHERE office='Office of the Local Disaster Risk Reduction Management Officer' ORDER BY rating";
    $result11 = $conn->query($query11);

    $totalSum = 0;
    $totalEntries = $result11->num_rows;

    while ($row = $result11->fetch_assoc()) {
        $totalSum += $row['rating'];
    }

    if ($totalEntries > 0) {
        $overallAverage = $totalSum / $totalEntries;
    } else {
        $overallAverage = 0; // To avoid division by zero error
    }
} elseif ($state == 'menro') {
    $query12 = "SELECT * FROM ratings WHERE office='Office of the Municipal Environment and Natural Resources Officer' ORDER BY rating";
    $result12 = $conn->query($query12);

    $totalSum = 0;
    $totalEntries = $result12->num_rows;

    while ($row = $result12->fetch_assoc()) {
        $totalSum += $row['rating'];
    }

    if ($totalEntries > 0) {
        $overallAverage = $totalSum / $totalEntries;
    } else {
        $overallAverage = 0; // To avoid division by zero error
    }
} elseif ($state == 'agriculturist') {
    $query13 = "SELECT * FROM ratings WHERE office='Office of the Municipal Agriculturist' ORDER BY rating";
    $result13 = $conn->query($query13);

    $totalSum = 0;
    $totalEntries = $result13->num_rows;

    while ($row = $result13->fetch_assoc()) {
        $totalSum += $row['rating'];
    }

    if ($totalEntries > 0) {
        $overallAverage = $totalSum / $totalEntries;
    } else {
        $overallAverage = 0; // To avoid division by zero error
    }
} elseif ($state == 'gso') {
    $query14 = "SELECT * FROM ratings WHERE office='Office of the Municipal General Services Officer' ORDER BY rating";
    $result14 = $conn->query($query14);

    $totalSum = 0;
    $totalEntries = $result14->num_rows;

    while ($row = $result14->fetch_assoc()) {
        $totalSum += $row['rating'];
    }

    if ($totalEntries > 0) {
        $overallAverage = $totalSum / $totalEntries;
    } else {
        $overallAverage = 0; // To avoid division by zero error
    }
} elseif ($state == 'mho') {
    $query15 = "SELECT * FROM ratings WHERE office='Office of the Municipal Health Officer' ORDER BY rating";
    $result15 = $conn->query($query15);

    $totalSum = 0;
    $totalEntries = $result15->num_rows;

    while ($row = $result15->fetch_assoc()) {
        $totalSum += $row['rating'];
    }

    if ($totalEntries > 0) {
        $overallAverage = $totalSum / $totalEntries;
    } else {
        $overallAverage = 0; // To avoid division by zero error
    }
}
?>
<?php

// Assuming $offices is an array containing the office names and details
$offices = [
    ['office' => 'Office of the Mayor'],
    ['office' => 'Office of the Treasurer'],
    ['office' => 'Office of the Accountant'],
    ['office' => 'Office of the MSWD'],
    ['office' => 'Office of the Budget Officer'],
    ['office' => 'Office of the MPDC'],
    ['office' => 'Office of the Municipal Engineer'],
    ['office' => 'Office of the Municipal Assessor'],
    ['office' => 'Office of the Municipal Civil Registrar'],
    ['office' => 'Office of the Local Disaster Risk Reduction Management Officer'],
    ['office' => 'Office of the Municipal Environment and Natural Resources Officer'],
    ['office' => 'Office of the Municipal Agriculturist'],
    ['office' => 'Office of the Municipal General Services Officer'],
    ['office' => 'Office of the Municipal Health Officer']
];

$user_offices = [];

if (isset($_SESSION['username']) && isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'staff') {
        $user_offices = $offices;
    } else {
        foreach ($offices as $office) {
            if ($_SESSION['username'] == 'mayor' && $office['office'] == 'Office of the Mayor') {
                $user_offices[] = $office;
            } elseif ($_SESSION['username'] == 'treasurer' && $office['office'] == 'Office of the Treasurer') {
                $user_offices[] = $office;
            } elseif ($_SESSION['username'] == 'accountant' && $office['office'] == 'Office of the Accountant') {
                $user_offices[] = $office;
            } elseif ($_SESSION['username'] == 'mswd' && $office['office'] == 'Office of the MSWD') {
                $user_offices[] = $office;
            } elseif ($_SESSION['username'] == 'budget' && $office['office'] == 'Office of the Budget Officer') {
                $user_offices[] = $office;
            } elseif ($_SESSION['username'] == 'mpdc' && $office['office'] == 'Office of the MPDC') {
                $user_offices[] = $office;
            }
            // Add other office conditions here based on username
            // Example:
            // elseif ($_SESSION['username'] == 'engineer' && $office['office'] == 'Office of the Municipal Engineer') {
            //     $user_offices[] = $office;
            // }
        }
    }
}
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <?php include 'templates/header.php' ?>
    <title>Offices - Customer Feedback System</title>

    <style>
        .table th,
        .table td {
            text-align: center;
            vertical-align: middle;
        }

        .table th {
            width: 16.66%;
        }
    </style>
</head>

<body>
    <?php include 'templates/loading_screen.php' ?>
    <div class="wrapper">
        <!-- Main Header -->
        <?php include 'templates/main-header.php' ?>
        <!-- End Main Header -->

        <!-- Sidebar -->
        <?php include 'templates/sidebar.php' ?>
        <!-- End Sidebar -->

        <div class="main-panel">
            <div class="content">
                <div class="panel-header bg-primary-gradient">
                    <div class="page-inner">
                        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
                            <div>
                                <h2 class="text-white fw-bold">
                                    <?php if ($state == 'treasurer') {
                                        echo 'Office of the Treasurer';
                                    } elseif ($state == 'accountant') {
                                        echo 'Office of the Accountant';
                                    } elseif ($state == 'mswd') {
                                        echo 'Office of MSWD';
                                    } elseif ($state == 'budget') {
                                        echo 'Office of the Budget Office';
                                    } elseif ($state == 'mpdc') {
                                        echo 'Office of the MPDC';
                                    } elseif ($state == 'engineer') {
                                        echo 'Office of the Municipal Engineer';
                                    } elseif ($state == 'assessor') {
                                        echo 'Office of the Municipal Assessor';
                                    } elseif ($state == 'registrar') {
                                        echo 'Office of the Municipal Civil Registrar';
                                    } elseif ($state == 'ldrrmo') {
                                        echo 'Office of the Local Disaster Risk Reduction Management Officer';
                                    } elseif ($state == 'menro') {
                                        echo 'Office of the Municipal Environment and Natural Resources Officer';
                                    } elseif ($state == 'agriculturist') {
                                        echo 'Office of the Municipal Agriculturist';
                                    } elseif ($state == 'gso') {
                                        echo 'Office of the Municipal General Services Officer';
                                    } elseif ($state == 'mho') {
                                        echo 'Office of the Municipal Health Officer';
                                    } else {
                                        echo 'Office of the Mayor';
                                    } ?>
                                </h2>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="page-inner">
                    <?php if (isset($_SESSION['message'])) : ?>
                        <div class="alert alert-<?php echo $_SESSION['success']; ?> <?= $_SESSION['success'] == 'danger' ? 'bg-danger text-light' : null ?>" role="alert">
                            <?php echo $_SESSION['message']; ?>
                        </div>
                        <?php unset($_SESSION['message']); ?>
                    <?php endif ?>
                    <?php if ($state == 'voters' && isset($_SESSION['role']) && isset($_SESSION['role']) == 'administrator') : ?>
                        <div class="row mt--2">
                            <div class="col">
                                <div class="card card-stats card-success card-round">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-3">
                                                <div class="icon-big text-center">
                                                    <i class="flaticon-users"></i>
                                                </div>
                                            </div>
                                            <div class="col-3 col-stats">
                                            </div>
                                            <div class="col-6 col-stats">
                                                <div class="numbers">
                                                    <p class="card-category">Ratings and Comments</p>
                                                    <h4 class="card-title">
                                                        <?= number_format(count($resident)) ?>
                                                    </h4>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        <?php endif ?>
                        <div class="row mt--2">
                            <div class="col-md-<?= $state != 'voters' ? '9' : '12' ?>">
                                <div class="card">
                                    <div class="card-header">
                                        <div class="card-head-row">
                                            <div class="card-title">
                                                <?php
                                                if ($state == 'mayor') {
                                                    echo 'Ratings and Comments';
                                                } elseif ($state == 'accountant') {
                                                    echo 'Ratings and Comments';
                                                } elseif ($state == 'treasurer') {
                                                    echo 'Ratings and Comments';
                                                } elseif ($state == 'mswd') {
                                                    echo 'Ratings and Comments';
                                                }  elseif ($state == 'mpdc') {
                                                    echo 'Ratings and Comments';
                                                } elseif ($state == 'menro') {
                                                    echo 'Ratings and Comments';
                                                } elseif ($state == 'ldrrmo') {
                                                    echo 'Ratings and Comments';
                                                } elseif ($state == 'mho') {
                                                    echo 'Ratings and Comments';
                                                }  elseif ($state == 'assessor') {
                                                    echo 'Ratings and Comments';
                                                } elseif ($state == 'agriculturist') {
                                                    echo 'Ratings and Comments';
                                                }  elseif ($state == 'gso') {
                                                    echo 'Ratings and Comments';
                                                }  elseif ($state == 'registrar') {
                                                    echo 'Ratings and Comments';
                                                }     else {
                                                    echo 'Ratings and Comments';
                                                }
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-1">
                                            <?php if (isset($_SESSION['username']) && $_SESSION['role'] == 'staff') : ?>
                                                <a href="#add" data-toggle="modal" class="btn btn-info btn-border btn-round btn-sm">
                                                    <i class="fa fa-plus"></i>
                                                    Add Ratings
                                                </a><?php endif; ?>
                                        </div>
                                        <?php if ($_SESSION['role'] == 'administrator' || $_SESSION['role'] == 'superadmin') : ?>
                                        <div class="col-6">
                                        <a href="generate_report.php" class="btn btn-info btn-border btn-round btn-sm">
                                                    <i class="fa fa-folder"></i>
                                                    Generate report
                                                </a>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="card-body m-5" id="printThis">
                                        <div class="text-center">
                                            <h3 class="mb-0">Republic of the Philippines</h3>
                                            <h3 class="mb-0">Province of <?= htmlspecialchars(ucwords($province)) ?>
                                            </h3>
                                            <h3 class="mb-0">Municipality of <?= htmlspecialchars(ucwords($town)) ?>
                                            </h3>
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
                        <?php if ($state != 'voters') : ?>
                            <div class="col-md-3">
                                <div class="card card-stats card-<?php
                                                                    if ($state == 'mayor') {
                                                                        echo 'primary';
                                                                    } elseif ($state == 'treasurer') {
                                                                        echo 'primary';
                                                                    } elseif ($state == 'accountant') {
                                                                        echo 'primary';
                                                                    } elseif ($state == 'mswd') {
                                                                        echo 'primary';
                                                                    } elseif ($state == 'budget') {
                                                                        echo 'primary';
                                                                    }elseif ($state == 'mpdc') {
                                                                        echo 'primary';
                                                                    }elseif ($state == 'menro') {
                                                                        echo 'primary';
                                                                    }elseif ($state == 'ldrrmo') {
                                                                        echo 'primary';
                                                                    }elseif ($state == 'mho') {
                                                                        echo 'primary';
                                                                    }elseif ($state == 'agriculturist') {
                                                                        echo 'primary';
                                                                    }elseif ($state == 'gso') {
                                                                        echo 'primary';
                                                                    }elseif ($state == 'registrar') {
                                                                        echo 'primary';
                                                                    } else {
                                                                        echo 'primary';
                                                                    } ?> card-round">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-3">
                                                <div class="icon-big text-center">
                                                    <?php
                                                    if ($state == 'mayor') {
                                                        echo '<i class="	fa fa-star"></i>';
                                                    } elseif ($state == 'treasurer') {
                                                        echo ' <i class="	fa fa-star"></i>';
                                                    } elseif ($state == 'accountant') {
                                                        echo ' <i class="	fa fa-star"></i>';
                                                    } elseif ($state == 'menro') {
                                                        echo ' <i class="	fa fa-star"></i>';
                                                    }else {
                                                        echo '<i class="	fa fa-star"></i>';
                                                    }
                                                    ?>
                                                </div>
                                            </div>
                                            <div class="col-4 col-stats">
                                            </div>
                                            <div class="col-5 col-stats">
                                                <div class="numbers">
                                                    <p class="card-category">
                                                        <?php
                                                        if ($state == 'mayor') {
                                                            echo 'Ratings ';
                                                        } elseif ($state == 'treasurer') {
                                                            echo 'Ratings ';
                                                        } elseif ($state == 'accountant') {
                                                            echo 'Ratings';
                                                        } elseif ($state == 'budget') {
                                                            echo 'Ratings';
                                                        }elseif ($state == 'menro') {
                                                            echo 'Ratings';
                                                        } elseif ($state == 'gso') {
                                                            echo 'Ratings';
                                                        }elseif ($state == 'agriculturist') {
                                                            echo 'Ratings';
                                                        }  else {
                                                            echo 'Ratings';
                                                        }
                                                        ?>
                                                    </p>
                                                    <h4 class="card-title">
                                                        <?= $overallAverage ?>
                                                    </h4>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif ?>
                </div>
            </div>
        </div>
        <div class="modal fade" id="add" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">New Ratings and Comments Form</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form method="POST" action="model/save_ratings1.php" enctype="multipart/form-data">
                            <input type="hidden" name="size" value="1000000">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="office">Office</label>
                                        <select class="form-control" id="office" name="office" required>
                                            <option disabled selected>Select Office</option>
                                            <?php foreach ($user_offices as $row) : ?>
                                                <option value="<?= htmlspecialchars($row['office']) ?>">
                                                    <?= htmlspecialchars($row['office']) ?>
                                                </option>
                                            <?php endforeach ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Overall Rating: <span id="overallRating"></span></label>
                                <input type="hidden" name="rating" id="overallRatingInput">
                            </div>

                            <div class="form-group">
                                <label>Instructions: For SQD 1-8, please select the number that corresponds to
                                    your
                                    answer:</label>
                            </div>
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th></th>
                                        <th>Strongly Disagree<br><span style='font-size:50px;'>&#128542;</span>
                                        </th>
                                        <th>Disagree<br><span style='font-size:50px;'>&#129402;</span></th>
                                        <th>Neither Agree nor Disagree<br> <span style='font-size:50px;'>&#128528;</span></th>
                                        <th>Agree <br><span style='font-size:50px;'>&#128578;</span></th>
                                        <th>Strongly Agree <br><span style='font-size:50px;'>&#128512;</span>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><strong>SQD1.</strong> spent an acceptable amount of time to
                                            complete my
                                            transaction
                                            (Responsiveness)</td>
                                        <td><input type="radio" name="SQD1" value="1" required></td>
                                        <td><input type="radio" name="SQD1" value="2"></td>
                                        <td><input type="radio" name="SQD1" value="3"></td>
                                        <td><input type="radio" name="SQD1" value="4"></td>
                                        <td><input type="radio" name="SQD1" value="5"></td>
                                    </tr>
                                    <tr>
                                        <td>S<strong>SQD2.</strong> The office accurately informed and followed
                                            the
                                            transaction’s
                                            requirements and steps (Reliability)</td>
                                        <td><input type="radio" name="SQD2" value="1" required></td>
                                        <td><input type="radio" name="SQD2" value="2"></td>
                                        <td><input type="radio" name="SQD2" value="3"></td>
                                        <td><input type="radio" name="SQD2" value="4"></td>
                                        <td><input type="radio" name="SQD2" value="5"></td>
                                    </tr>
                                    <tr>
                                        <td><strong>SQD3.</strong>My online transaction (including steps and
                                            payment) was simple and
                                            convenient (Access and Facilities)</td>
                                        <td><input type="radio" name="SQD3" value="1" required></td>
                                        <td><input type="radio" name="SQD3" value="2"></td>
                                        <td><input type="radio" name="SQD3" value="3"></td>
                                        <td><input type="radio" name="SQD3" value="4"></td>
                                        <td><input type="radio" name="SQD3" value="5"></td>
                                    </tr>
                                    <tr>
                                        <td><strong>SQD4.</strong> I easily found information about my
                                            transaction
                                            from the office or
                                            its website (Communication)</td>
                                        <td><input type="radio" name="SQD4" value="1" required></td>
                                        <td><input type="radio" name="SQD4" value="2"></td>
                                        <td><input type="radio" name="SQD4" value="3"></td>
                                        <td><input type="radio" name="SQD4" value="4"></td>
                                        <td><input type="radio" name="SQD4" value="5"></td>
                                    </tr>
                                    <tr>
                                        <td><strong>SQD5.</strong> I paid an acceptable amount of fees for my
                                            transaction (Costs)
                                        </td>
                                        <td><input type="radio" name="SQD5" value="1" required></td>
                                        <td><input type="radio" name="SQD5" value="2"></td>
                                        <td><input type="radio" name="SQD5" value="3"></td>
                                        <td><input type="radio" name="SQD5" value="4"></td>
                                        <td><input type="radio" name="SQD5" value="5"></td>
                                    </tr>
                                    <tr>
                                        <td><strong>SQD6.</strong> I am confident my online transaction was
                                            secure
                                            (Integrity)</td>
                                        <td><input type="radio" name="SQD6" value="1" required></td>
                                        <td><input type="radio" name="SQD6" value="2"></td>
                                        <td><input type="radio" name="SQD6" value="3"></td>
                                        <td><input type="radio" name="SQD6" value="4"></td>
                                        <td><input type="radio" name="SQD6" value="5"></td>
                                    </tr>
                                    <tr>
                                        <td><strong>SQD7.</strong> The office's online support was available, or
                                            (if
                                            asked questions)
                                            online support was quick to respond (Assurance)</td>
                                        <td><input type="radio" name="SQD7" value="1" required></td>
                                        <td><input type="radio" name="SQD7" value="2"></td>
                                        <td><input type="radio" name="SQD7" value="3"></td>
                                        <td><input type="radio" name="SQD7" value="4"></td>
                                        <td><input type="radio" name="SQD7" value="5"></td>
                                    </tr>
                                    <tr>
                                        <td><strong>SQD8.</strong> I got what I needed from the government
                                            office
                                            (Outcome)</td>
                                        <td><input type="radio" name="SQD8" value="1" required></td>
                                        <td><input type="radio" name="SQD8" value="2"></td>
                                        <td><input type="radio" name="SQD8" value="3"></td>
                                        <td><input type="radio" name="SQD8" value="4"></td>
                                        <td><input type="radio" name="SQD8" value="5"></td>
                                    </tr>
                                </tbody>
                            </table>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="comment">Comment</label>
                                        <input type="text" id="comment" name="comment" class="form-control" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="date">Date</label>
                                        <input type="date" id="date" name="date" class="form-control" required>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary">Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>


        <!-- Main Footer -->
        <?php include 'templates/main-footer.php' ?>
        <!-- End Main Footer -->

    </div>

    </div>
    <?php include 'templates/footer.php' ?>
    <script src="assets/js/plugin/datatables/datatables.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#residenttable').DataTable();
        });
    </script>
    <!-- Include RateYo library -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/rateYo/2.3.2/jquery.rateyo.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/rateYo/2.3.2/jquery.rateyo.min.js"></script>



    <!-- Include TinyMCE -->
    <script src="https://cdn.tiny.cloud/1/YOUR_API_KEY/tinymce/5/tinymce.min.js" referrerpolicy="origin"></script>
    <!-- Place the first <script> tag in your HTML's <head> -->
    <script src="https://cdn.tiny.cloud/1/a8bci8ccjrp6sn7r0f9ctnzbcmzku6ag9anw6qsvsefsy6ow/tinymce/7/tinymce.min.js" referrerpolicy="origin"></script>

    <!-- Place the following <script> and <textarea> tags your HTML's <body> -->
    <!-- <script>
        tinymce.init({
            selector: 'textarea',
            plugins: 'anchor autolink charmap codesample emoticons image link lists media searchreplace table visualblocks wordcount checklist mediaembed casechange export formatpainter pageembed linkchecker a11ychecker tinymcespellchecker permanentpen powerpaste advtable advcode editimage advtemplate ai mentions tinycomments tableofcontents footnotes mergetags autocorrect typography inlinecss markdown',
            toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table mergetags | addcomment showcomments | spellcheckdialog a11ycheck typography | align lineheight | checklist numlist bullist indent outdent | emoticons charmap | removeformat',
            tinycomments_mode: 'embedded',
            tinycomments_author: 'Author name',
            mergetags_list: [{
                    value: 'First.Name',
                    title: 'First Name'
                },
                {
                    value: 'Email',
                    title: 'Email'
                },
            ],
            ai_request: (request, respondWith) => respondWith.string(() => Promise.reject("See docs to implement AI Assistant")),
        });
    </script> -->

    <script>
        function printTable() { //for print
            var table = document.getElementById('residenttable');
            if (table) {
                var printWindow = window.open('', '_blank');
                printWindow.document.open();
                printWindow.document.write('<html><head><title>Print Report</title></head><body>');
                printWindow.document.write(table.outerHTML);
                printWindow.document.write('</body></html>');
                printWindow.document.close();
                printWindow.print();
                printWindow.close();
            }
        }
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const stars = document.querySelectorAll('.star');
            const selectedRatingValue = document.getElementById('selected-rating-value');
            const ratingInput = document.getElementById('ratingInput');

            stars.forEach(star => {
                star.addEventListener('click', function() {
                    const value = parseInt(this.dataset.value);
                    selectedRatingValue.textContent = value;
                    ratingInput.value = value; // Update the hidden input field
                    stars.forEach(s => {
                        if (s.dataset.value <= value) {
                            s.classList.add('selected');
                        } else {
                            s.classList.remove('selected');
                        }
                    });
                });
            });
        });
    </script>
    <script src="assets/js/plugin/datatables/datatables.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#residenttable').DataTable();
        });
    </script>

    <!-- Auto compute overall ratings-->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sqdInputs = document.querySelectorAll('input[type=radio]');
            const overallRatingElement = document.getElementById('overallRating');
            const overallRatingInput = document.getElementById('overallRatingInput');

            sqdInputs.forEach(input => {
                input.addEventListener('change', calculateOverallRating);
            });

            function calculateOverallRating() {
                let total = 0;
                let count = 0;

                for (let i = 1; i <= 8; i++) {
                    const selectedInput = document.querySelector(`input[name="SQD${i}"]:checked`);
                    if (selectedInput) {
                        total += parseInt(selectedInput.value);
                        count++;
                    }
                }

                const overallRating = count > 0 ? (total / count).toFixed(2) : 0;
                overallRatingElement.textContent = overallRating;
                overallRatingInput.value = overallRating;
            }
        });
    </script>
    <script>
        $(document).ready(function() {
            $('#residenttable').DataTable();
        });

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