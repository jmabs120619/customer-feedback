<?php include 'server/server.php' ?>

<!DOCTYPE html>
<html lang="en">
<head>
	<?php include 'templates/header.php' ?>
	<title>Feeding Program Schedule -  Malnutrition Monitoring System</title>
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
				<div class="panel-header bg-success-gradient">
					<div class="page-inner">
					<div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
                            <div>
                                <h2 class="text-white fw-bold">Feeding Program Schedule</h2>
                            </div>
                        </div>
					</div>
				</div>
				
				<div class="page-inner">
					<div class="row mt--2">
						<div class="col-md-12">
                            <?php if(isset($_SESSION['message'])): ?>
                                <div class="alert alert-<?php echo $_SESSION['success']; ?> <?= $_SESSION['success']=='danger' ? 'bg-danger text-light' : null ?>" role="alert">
                                    <?php echo $_SESSION['message']; ?>
                                </div>	
                            <?php unset($_SESSION['message']); ?>
                            <?php endif ?>
								<div class="card-body">
                                    <div class="table-responsive">
									
                                        <table class="table table-striped">
										
                                                <?php include 'calendar.php'?>                                         </tr>
                                            </tfoot>
											
                                        </table>
										
                                    </div>
									
								</div>
							</div>
							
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
</body>
</html>