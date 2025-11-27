<?php include 'server/server.php' ?>
<?php

$query = "SELECT * FROM tblresident";
$result = $conn->query($query);
$total = $result->num_rows;


$query8 = "SELECT * FROM ratings WHERE office = 'Office of the Mayor'";
$result8 = $conn->query($query8);
$mayor = $result8->num_rows;

$query9 = "SELECT * FROM ratings WHERE office = 'Office of the Treasurer'";
$result9 = $conn->query($query9);
$treasurer = $result9->num_rows;

$query10 = "SELECT * FROM ratings WHERE office = 'Office of the Accountant'";
$result10 = $conn->query($query10);
$accountant = $result10->num_rows;

$query11 = "SELECT * FROM ratings WHERE office = 'Office of the MSWD'";
$result11 = $conn->query($query11);
$mswd = $result11->num_rows;

$query12 = "SELECT * FROM ratings WHERE office = 'Office of the Budget Officer'";
$result12 = $conn->query($query12);
$budget = $result12->num_rows;

$query13 = "SELECT AVG(rating) AS averageRating FROM ratings WHERE office = 'Office of the Mayor'";
$result13 = $conn->query($query13);

// Check if the query was successful
if ($result13) {
	// Fetch the result
	$row13 = $result13->fetch_assoc();

	// Get the average rating
	$ratemayor = $row13['averageRating'] ?? 0;
} else {
	// Handle query error
	$ratemayor = 0;
}

$query14 = "SELECT AVG(rating) AS averageRating1 FROM ratings WHERE office = 'Office of the Treasurer'";
$result14 = $conn->query($query14);

// Check if the query was successful
if ($result14) {
	// Fetch the result
	$row14 = $result14->fetch_assoc();

	// Get the average rating
	$ratetres = $row14['averageRating1'] ?? 0;
} else {
	// Handle query error
	$ratetres = 0;
}

$query15 = "SELECT AVG(rating) AS averageRating2 FROM ratings WHERE office = 'Office of the Accountant'";
$result15 = $conn->query($query15);

// Check if the query was successful
if ($result15) {
	// Fetch the result
	$row15 = $result15->fetch_assoc();

	// Get the average rating
	$rateacct = $row15['averageRating2'] ?? 0;
} else {
	// Handle query error
	$rateacct = 0;
}

$query16 = "SELECT AVG(rating) AS averageRating3 FROM ratings WHERE office = 'Office of the MSWD'";
$result16 = $conn->query($query16);

// Check if the query was successful
if ($result16) {
	// Fetch the result
	$row16 = $result16->fetch_assoc();

	// Get the average rating
	$ratemswd = $row16['averageRating3'] ?? 0;
} else {
	// Handle query error
	$ratemswd = 0;
}

// Query to get average rating for 'Office of the Budget Officer'
$query17 = "SELECT AVG(rating) AS averageRating4 FROM ratings WHERE office = 'Office of the Budget Officer'";
$result17 = $conn->query($query17);

// Check if the query was successful
if ($result17) {
	// Fetch the result
	$row17 = $result17->fetch_assoc();

	// Check if the row is not empty
	if ($row17) {
		// Get the average rating, default to 0 if not set
		$ratebud = $row17['averageRating4'] ?? 0;
	} else {
		$ratebud = 0; // No results returned
	}
} else {
	// Handle query error
	$ratebud = 0;
	echo "Error: " . $conn->error;
}

$query18 = "SELECT AVG(rating) AS averageRating5 FROM ratings WHERE office = 'Office of the MPDC'";
$result18 = $conn->query($query18);

// Check if the query was successful
if ($result18) {
	// Fetch the result
	$row18 = $result18->fetch_assoc(); 

	// Get the average rating
	$ratempdc = $row18['averageRating5'] ?? 0;
} else {
	// Handle query error
	$ratempdc = 0;
}
$query19 = "SELECT AVG(rating) AS averageRating6 FROM ratings WHERE office = 'Office of the Municipal Engineer'";
$result19 = $conn->query($query19);

// Check if the query was successful
if ($result19) {
	// Fetch the result
	$row19 = $result19->fetch_assoc(); 

	// Get the average rating
	$rateengr = $row19['averageRating6'] ?? 0;
} else {
	// Handle query error
	$rateengr = 0;
}
$query20 = "SELECT AVG(rating) AS averageRating7 FROM ratings WHERE office = 'Office of the Municipal Assessor'";
$result20 = $conn->query($query20);

