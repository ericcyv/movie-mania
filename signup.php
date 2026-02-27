<?php
session_start();
include('dbcon.php');

// Process form before any output
$message = '';
$redirect = '';

if (isset($_SESSION['name'])) {
	header('location:userdashboard.php');
	exit();
}

if (isset($_POST['submit'])) {
	$user_name = mysqli_real_escape_string($con, $_POST['username']);
	$email = mysqli_real_escape_string($con, $_POST['email']);
	$password = $_POST['password'];
	$password1 = $_POST['password1'];

	// Check if username starts with 'bi', 'BI', 'sf', or 'SF' followed by numbers
	if (!preg_match('/^(bi|BI|sf|SF)\d+$/', $user_name)) {
		$message = "Username must start with 'bi' or 'BI' or 'sf' or 'SF' followed by numbers.";
	} else {
		$qry1 = "SELECT * FROM users WHERE username='$user_name'";
		$run1 = mysqli_query($con, $qry1);
		$row1 = mysqli_num_rows($run1);

		if ($row1 == 0) {
			if ($password === $password1) {
				$hashed_pass = password_hash($password, PASSWORD_DEFAULT);
				$qry = "INSERT INTO users(username, email, password) VALUES ('$user_name','$email','$hashed_pass')";
				$run = mysqli_query($con, $qry);

				if ($run) {
					$_SESSION['name'] = $user_name;
					$_SESSION['email'] = $email;
					$message = "Registered Successfully!";
					$redirect = 'userdashboard.php';
				} else {
					$message = "Registration failed. Please try again.";
				}
			} else {
				$message = "Passwords do not match";
			}
		} else {
			$message = "Username already exists. Try another username.";
		}
	}
}
?>
<!DOCTYPE HTML>
<html lang="en_US">

<head>
	<meta charset="UTF-8">
	<title>Signup | Movie Mania</title>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
	<link href="css/animate.css" type='text/css' rel="stylesheet">
	<link rel="stylesheet" type="text/css" href="css/signupstyles.css">
</head>

<body>
	<div class="overlay"></div>
	<div class="loginbox animated fadeInUp">
		<div class="profile-container">
			<img src="images/profile.png" class="profile">
		</div>
		<h2>Create Account</h2>
		<p class="subtitle">Join Movie Mania today</p>
		<form action="signup.php" method="post">
			<div class="input-group">
				<label>Matric Number | Staff ID</label>
				<input type="text" name="username" placeholder="e.g., BI2211 or SF1234" required>
			</div>

			<div class="input-group">
				<label>Email Address</label>
				<input type="email" name="email" placeholder="Enter your email" required>
			</div>

			<div class="input-group">
				<label>Password</label>
				<div class="password-wrapper">
					<input type="password" name="password" placeholder="Create a password" id="myInput" required>
					<span class="toggle-password" onclick="myFunction()">👁</span>
				</div>
			</div>

			<div class="input-group">
				<label>Confirm Password</label>
				<input type="password" name="password1" placeholder="Confirm your password" id="myInput1" required>
			</div>

			<button type="submit" name="submit" class="btn-submit">Create Account</button>
			<p class="login-link">Already have an account? <a href="login.php">Sign In</a></p>
		</form>
	</div>

	<script>
		function myFunction() {
			var x = document.getElementById("myInput");
			var toggle = document.querySelector('.toggle-password');
			if (x.type === "password") {
				x.type = "text";
				toggle.textContent = "🙈";
			} else {
				x.type = "password";
				toggle.textContent = "👁";
			}
		}

		<?php if ($message != ''): ?>
			alert("<?php echo $message; ?>");
		<?php endif; ?>

		<?php if ($redirect != ''): ?>
			window.location.href = "<?php echo $redirect; ?>";
		<?php endif; ?>
	</script>
</body>

</html>