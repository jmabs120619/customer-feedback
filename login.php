<?php 
	session_start(); 
	if(isset($_SESSION['username'])){
		header('Location: dashboard.php');
	}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width">
    <?php include 'templates/header.php' ?>
	<title>Login -  Customer Feedback System</title>

	<style>
.login {
	display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    background: url('background.jpg') no-repeat;
    background-size: cover;
    background-position: center;
}

.login-form {
    position: relative;
    width: 400px;
    height: 440px;
    background: white;
    border: 2px solid rgba(255, 255, 255, .5);
    border-radius: 20px;
    backdrop-filter: blur(20px);
    opacity: 60%;
    box-shadow: 0 0 30px rgba(0, 0, 0, .5);
    display: flex;
    justify-content: center;
    align-items: center;
	
	
	
}

.login-form h3 {
    font-size: 1.5em;
    color: black;
}

.input-box {
	position: relative;
	width: 100%;
	height: 50px;
	border-bottom: 1px solid black;
	margin: 30px 0;
}

.input-box label {
    position: absolute;
    top: 50%;
    left: 5px;
    transform: translateY(-50%);
	font-size: 1em;
    color: black;
    font-weight: 500;
    pointer-events: none;
	transition: .5s;  
	}

	.input-box input:focus~label,
.input-box input:valid~label {
    top: -5px;
}

	.input-box input {
    width: 100%;
    height: 100%;
    background: transparent;
	border: none;
    outline: none;
	font-size: 1em;
    color: black;
    font-weight: 600;
    padding: 0 35px 0 5px;
}

.btn {
    width: 100%;
    height: 45px;
    background: black;
    border: none;
    outline: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 1em;
    color: white;
    font-weight: 500;
}

.wrapper .wrapper-login {
	color: white;
}




</style>
</head>

<body class="login">
<?php include 'templates/loading_screen.php' ?>

        
		
           
            <?php unset($_SESSION['message']); ?>
        

			<div class="login-form">
                <form method="POST" action="model/login.php">
				<h3 class="text-center">Sign In Here</h3>
				
				<div class="input-box">
					<input id="username" name="username" type="text" class="form-control input-border-bottom" required>
					<label for="username" class="placeholder">Username</label>
				</div>
				<div class="input-box">
					<input id="password" name="password" type="password" class="form-control input-border-bottom" required>
					<label for="password" class="placeholder">Password</label>
					<span toggle="#password" class="fa fa-fw fa-eye field-icon toggle-password"></span>
				</div>
				<div class="form-action mb-3">
                    <button type="submit" class="btn">Sign In</button>
				</div>
                </form>
			</div>
		</div>
	</div>
	<?php include 'templates/footer.php' ?>

	
</body>
</html>