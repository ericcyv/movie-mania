<?php
/**
 * Admin Login Page - Movie Mania
 */
session_start();

// Redirect if already logged in
if (isset($_SESSION['user']) && $_SESSION['user']) {
	header('Location: dash.php');
	exit();
}

include('dbcon.php');

$error = '';
$success = '';

if (isset($_POST['submit1'])) {
	$admin_name = mysqli_real_escape_string($con, $_POST['admin_name']);
	$password = $_POST['password1'];

	// Fetch admin by username only (not password)
	$qry = "SELECT * FROM admin WHERE username='$admin_name'";
	$run = mysqli_query($con, $qry);
	$row = mysqli_num_rows($run);

	if ($row < 1) {
		$error = "Invalid username or password";
	} else {
		$data = mysqli_fetch_assoc($run);

		// Use password_verify for hashed passwords, or plain comparison for legacy
		$passwordValid = false;
		if (strlen($data['password']) > 50) {
			// Hashed password
			$passwordValid = password_verify($password, $data['password']);
		} else {
			// Legacy plain text (backwards compatibility)
			$passwordValid = ($password === $data['password']);
		}

		if ($passwordValid) {
			// Regenerate session ID to prevent fixation
			session_regenerate_id(true);

			$_SESSION['user'] = $admin_name;
			$_SESSION['admin_id'] = $data['id'] ?? null;
			$_SESSION['updated'] = NULL;
			$_SESSION['updated1'] = NULL;
			$_SESSION['updated2'] = NULL;
			$_SESSION['updated3'] = NULL;
			header('Location: dash.php');
			exit();
		} else {
			$error = "Invalid username or password";
		}
	}
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Admin Login | Movie Mania</title>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
	<style>
		* {
			margin: 0;
			padding: 0;
			box-sizing: border-box;
		}

		body {
			font-family: 'Inter', -apple-system, sans-serif;
			min-height: 100vh;
			background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
			display: flex;
			align-items: center;
			justify-content: center;
			padding: 20px;
		}

		.login-container {
			width: 100%;
			max-width: 420px;
		}

		.login-card {
			background: rgba(30, 41, 59, 0.9);
			backdrop-filter: blur(20px);
			border: 1px solid rgba(148, 163, 184, 0.1);
			border-radius: 24px;
			padding: 48px 40px;
			box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
		}

		.login-header {
			text-align: center;
			margin-bottom: 32px;
		}

		.admin-icon {
			width: 80px;
			height: 80px;
			margin: 0 auto 20px;
			background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
			border-radius: 50%;
			display: flex;
			align-items: center;
			justify-content: center;
			box-shadow: 0 10px 30px rgba(99, 102, 241, 0.3);
		}

		.admin-icon i {
			font-size: 2.5rem;
			color: white;
		}

		.login-header h1 {
			font-size: 1.75rem;
			color: #f8fafc;
			margin-bottom: 8px;
		}

		.login-header p {
			color: #94a3b8;
			font-size: 0.875rem;
		}

		.form-group {
			margin-bottom: 20px;
		}

		.form-label {
			display: block;
			font-size: 0.875rem;
			font-weight: 500;
			color: #94a3b8;
			margin-bottom: 8px;
		}

		.input-group {
			position: relative;
		}

		.input-group i {
			position: absolute;
			left: 16px;
			top: 50%;
			transform: translateY(-50%);
			color: #64748b;
		}

		.form-input {
			width: 100%;
			padding: 14px 16px 14px 48px;
			background: #0f172a;
			border: 1px solid rgba(148, 163, 184, 0.2);
			border-radius: 12px;
			color: #f8fafc;
			font-size: 1rem;
			transition: all 0.3s ease;
		}

		.form-input:focus {
			outline: none;
			border-color: #6366f1;
			box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.2);
		}

		.form-input::placeholder {
			color: #64748b;
		}

		.btn-login {
			width: 100%;
			padding: 14px;
			background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
			border: none;
			border-radius: 12px;
			color: white;
			font-size: 1rem;
			font-weight: 600;
			cursor: pointer;
			transition: all 0.3s ease;
			box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
		}

		.btn-login:hover {
			transform: translateY(-2px);
			box-shadow: 0 8px 25px rgba(99, 102, 241, 0.4);
		}

		.error-message {
			background: rgba(239, 68, 68, 0.1);
			border: 1px solid #ef4444;
			color: #ef4444;
			padding: 12px 16px;
			border-radius: 10px;
			margin-bottom: 20px;
			display: flex;
			align-items: center;
			gap: 10px;
			font-size: 0.875rem;
		}

		.divider {
			display: flex;
			align-items: center;
			gap: 16px;
			margin: 24px 0;
			color: #64748b;
			font-size: 0.875rem;
		}

		.divider::before,
		.divider::after {
			content: '';
			flex: 1;
			height: 1px;
			background: rgba(148, 163, 184, 0.2);
		}

		.user-login-link {
			display: block;
			text-align: center;
			padding: 12px;
			background: rgba(99, 102, 241, 0.1);
			border: 1px solid rgba(99, 102, 241, 0.3);
			border-radius: 12px;
			color: #6366f1;
			font-weight: 500;
			transition: all 0.3s ease;
		}

		.user-login-link:hover {
			background: rgba(99, 102, 241, 0.2);
		}
	</style>
</head>

<body>
	<div class="login-container">
		<div class="login-card">
			<div class="login-header">
				<div class="admin-icon">
					<i class="fas fa-user-shield"></i>
				</div>
				<h1>Admin Login</h1>
				<p>Sign in to access the admin dashboard</p>
			</div>

			<?php if ($error): ?>
				<div class="error-message">
					<i class="fas fa-exclamation-circle"></i>
					<?php echo htmlspecialchars($error); ?>
				</div>
			<?php endif; ?>

			<form action="admin.php" method="post">
				<div class="form-group">
					<label class="form-label">Username</label>
					<div class="input-group">
						<i class="fas fa-user"></i>
						<input type="text" name="admin_name" class="form-input" placeholder="Enter your username"
							required>
					</div>
				</div>

				<div class="form-group">
					<label class="form-label">Password</label>
					<div class="input-group">
						<i class="fas fa-lock"></i>
						<input type="password" name="password1" class="form-input" placeholder="Enter your password"
							required>
					</div>
				</div>

				<button type="submit" name="submit1" class="btn-login">
					<i class="fas fa-sign-in-alt"></i> Sign In
				</button>
			</form>

			<div class="divider">or</div>

			<a href="login.php" class="user-login-link">
				<i class="fas fa-arrow-left"></i> User Login
			</a>
		</div>
	</div>
</body>

</html>