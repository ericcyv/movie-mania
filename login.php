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
	$username = mysqli_real_escape_string($con, $_POST['username']);
	$password = $_POST['password'];

	$qry = "SELECT * FROM users WHERE username='$username'";
	$run = mysqli_query($con, $qry);
	$row = mysqli_num_rows($run);

	if ($row < 1) {
		$message = "Invalid Username";
	} else {
		$data = mysqli_fetch_array($run);

		if (password_verify($password, $data['password'])) {
			$_SESSION['name'] = $data['username'];
			$_SESSION['email'] = $data['email'];
			$redirect = 'userdashboard.php';
		} else {
			$message = "Invalid Password";
		}
	}
}
?>
<!DOCTYPE HTML>
<html lang="en_US">

<head>
	<meta charset="UTF-8">
	<title>Sign In | Movie Mania</title>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
	<link href="css/animate.css" type='text/css' rel="stylesheet">
	<link rel="stylesheet" type="text/css" href="css/indexstyles.css">
</head>

<body>
	<div class="overlay"></div>
	<div class="loginbox animated fadeInUp">
		<div class="profile-container">
			<img src="images/profile.png" class="profile">
		</div>
		<h2>Welcome Back</h2>
		<p class="subtitle">Sign in to continue</p>
		<form action="login.php" method="post">
			<div class="input-group">
				<label>Matric Number | Staff ID</label>
				<input type="text" name="username" placeholder="Enter your ID" required>
			</div>

			<div class="input-group">
				<label>Password</label>
				<div class="password-wrapper">
					<input type="password" name="password" placeholder="Enter your password" id="passwordInput"
						required>
					<span class="toggle-password" onclick="togglePassword()">👁</span>
				</div>
			</div>

			<button type="submit" name="submit" class="btn-submit">Sign In</button>
			<p class="login-link">Don't have an account? <a href="signup.php">Create Account</a></p>
			<div class="divider"><span>or</span></div>
			<a href="userdashboard.php" class="btn-guest">Continue as Guest</a>
		</form>
	</div>

	<script>
		function togglePassword() {
			var x = document.getElementById("passwordInput");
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