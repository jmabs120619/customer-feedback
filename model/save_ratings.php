<?php 
	include '../server/server.php';

	if(!isset($_SESSION['username'])){
		if (isset($_SERVER["HTTP_REFERER"])) {
			header("Location: " . $_SERVER["HTTP_REFERER"]);
		}
	}

	$id 		= $conn->real_escape_string($_POST['id']);
	$office 	= $conn->real_escape_string($_POST['office']);
	$ratings 	= $conn->real_escape_string($_POST['rating']);
    $comments 	= $conn->real_escape_string($_POST['comment']);
    $date 	= $conn->real_escape_string($_POST['date']);
	

	if(!empty($office)){

		$query = "INSERT INTO ratings (`id`, `office`, `rating`, `comment`,`date`) 
					VALUES ('$id', '$office', '$ratings', '$comments', '$date')";

		if($conn->query($query) === true){

			$_SESSION['message'] = 'Ratings Information has been saved!';
			$_SESSION['success'] = 'success';
		} else {
			$_SESSION['message'] = 'Error: ' . $conn->error;
			$_SESSION['success'] = 'danger';
		}
	} else {
		$_SESSION['message'] = 'Please complete the form!';
		$_SESSION['success'] = 'danger';
	}
	
	header("Location: ../dashboard.php");

	$conn->close();
?>