// Check if the query was successful
if ($result20) {
	// Fetch the result
	$row20 = $result20->fetch_assoc(); 

	// Get the average rating
	$rateassessor = $row20['averageRating7'] ?? 0;
} else {
	// Handle query error
	$rateassessor = 0;
}
$query21 = "SELECT AVG(rating) AS averageRating8 FROM ratings WHERE office = 'Office of the Municipal Civil Registrar'";
$result21 = $conn->query($query21);

// Check if the query was successful
if ($result21) {
	// Fetch the result
	$row21 = $result21->fetch_assoc(); 

	// Get the average rating
	$rateregistrar = $row21['averageRating8'] ?? 0;
} else {
	// Handle query error
	$rateregistrar = 0;
}
$query22 = "SELECT AVG(rating) AS averageRating9 FROM ratings WHERE office = 'Office of the Local Disaster Risk Reduction Management Officer'";
$result22 = $conn->query($query22);

// Check if the query was successful
if ($result22) {
	// Fetch the result
	$row22 = $result22->fetch_assoc(); 

	// Get the average rating
	$rateldrrmo = $row22['averageRating9'] ?? 0;
} else {
	// Handle query error
	$rateldrrmo = 0;
}
$query23 = "SELECT AVG(rating) AS averageRating10 FROM ratings WHERE office = 'Office of the Municipal Environment and Natural Resources Officer'";
$result23 = $conn->query($query23);

// Check if the query was successful
if ($result23) {
	// Fetch the result
	$row23 = $result23->fetch_assoc(); 

	// Get the average rating
	$ratemenro = $row23['averageRating10'] ?? 0;
} else {
	// Handle query error
	$ratemenro = 0;
}
$query24 = "SELECT AVG(rating) AS averageRating11 FROM ratings WHERE office = 'Office of the Municipal Agriculturist'";
$result24 = $conn->query($query24);

// Check if the query was successful
if ($result24) {
	// Fetch the result
	$row24 = $result24->fetch_assoc(); 

	// Get the average rating
	$rateagri = $row24['averageRating11'] ?? 0;
} else {
	// Handle query error
	$rateagri = 0;
}
$query25 = "SELECT AVG(rating) AS averageRating12 FROM ratings WHERE office = 'Office of the Municipal General Services officer'";
$result25 = $conn->query($query25);

// Check if the query was successful
if ($result25) {
	// Fetch the result
	$row25 = $result25->fetch_assoc(); 

	// Get the average rating
	$rategso = $row25['averageRating12'] ?? 0;
} else {
	// Handle query error
	$rategso = 0;
}
$query26 = "SELECT AVG(rating) AS averageRating13 FROM ratings WHERE office = 'Office of the Municipal Health Officer'";
$result26 = $conn->query($query26);

// Check if the query was successful
if ($result26) {
	// Fetch the result
	$row26 = $result26->fetch_assoc(); 

	// Get the average rating
	$ratemho = $row26['averageRating13'] ?? 0;
} else {
	// Handle query error
	$ratemho = 0;
}
?>
<?php
// Array to store overall average ratings for each office
$overallAverages = array();

// Array of offices
$offices = array('Office of the Budget Officer', 'Office of the Mayor', 'Office of the Treasurer', 'Office of the Accountant', 'Office of the MSWD');

// Loop through each office
foreach ($offices as $office) {
	// SQL query to fetch overall average rating for the current office
	$query = "SELECT AVG(rating) AS overallAverage FROM ratings WHERE office = '$office'";
	$result = $conn->query($query);

	// Fetch the result
	$row = $result->fetch_assoc();

	// Store the overall average rating for the current office in the array
	$overallAverages[$office] = $row['overallAverage'] ?: 0; // If no ratings found, set the average to 0


}
?>

<!DOCTYPE html>
<html lang="en">

