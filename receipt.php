<?php
/**
 * Receipt Page - Movie Mania
 * Booking confirmation and ticket display
 */
session_start();
require_once 'includes/db.php';

date_default_timezone_set('Asia/Kolkata');

$bookingSuccess = false;
$bookingError = '';

// Process booking
if (isset($_SESSION['seatings']) && isset($_SESSION['theatre_n']) && isset($_SESSION['timer'])) {
	$theatre = $_SESSION['theatre_n'];
	$showtime = $_SESSION['timer'];
	$username = $_SESSION['name'];
	$movie = $_SESSION['movie_n'];
	$seats = implode(" ", $_SESSION['seatings']);
	$location = $_SESSION['location'];
	$amount = $_SESSION['amt'];
	$date = date("d-m-Y");
	$seatCount = count($_SESSION['seatings']);

	// Check for duplicate booking
	$qry = "SELECT * FROM bookings WHERE 
            username='$username' AND movie='$movie' AND theatre='$theatre' 
            AND seats='$seats' AND date='$date' AND movie_time='$showtime' 
            AND location='$location' AND amount='$amount'";
	$result = mysqli_query($con, $qry);

	if (mysqli_num_rows($result) == 0) {
		// Update available seats
		$newSeatCount = $_SESSION['seats'] - $seatCount;
		$updateQry = "UPDATE timings SET seats=$newSeatCount 
                      WHERE Theatre_Name='$theatre' AND showtime='$showtime'";
		mysqli_query($con, $updateQry);

		// Insert booking
		$insertQry = "INSERT INTO bookings(username, movie, theatre, seats, date, movie_time, location, amount)
                      VALUES ('$username', '$movie', '$theatre', '$seats', '$date', '$showtime', '$location', '$amount')";
		mysqli_query($con, $insertQry);

		$bookingSuccess = true;
	} else {
		$bookingSuccess = true; // Already booked
	}
} else {
	header('Location: booking.php');
	exit();
}

$pageTitle = 'Booking Confirmed';
$showBackButton = true;

require_once 'includes/header.php';
?>

<style>
	.receipt-container {
		max-width: 600px;
		margin: 0 auto;
	}

	/* Success Animation */
	.success-animation {
		text-align: center;
		margin-bottom: var(--spacing-2xl);
	}

	.success-icon {
		width: 120px;
		height: 120px;
		margin: 0 auto var(--spacing-lg);
		background: linear-gradient(135deg, var(--success) 0%, #059669 100%);
		border-radius: 50%;
		display: flex;
		align-items: center;
		justify-content: center;
		animation: scaleIn 0.5s ease;
	}

	.success-icon i {
		font-size: 3.5rem;
		color: white;
		animation: checkmark 0.5s ease 0.3s both;
	}

	@keyframes scaleIn {
		from {
			transform: scale(0);
		}

		to {
			transform: scale(1);
		}
	}

	@keyframes checkmark {
		from {
			opacity: 0;
			transform: scale(0);
		}

		to {
			opacity: 1;
			transform: scale(1);
		}
	}

	.success-title {
		font-size: 2rem;
		font-weight: 700;
		margin-bottom: var(--spacing-sm);
	}

	.success-subtitle {
		color: var(--text-secondary);
	}

	/* Ticket Card */
	.ticket-card {
		background: var(--bg-card);
		backdrop-filter: blur(20px);
		border: 1px solid rgba(255, 255, 255, 0.1);
		border-radius: var(--radius-xl);
		overflow: hidden;
		position: relative;
	}

	.ticket-header {
		background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
		padding: var(--spacing-xl);
		text-align: center;
	}

	.ticket-logo {
		height: 40px;
		margin-bottom: var(--spacing-md);
	}

	.ticket-movie {
		font-size: 1.5rem;
		font-weight: 700;
	}

	.ticket-body {
		padding: var(--spacing-xl);
	}

	.ticket-row {
		display: flex;
		justify-content: space-between;
		padding: var(--spacing-md) 0;
		border-bottom: 1px dashed rgba(255, 255, 255, 0.1);
	}

	.ticket-row:last-child {
		border-bottom: none;
	}

	.ticket-label {
		color: var(--text-secondary);
		display: flex;
		align-items: center;
		gap: var(--spacing-sm);
	}

	.ticket-label i {
		color: var(--primary);
		width: 20px;
	}

	.ticket-value {
		font-weight: 600;
		text-align: right;
	}

	.ticket-seats {
		display: flex;
		flex-wrap: wrap;
		gap: var(--spacing-xs);
		justify-content: flex-end;
	}

	.seat-badge {
		padding: var(--spacing-xs) var(--spacing-sm);
		background: rgba(102, 126, 234, 0.2);
		border: 1px solid var(--primary);
		border-radius: var(--radius-sm);
		font-size: 0.75rem;
		color: var(--primary);
	}

	.ticket-divider {
		position: relative;
		height: 30px;
		background: repeating-linear-gradient(90deg,
				var(--bg-card) 0px,
				var(--bg-card) 10px,
				transparent 10px,
				transparent 20px);
	}

	.ticket-divider::before,
	.ticket-divider::after {
		content: '';
		position: absolute;
		width: 30px;
		height: 30px;
		background: var(--bg-dark);
		border-radius: 50%;
		top: 50%;
		transform: translateY(-50%);
	}

	.ticket-divider::before {
		left: -15px;
	}

	.ticket-divider::after {
		right: -15px;
	}

	.ticket-footer {
		padding: var(--spacing-xl);
		text-align: center;
		background: rgba(0, 0, 0, 0.2);
	}

	.total-amount {
		font-size: 2rem;
		font-weight: 700;
		color: var(--success);
		margin-bottom: var(--spacing-sm);
	}

	.total-label {
		color: var(--text-secondary);
		font-size: 0.875rem;
	}

	/* QR Placeholder */
	.qr-section {
		display: flex;
		align-items: center;
		justify-content: center;
		gap: var(--spacing-lg);
		padding: var(--spacing-lg);
		margin-top: var(--spacing-md);
		background: rgba(255, 255, 255, 0.05);
		border-radius: var(--radius-md);
	}

	.qr-code {
		width: 80px;
		height: 80px;
		background: white;
		border-radius: var(--radius-sm);
		display: flex;
		align-items: center;
		justify-content: center;
		font-size: 2rem;
		color: var(--bg-dark);
	}

	.qr-text {
		font-size: 0.875rem;
		color: var(--text-secondary);
	}

	/* Actions */
	.receipt-actions {
		display: flex;
		gap: var(--spacing-md);
		margin-top: var(--spacing-2xl);
	}

	.receipt-actions a {
		flex: 1;
		padding: var(--spacing-md);
		border-radius: var(--radius-lg);
		font-weight: 600;
		text-align: center;
		transition: var(--transition-fast);
	}

	.home-btn {
		background: var(--bg-card);
		border: 1px solid rgba(255, 255, 255, 0.2);
		color: var(--text-primary);
	}

	.home-btn:hover {
		background: var(--bg-card-hover);
	}

	.book-more-btn {
		background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
		color: white;
	}

	.book-more-btn:hover {
		transform: translateY(-2px);
		box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
	}

	/* Confetti effect placeholder */
	.confetti {
		position: fixed;
		top: 0;
		left: 0;
		width: 100%;
		height: 100%;
		pointer-events: none;
		z-index: 1000;
	}
</style>

<div class="receipt-container animate-fadeIn">
	<!-- Success Animation -->
	<div class="success-animation">
		<div class="success-icon">
			<i class="fas fa-check"></i>
		</div>
		<h1 class="success-title">Booking Confirmed!</h1>
		<p class="success-subtitle">Your tickets have been booked successfully</p>
	</div>

	<!-- Ticket Card -->
	<div class="ticket-card">
		<div class="ticket-header">
			<img src="images/logo.png" alt="Movie Mania" class="ticket-logo">
			<h2 class="ticket-movie"><?php echo e($movie); ?></h2>
		</div>

		<div class="ticket-body">
			<div class="ticket-row">
				<span class="ticket-label">
					<i class="fas fa-calendar"></i> Date
				</span>
				<span class="ticket-value"><?php echo e($date); ?></span>
			</div>

			<div class="ticket-row">
				<span class="ticket-label">
					<i class="fas fa-clock"></i> Showtime
				</span>
				<span class="ticket-value"><?php echo e($showtime); ?></span>
			</div>

			<div class="ticket-row">
				<span class="ticket-label">
					<i class="fas fa-building"></i> Theatre
				</span>
				<span class="ticket-value"><?php echo e($theatre); ?></span>
			</div>

			<div class="ticket-row">
				<span class="ticket-label">
					<i class="fas fa-map-marker-alt"></i> Location
				</span>
				<span class="ticket-value"><?php echo e($location); ?></span>
			</div>

			<div class="ticket-row">
				<span class="ticket-label">
					<i class="fas fa-couch"></i> Seats
				</span>
				<div class="ticket-seats">
					<?php foreach ($_SESSION['seatings'] as $seat): ?>
						<span class="seat-badge"><?php echo e($seat); ?></span>
					<?php endforeach; ?>
				</div>
			</div>

			<div class="ticket-row">
				<span class="ticket-label">
					<i class="fas fa-user"></i> Booked By
				</span>
				<span class="ticket-value"><?php echo e($username); ?></span>
			</div>
		</div>

		<div class="ticket-divider"></div>

		<div class="ticket-footer">
			<div class="total-label">Total Amount Paid</div>
			<div class="total-amount">RM <?php echo e($amount); ?></div>

			<?php
			// Get the last inserted booking ID
			$lastBookingQry = "SELECT id FROM bookings WHERE username='$username' ORDER BY id DESC LIMIT 1";
			$lastBookingResult = mysqli_query($con, $lastBookingQry);
			$lastBooking = mysqli_fetch_assoc($lastBookingResult);
			$bookingId = $lastBooking['id'] ?? rand(1000, 9999);
			?>

			<div class="qr-section">
				<div id="qrcode" style="background: white; padding: 10px; border-radius: 8px;"></div>
				<div class="qr-text">
					Scan this QR code at the entrance.<br>
					<strong>Ticket ID: #<?php echo $bookingId; ?></strong>
				</div>
			</div>
		</div>
	</div>

	<!-- Actions -->
	<div class="receipt-actions">
		<a href="userdashboard.php" class="home-btn">
			<i class="fas fa-home"></i> Back to Home
		</a>
		<a href="print_ticket.php?id=<?php echo $bookingId; ?>" class="book-more-btn" target="_blank">
			<i class="fas fa-print"></i> Print Ticket
		</a>
	</div>
</div>

<!-- QR Code Library -->
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script>
	// Generate QR code with booking information
	const qrData = JSON.stringify({
		id: <?php echo $bookingId; ?>,
		movie: "<?php echo addslashes($movie); ?>",
		theatre: "<?php echo addslashes($theatre); ?>",
		seats: "<?php echo addslashes($seats); ?>",
		date: "<?php echo addslashes($date); ?>",
		time: "<?php echo addslashes($showtime); ?>",
		user: "<?php echo addslashes($username); ?>"
	});

	new QRCode(document.getElementById("qrcode"), {
		text: qrData,
		width: 100,
		height: 100,
		colorDark: "#000000",
		colorLight: "#ffffff",
		correctLevel: QRCode.CorrectLevel.H
	});

	// Show success toast
	setTimeout(function () {
		showToast('Your tickets have been booked successfully!', 'success');
	}, 500);
</script>

<?php require_once 'includes/footer.php'; ?>