<head>
	<?php include 'templates/header.php' ?>
	<title>Dashboard - Customer Feedback System</title>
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
								<h2 class="text-white fw-bold">Dashboard</h2>
							</div>
						</div>
					</div>
				</div>
				<div class="page-inner mt--2">
					<?php if (isset($_SESSION['message'])) : ?>
						<div class="alert alert-<?= $_SESSION['success']; ?> <?= $_SESSION['success'] == 'danger' ? 'bg-danger text-light' : null ?>" role="alert">
							<?php echo $_SESSION['message']; ?>
						</div>
						<?php unset($_SESSION['message']); ?>
					<?php endif ?>
					<?php

					$dataPoints = array(
						array("label" => "Mayor", "y" => $ratemayor),
						array("label" => "Treas", "y" => $ratetres),
						array("label" => "Acct", "y" => $rateacct),
						array("label" => "MSWD", "y" => $ratemswd),
						array("label" => "Budget", "y" => $ratebud),
						array("label" => "MPDC", "y" => $ratempdc),
						array("label" => "Engr", "y" => $rateengr),
						array("label" => "Assessor", "y" => $rateassessor),
						array("label" => "Registrar", "y" => $rateregistrar),
						array("label" => "LDRRMO", "y" => $rateldrrmo),
						array("label" => "MENRO", "y" => $ratemenro),
						array("label" => "Agri", "y" => $rateagri),
						array("label" => "GSO", "y" => $rategso),
						array("label" => "MHO", "y" => $ratemho),
					);
					?>

					<script>
						window.onload = function() {
							var chart = new CanvasJS.Chart("chartContainer", {
								animationEnabled: true,
								title: {
									text: "Local Government Unit of Camalaniugan Customer Feedback System"
								},

								data: [{
									type: "line",
									yValueFormatString: "#,##0.00\"%\"",
									indexLabel: "{label} ({y})",
									dataPoints: <?php echo json_encode($dataPoints, JSON_NUMERIC_CHECK); ?>
								}]
							});
							chart.render();
						}
					</script>

					<div id="chartContainer" style="height: 500px; width: 100%;"></div>
					
						
						<div class="row">
							<div class="col-md-4">
								<div class="card card-stats card-primary card-round">
									<div class="card-body">
										<div class="row">
											<div class="col-3">
												<div class="icon-big text-center">
													<img src="assets/img/camal.ico" alt="Camal Logo" style="height: 60px; width: 60%;">
												</div>
											</div>
											<div class="col-9 col-stats">
												<div class="numbers mt-4">
													<h2 class="fw-bold text-uppercase">
														<a href="ratings_info.php?state=mayor">Office of the Mayor</a>
													</h2>
													<h3 class="fw-bold">Total Ratings <?= $ratemayor ?></h3>
												</div>
											</div>
										</div>
										<div class="card-body">
											<a href="ratings_info.php?state=mayor" class="card-link text-light">Ratings</a>
										</div>
									</div>
								</div>
							</div>

							<!-- Office of the Treasurer Card -->
							<div class="col-md-4">
								<div class="card card-stats card-success card-round">
									<div class="card-body">
										<div class="row">
											<div class="col-3">
												<div class="icon-big text-center">
													<img src="assets/img/camal.ico" alt="Camal Logo" style="height: 60px; width: 60%;">
												</div>
											</div>
											<div class="col-9 col-stats">
												<div class="numbers mt-4">
													<h2 class="fw-bold text-uppercase">
														<a href="ratings_info.php?state=treasurer">Office of the Treasurer</a>
													</h2>
													<h3 class="fw-bold">Total Ratings <?= $ratetres ?></h3>
												</div>
											</div>
										</div>
										<div class="card-body">
											<a href="ratings_info.php?state=treasurer" class="card-link text-light">Ratings</a>
										</div>
									</div>
								</div>
							</div>

							<!-- Office of the Accountant Card -->
							<div class="col-md-4">
								<div class="card card-stats card-secondary card-round">
									<div class="card-body">
										<div class="row">
											<div class="col-3">
												<div class="icon-big text-center">
													<img src="assets/img/camal.ico" alt="Camal Logo" style="height: 60px; width: 60%;">
												</div>
											</div>
											<div class="col-9 col-stats">
												<div class="numbers mt-4">
													<h2 class="fw-bold text-uppercase">
														<a href="ratings_info.php?state=accountant">Office of the Accountant</a>
													</h2>
													<h3 class="fw-bold">Total Ratings <?= $rateacct ?></h3>
												</div>
											</div>
										</div>
										<div class="card-body">
											<a href="ratings_info.php?state=accountant" class="card-link text-light">Ratings</a>
										</div>
									</div>
								</div>
							</div>
						</div>

						<!-- Additional Rows for Other Offices -->
						<div class="row">
							<div class="col-md-4">
								<div class="card card-stats card-success card-round">
									<div class="card-body">
										<div class="row">
											<div class="col-3">
												<div class="icon-big text-center">
													<img src="assets/img/camal.ico" alt="Camal Logo" style="height: 60px; width: 60%;">
												</div>
											</div>
											<div class="col-9 col-stats">
												<div class="numbers mt-4">
													<h2 class="fw-bold text-uppercase">
														<a href="ratings_info.php?state=mswd">Office of the MSWD</a>
													</h2>
													<h3 class="fw-bold">Total Ratings <?= $ratemswd ?></h3>
												</div>
											</div>
										</div>
										<div class="card-body">
											<a href="ratings_info.php?state=mswd" class="card-link text-light">Ratings</a>
										</div>
									</div>
								</div>
							</div>

							<div class="col-md-4">
								<div class="card card-stats card-primary card-round">
									<div class="card-body">
										<div class="row">
											<div class="col-3">
												<div class="icon-big text-center">
													<img src="assets/img/camal.ico" alt="Camal Logo" style="height: 60px; width: 60%;">
												</div>
											</div>
											<div class="col-9 col-stats">
												<div class="numbers mt-4">
													<h2 class="fw-bold text-uppercase">
														<a href="ratings_info.php?state=budget">Office of the Budget Officer</a>
													</h2>
													<h3 class="fw-bold">Total Ratings <?= $ratebud ?></h3>
												</div>
											</div>
										</div>
										<div class="card-body">
											<a href="ratings_info.php?state=budget" class="card-link text-light">Ratings</a>
										</div>
									</div>
								</div>
							</div>

							<div class="col-md-4">
								<div class="card card-stats card-success card-round">
									<div class="card-body">
										<div class="row">
											<div class="col-3">
												<div class="icon-big text-center">
													<img src="assets/img/camal.ico" alt="Camal Logo" style="height: 60px; width: 60%;">
												</div>
											</div>
											<div class="col-9 col-stats">
												<div class="numbers mt-4">
													<h2 class="fw-bold text-uppercase">
														<a href="ratings_info.php?state=mpdc">Office of the MPDC</a>
													</h2>
													<h3 class="fw-bold">Total Ratings <?= $ratempdc ?></h3>
												</div>
											</div>
										</div>
										<div class="card-body">
											<a href="ratings_info.php?state=mpdc" class="card-link text-light">Ratings</a>
										</div>
									</div>
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-md-4">
								<div class="card card-stats card-primary card-round">
									<div class="card-body">
										<div class="row">
											<div class="col-3">
												<div class="icon-big text-center">
													<img src="assets/img/camal.ico" alt="Camal Logo" style="height: 60px; width: 60%;">
												</div>
											</div>
											<div class="col-9 col-stats">
												<div class="numbers mt-4">
													<h2 class="fw-bold text-uppercase">
														<a href="ratings_info.php?state=engineer">Office of the Engineer</a>
													</h2>
													<h3 class="fw-bold">Total Ratings <?= $rateengr ?></h3>
												</div>
											</div>
										</div>
										<div class="card-body">
											<a href="ratings_info.php?state=engineer" class="card-link text-light">Ratings</a>
										</div>
									</div>
								</div>
							</div>

							<div class="col-md-4">
								<div class="card card-stats card-success card-round">
									<div class="card-body">
										<div class="row">
											<div class="col-3">
												<div class="icon-big text-center">
													<img src="assets/img/camal.ico" alt="Camal Logo" style="height: 60px; width: 60%;">
												</div>
											</div>
											<div class="col-9 col-stats">
												<div class="numbers mt-4">
													<h2 class="fw-bold text-uppercase">
														<a href="ratings_info.php?state=assessor">Office of the Assessor</a>
													</h2>
													<h3 class="fw-bold">Total Ratings <?= $rateassessor ?></h3>
												</div>
											</div>
										</div>
										<div class="card-body">
											<a href="ratings_info.php?state=assessor" class="card-link text-light">Ratings</a>
										</div>
									</div>
								</div>
							</div>

							<div class="col-md-4">
								<div class="card card-stats card-secondary card-round">
									<div class="card-body">
										<div class="row">
											<div class="col-3">
												<div class="icon-big text-center">
													<img src="assets/img/camal.ico" alt="Camal Logo" style="height: 60px; width: 60%;">
												</div>
											</div>
											<div class="col-9 col-stats">
												<div class="numbers mt-4">
													<h2 class="fw-bold text-uppercase">
														<a href="ratings_info.php?state=registrar">Office of the Civil Registrar</a>
													</h2>
													<h3 class="fw-bold">Total Ratings <?= $rateregistrar ?></h3>
												</div>
											</div>
										</div>
										<div class="card-body">
											<a href="ratings_info.php?state=registrar" class="card-link text-light">Ratings</a>
										</div>
									</div>
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-md-4">
								<div class="card card-stats card-success card-round">
									<div class="card-body">
										<div class="row">
											<div class="col-3">
												<div class="icon-big text-center">
													<img src="assets/img/camal.ico" alt="Camal Logo" style="height: 60px; width: 60%;">
												</div>
											</div>
											<div class="col-9 col-stats">
												<div class="numbers mt-4">
													<h2 class="fw-bold text-uppercase">
														<a href="ratings_info.php?state=ldrrmo">Office of the LDRRMO</a>
													</h2>
													<h3 class="fw-bold">Total Ratings <?= $rateldrrmo ?></h3>
												</div>
											</div>
										</div>
										<div class="card-body">
											<a href="ratings_info.php?state=ldrrmo" class="card-link text-light">Ratings</a>
										</div>
									</div>
								</div>
							</div>

							<div class="col-md-4">
								<div class="card card-stats card-primary card-round">
									<div class="card-body">
										<div class="row">
											<div class="col-3">
												<div class="icon-big text-center">
													<img src="assets/img/camal.ico" alt="Camal Logo" style="height: 60px; width: 60%;">
												</div>
											</div>
											<div class="col-9 col-stats">
												<div class="numbers mt-4">
													<h2 class="fw-bold text-uppercase">
														<a href="ratings_info.php?state=menro">Office of the MENRO</a>
													</h2>
													<h3 class="fw-bold">Total Ratings <?= $ratemenro ?></h3>
												</div>
											</div>
										</div>
										<div class="card-body">
											<a href="ratings_info.php?state=menro" class="card-link text-light">Ratings</a>
										</div>
									</div>
								</div>
							</div>

							<div class="col-md-4">
								<div class="card card-stats card-success card-round">
									<div class="card-body">
										<div class="row">
											<div class="col-3">
												<div class="icon-big text-center">
													<img src="assets/img/camal.ico" alt="Camal Logo" style="height: 60px; width: 60%;">
												</div>
											</div>
											<div class="col-9 col-stats">
												<div class="numbers mt-4">
													<h2 class="fw-bold text-uppercase">
														<a href="ratings_info.php?state=agriculturist">Office of the Agriculturist</a>
													</h2>
													<h3 class="fw-bold">Total Ratings <?= $rateagri ?></h3>
												</div>
											</div>
										</div>
										<div class="card-body">
											<a href="ratings_info.php?state=agriculturist" class="card-link text-light">Ratings</a>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-4">
								<div class="card card-stats card-primary card-round">
									<div class="card-body">
										<div class="row">
											<div class="col-3">
												<div class="icon-big text-center">
													<img src="assets/img/camal.ico" alt="Camal Logo" style="height: 60px; width: 60%;">
												</div>
											</div>
											<div class="col-9 col-stats">
												<div class="numbers mt-4">
													<h2 class="fw-bold text-uppercase">
														<a href="ratings_info.php?state=gso">Office of the Municipal GSO</a>
													</h2>
													<h3 class="fw-bold">Total Ratings <?= $rategso ?></h3>
												</div>
											</div>
										</div>
										<div class="card-body">
											<a href="ratings_info.php?state=gso" class="card-link text-light">Ratings</a>
										</div>
									</div>
								</div>
							</div>

							<div class="col-md-4">
								<div class="card card-stats card-success card-round">
									<div class="card-body">
										<div class="row">
											<div class="col-3">
												<div class="icon-big text-center">
													<img src="assets/img/camal.ico" alt="Camal Logo" style="height: 60px; width: 60%;">
												</div>
											</div>
											<div class="col-9 col-stats">
												<div class="numbers mt-4">
													<h2 class="fw-bold text-uppercase">
														<a href="ratings_info.php?state=mho">Office of the MHO</a>
													</h2>
													<h3 class="fw-bold">Total Ratings <?= $ratemho ?></h3>
												</div>
											</div>
										</div>
										<div class="card-body">
											<a href="ratings_info.php?state=mho" class="card-link text-light">Ratings</a>
										</div>
									</div>
								</div>
							</div>
						</div>


					<?php
					if (isset($_SESSION['username']) && $_SESSION['role'] == 'administrator') :
						$username = $_SESSION['username'];

						// Check for each department
						if ($username == 'admin_mayor') : ?>
							<div class="row">
								<div class="col-md-4">
									<div class="card card-stats card-primary card-round">
										<div class="card-body">
											<div class="row">
												<div class="col-3">
													<div class="icon-big text-center">
														<img src="assets/img/camal.ico" alt="Camal Logo" style="height: 60px; width: 60%;">
													</div>
												</div>
												<div class="col-9 col-stats">
													<div class="numbers mt-4">
														<h2 class="fw-bold text-uppercase"><a href="ratings_info.php?state=mayor">Office of the Municipal
																Mayor</a></h2>
														<h3 class="fw-bold">Total Ratings <?= $ratemayor ?></h3>
													</div>
												</div>
											</div>
										</div>
										<div class="card-body">
											<a href="ratings_info.php?state=mayor" class="card-link text-light">Ratings</a>
										</div>
									</div>
								</div>
							</div>
						<?php endif; ?>

						<?php if ($username == 'admin_treasurer') : ?>
							<div class="row">
								<div class="col-md-4">
									<div class="card card-stats card-success card-round">
										<div class="card-body">
											<div class="row">
												<div class="col-3">
													<div class="icon-big text-center">
														<img src="assets/img/camal.ico" alt="Camal Logo" style="height: 60px; width: 60%;">
													</div>
												</div>
												<div class="col-9 col-stats">
													<div class="numbers mt-4">
														<h2 class="fw-bold text-uppercase"><a href="ratings_info.php?state=treasurer">Office of the Municipal
																Treasurer</a></h2>
														<h3 class="fw-bold">Total Ratings <?= $ratetres ?></h3>
													</div>
												</div>
											</div>
										</div>
										<div class="card-body">
											<a href="ratings_info.php?state=treasurer" class="card-link text-light">Ratings</a>
										</div>
									</div>
								</div>
							</div>
						<?php endif; ?>

						<?php if ($username == 'admin_accountant') : ?>
							<div class="row">
								<div class="col-md-4">
									<div class="card card-stats card-secondary card-round">
										<div class="card-body">
											<div class="row">
												<div class="col-3">
													<div class="icon-big text-center">
														<img src="assets/img/camal.ico" alt="Camal Logo" style="height: 60px; width: 60%;">
													</div>
												</div>
												<div class="col-9 col-stats">
													<div class="numbers mt-4">
														<h2 class="fw-bold text-uppercase"><a href="ratings_info.php?state=accountant">Office of the Municipal
																Accountant</a></h2>
														<h3 class="fw-bold">Total Ratings <?= $rateacct ?></h3>
													</div>
												</div>
											</div>
										</div>
										<div class="card-body">
											<a href="ratings_info.php?state=accountant" class="card-link text-light">Ratings</a>
										</div>
									</div>
								</div>
							</div>
						<?php endif; ?>
						<?php if ($username == 'admin_mpdc') : ?>
							<div class="row">
								<div class="col-md-4">
									<div class="card card-stats card-secondary card-round">
										<div class="card-body">
											<div class="row">
												<div class="col-3">
													<div class="icon-big text-center">
														<img src="assets/img/camal.ico" alt="Camal Logo" style="height: 60px; width: 60%;">
													</div>
												</div>
												<div class="col-9 col-stats">
													<div class="numbers mt-4">
														<h2 class="fw-bold text-uppercase"><a href="ratings_info.php?state=mpdc">Office of the MPDC</a></h2>
														<h3 class="fw-bold">Total Ratings <?= $ratempdc ?></h3>
													</div>
												</div>
											</div>
										</div>
										<div class="card-body">
											<a href="ratings_info.php?state=mpdc" class="card-link text-light">Ratings</a>
										</div>
									</div>
								</div>
							</div>
						<?php endif; ?>

						<?php if ($username == 'admin_mswd') : ?>
							<div class="row">
								<div class="col-md-4">
									<div class="card card-stats card-success card-round">
										<div class="card-body">
											<div class="row">
												<div class="col-3">
													<div class="icon-big text-center">
														<img src="assets/img/camal.ico" alt="Camal Logo" style="height: 60px; width: 60%;">
													</div>
												</div>
												<div class="col-9 col-stats">
													<div class="numbers mt-4">
														<h2 class="fw-bold text-uppercase"><a href="ratings_info.php?state=mswd">Office of the MSWD</a></h2>
														<h3 class="fw-bold">Total Ratings <?= $ratemswd ?></h3>
													</div>
												</div>
											</div>
										</div>
										<div class="card-body">
											<a href="ratings_info.php?state=mswd" class="card-link text-light">Ratings</a>
										</div>
									</div>
								</div>
							</div>
						<?php endif; ?>

						<?php if ($username == 'admin_budget') : ?>
							<div class="row">
								<div class="col-md-4">
									<div class="card card-stats card-primary card-round">
										<div class="card-body">
											<div class="row">
												<div class="col-3">
													<div class="icon-big text-center">
														<img src="assets/img/camal.ico" alt="Camal Logo" style="height: 60px; width: 60%;">
													</div>
												</div>
												<div class="col-9 col-stats">
													<div class="numbers mt-4">
														<h2 class="fw-bold text-uppercase"><a href="ratings_info.php?state=budget">Office of the Budget
																Officer</a></h2>
														<h3 class="fw-bold">Total Ratings <?= $ratebud ?></h3>
													</div>
												</div>
											</div>
										</div>
										<div class="card-body">
											<a href="ratings_info.php?state=budget" class="card-link text-light">Ratings</a>
										</div>
									</div>
								</div>
							</div>
						<?php endif; ?>
					<?php endif; ?>
					<?php if ($username == 'admin_gso') : ?>
							<div class="row">
								<div class="col-md-4">
									<div class="card card-stats card-secondary card-round">
										<div class="card-body">
											<div class="row">
												<div class="col-3">
													<div class="icon-big text-center">
														<img src="assets/img/camal.ico" alt="Camal Logo" style="height: 60px; width: 60%;">
													</div>
												</div>
												<div class="col-9 col-stats">
													<div class="numbers mt-4">
														<h2 class="fw-bold text-uppercase"><a href="ratings_info.php?state=gso">Office of the Municipal
																GSO</a></h2>
														<h3 class="fw-bold">Total Ratings <?= $rategso ?></h3>
													</div>
												</div>
											</div>
										</div>
										<div class="card-body">
											<a href="ratings_info.php?state=gso" class="card-link text-light">Ratings</a>
										</div>
									</div>
								</div>
							</div>
						<?php endif; ?>
						<?php if ($username == 'admin_menro') : ?>
							<div class="row">
								<div class="col-md-4">
									<div class="card card-stats card-secondary card-round">
										<div class="card-body">
											<div class="row">
												<div class="col-3">
													<div class="icon-big text-center">
														<img src="assets/img/camal.ico" alt="Camal Logo" style="height: 60px; width: 60%;">
													</div>
												</div>
												<div class="col-9 col-stats">
													<div class="numbers mt-4">
														<h2 class="fw-bold text-uppercase"><a href="ratings_info.php?state=menro">Office of the MENRO</a></h2>
														<h3 class="fw-bold">Total Ratings <?= $ratemenro ?></h3>
													</div>
												</div>
											</div>
										</div>
										<div class="card-body">
											<a href="ratings_info.php?state=menro" class="card-link text-light">Ratings</a>
										</div>
									</div>
								</div>
							</div>
						<?php endif; ?>
					<div class="row">
						<?php if (isset($_SESSION['username']) && $_SESSION['username'] == 'mayor') : ?>
							<div class="col-md-4">
								<div class="card card-stats card-primary card-round">
									<div class="card-body">
										<div class="row">
											<div class="col-3">
												<div class="icon-big text-center">
													<img src="assets/img/camal.ico" alt="Camal Logo" style="height: 60px; width: 60%;">
												</div>
											</div>
											<div class="col-9 col-stats">
												<div class="numbers mt-4">
													<h2 class="fw-bold text-uppercase">
														<a href="ratings_info.php?state=mayor">Office of the Municipal
															Mayor</a>
													</h2>
													<h3 class="fw-bold">Total Ratings
														<h3 class="fw-bold">Total Ratings <?= $ratemayor ?>
														</h3>
												</div>
											</div>
										</div>
									</div>
									<div class="card-body">
										<a href="ratings_info.php?state=mayor" class="card-link text-light">Ratings</a>
									</div>
								</div>
							</div>
						<?php endif; ?>

						<?php if (isset($_SESSION['username']) && $_SESSION['username'] == 'treasurer' && $_SESSION['role'] == 'staff') : ?>
							<div class="col-md-4">
								<div class="card card-stats card-success card-round">
									<div class="card-body">
										<div class="row">
											<div class="col-3">
												<div class="icon-big text-center">
													<img src="assets/img/camal.ico" alt="Camal Logo" style="height: 60px; width: 60%;">
												</div>
											</div>
											<div class="col-9 col-stats">
												<div class="numbers mt-4">
													<h2 class="fw-bold text-uppercase">
														<a href="ratings_info.php?state=treasurer">Office of the Municipal
															Treasurer</a>
													</h2>
													<h3 class="fw-bold">Total Ratings
														<h3 class="fw-bold">Total Ratings <?= $ratetreas ?>
														</h3>
												</div>
											</div>
										</div>
									</div>
									<div class="card-body">
										<a href="ratings_info.php?state=treasurer" class="card-link text-light">Ratings</a>
									</div>
								</div>
							</div>
						<?php endif; ?>
						<?php if (isset($_SESSION['username']) && $_SESSION['username'] == 'mpdc' && $_SESSION['role'] == 'staff') : ?>
							<div class="col-md-4">
								<div class="card card-stats card-success card-round">
									<div class="card-body">
										<div class="row">
											<div class="col-3">
												<div class="icon-big text-center">
													<img src="assets/img/camal.ico" alt="Camal Logo" style="height: 60px; width: 60%;">
												</div>
											</div>
											<div class="col-9 col-stats">
												<div class="numbers mt-4">
													<h2 class="fw-bold text-uppercase">
														<a href="ratings_info.php?state=mpdc">Office of the MPDC</a>
													</h2>
													<h3 class="fw-bold">Total Ratings
														<h3 class="fw-bold">Total Ratings <?= $ratempdc ?>
														</h3>
												</div>
											</div>
										</div>
									</div>
									<div class="card-body">
										<a href="ratings_info.php?state=mpdc" class="card-link text-light">Ratings</a>
									</div>
								</div>
							</div>
						<?php endif; ?>

						<?php if (isset($_SESSION['username']) && $_SESSION['username'] == 'accountant' && $_SESSION['role'] == 'staff') : ?>
							<div class="col-md-4">
								<div class="card card-stats card-secondary card-round">
									<div class="card-body">
										<div class="row">
											<div class="col-3">
												<div class="icon-big text-center">
													<img src="assets/img/camal.ico" alt="Camal Logo" style="height: 60px; width: 60%;">
												</div>
											</div>
											<div class="col-9 col-stats">
												<div class="numbers mt-4">
													<h2 class="fw-bold text-uppercase">
														<a href="ratings_info.php?state=accountant">Office of the Municipal
															Accountant</a>
													</h2>
													<h3 class="fw-bold">Total Ratings
														<h3 class="fw-bold">Total Ratings <?= $rateacct ?>
														</h3>
												</div>
											</div>
										</div>
									</div>
									<div class="card-body">
										<a href="ratings_info.php?state=accountant" class="card-link text-light">Ratings</a>
									</div>
								</div>
							</div>
						<?php endif; ?>
					</div>

					<div class="row">
						<?php if (isset($_SESSION['username']) && $_SESSION['username'] == 'mswd' && $_SESSION['role'] == 'staff') : ?>
							<div class="col-md-4">
								<div class="card card-stats card-success card-round">
									<div class="card-body">
										<div class="row">
											<div class="col-3">
												<div class="icon-big text-center">
													<img src="assets/img/camal.ico" alt="Camal Logo" style="height: 60px; width: 60%;">
												</div>
											</div>
											<div class="col-9 col-stats">
												<div class="numbers mt-4">
													<h2 class="fw-bold text-uppercase">
														<a href="ratings_info.php?state=mswd">Office of the MSWD</a>
													</h2>
													<h3 class="fw-bold">Total Ratings
														<?= $ratemswd ?>
													</h3>
												</div>
											</div>
										</div>
									</div>
									<div class="card-body">
										<a href="ratings_info.php?state=mswd" class="card-link text-light">Ratings</a>
									</div>
								</div>
							</div>
						<?php endif; ?>

						<?php if (isset($_SESSION['username']) && $_SESSION['username'] == 'budget' && $_SESSION['role'] == 'staff') : ?>
							<div class="col-md-4">
								<div class="card card-stats card-primary card-round">
									<div class="card-body">
										<div class="row">
											<div class="col-3">
												<div class="icon-big text-center">
													<img src="assets/img/camal.ico" alt="Camal Logo" style="height: 60px; width: 60%;">
												</div>
											</div>
											<div class="col-9 col-stats">
												<div class="numbers mt-4">
													<h2 class="fw-bold text-uppercase">
														<a href="ratings_info.php?state=budget">Office of the Budget
															Officer</a>
													</h2>
													<h3 class="fw-bold">Total Ratings
														<h3 class="fw-bold">Total Ratings <?= $ratebud ?>
														</h3>
												</div>
											</div>
										</div>
									</div>
									<div class="card-body">
										<a href="ratings_info.php?state=budget" class="card-link text-light">Ratings</a>
									</div>
								</div>
							</div>
						<?php endif; ?>

					</div>

					<script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>
					<!-- Main Footer -->
					<?php include 'templates/main-footer.php' ?>
					<!-- End Main Footer -->

				</div>

			</div>
			<?php include 'templates/footer.php' ?>
</body>

</html>