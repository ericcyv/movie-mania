<?php
/**
 * Booking Page - Movie Mania
 * Select movie, location, theatre and showtime
 */
session_start();
$pageTitle = 'Book Tickets';
$showBackButton = true;

require_once 'includes/db.php';

// Initialize variables
$currentStep = 1;
$loc = null;
$mov = null;
$theatres = [];

// Handle movie/location selection
if (isset($_POST['loc']) && isset($_POST['mov'])) {
	$loc = mysqli_real_escape_string($con, $_POST['loc']);
	$mov = mysqli_real_escape_string($con, $_POST['mov']);
	$_SESSION['movie_n'] = $mov;
	$_SESSION['location'] = $loc;
	$currentStep = 2;

	// Get theatres for selected movie and location
	$qry = "SELECT Theatre_name, time1, time2, time3, time4, time5 
            FROM theatres 
            WHERE Location='$loc' AND Movie_Name='$mov'";
	$result = mysqli_query($con, $qry);
	while ($row = mysqli_fetch_assoc($result)) {
		$theatres[] = $row;
	}
}

// Handle theatre/time selection
if (isset($_POST['submit3'])) {
	if (!isLoggedIn()) {
		$message = "Please login to book tickets";
		$messageType = "error";
		$redirectToLogin = true;
	} elseif (isset($_POST['theatre']) && isset($_POST['time'])) {
		$theatre = mysqli_real_escape_string($con, $_POST['theatre']);
		$time = mysqli_real_escape_string($con, $_POST['time']);
		$_SESSION['theatre_n'] = $theatre;
		$_SESSION['timer'] = $time;
		header('Location: ticket.php');
		exit();
	} else {
		$message = "Please select a theatre and showtime";
		$messageType = "warning";
	}
}

// Fetch movies for dropdown
$movies = [];
$qry = "SELECT * FROM movies WHERE Release_date <= CURDATE()";
$result = mysqli_query($con, $qry);
while ($row = mysqli_fetch_assoc($result)) {
	$movies[] = $row;
}

// Fetch locations for dropdown
$locations = [];
$qry = "SELECT DISTINCT Location FROM theatres";
$result = mysqli_query($con, $qry);
while ($row = mysqli_fetch_assoc($result)) {
	$locations[] = $row['Location'];
}

require_once 'includes/header.php';
?>

<style>
	.booking-container {
		max-width: 900px;
		margin: 0 auto;
	}

	.page-header {
		text-align: center;
		margin-bottom: var(--spacing-2xl);
	}

	.page-header h1 {
		font-size: 2.5rem;
		margin-bottom: var(--spacing-sm);
	}

	.page-header p {
		color: var(--text-secondary);
	}

	/* Step Indicator */
	.steps {
		display: flex;
		justify-content: center;
		gap: var(--spacing-md);
		margin-bottom: var(--spacing-2xl);
	}

	.step {
		display: flex;
		align-items: center;
		gap: var(--spacing-sm);
		padding: var(--spacing-sm) var(--spacing-lg);
		background: var(--bg-card);
		border-radius: var(--radius-full);
		color: var(--text-secondary);
		font-size: 0.875rem;
	}

	.step.active {
		background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
		color: white;
	}

	.step.completed {
		background: var(--success);
		color: white;
	}

	.step-number {
		width: 24px;
		height: 24px;
		display: flex;
		align-items: center;
		justify-content: center;
		background: rgba(255, 255, 255, 0.2);
		border-radius: 50%;
		font-weight: 600;
	}

	/* Selection Card */
	.selection-card {
		background: var(--bg-card);
		backdrop-filter: blur(20px);
		border: 1px solid rgba(255, 255, 255, 0.1);
		border-radius: var(--radius-xl);
		padding: var(--spacing-2xl);
	}

	.selection-grid {
		display: grid;
		grid-template-columns: 1fr 1fr;
		gap: var(--spacing-lg);
		margin-bottom: var(--spacing-xl);
	}

	@media (max-width: 600px) {
		.selection-grid {
			grid-template-columns: 1fr;
		}
	}

	.form-group label {
		display: block;
		color: var(--text-secondary);
		font-size: 0.875rem;
		margin-bottom: var(--spacing-sm);
	}

	.form-select {
		width: 100%;
		padding: var(--spacing-md);
		background: rgba(255, 255, 255, 0.05);
		border: 1px solid rgba(255, 255, 255, 0.15);
		border-radius: var(--radius-md);
		color: var(--text-primary);
		font-size: 1rem;
		cursor: pointer;
		appearance: none;
		background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='%23ffffff' stroke-width='2'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
		background-repeat: no-repeat;
		background-position: right 12px center;
	}

	.form-select:focus {
		outline: none;
		border-color: var(--primary);
		box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.2);
	}

	.form-select option {
		background: var(--bg-dark);
		color: var(--text-primary);
	}

	.submit-btn {
		display: flex;
		align-items: center;
		justify-content: center;
		gap: var(--spacing-sm);
		width: 100%;
		padding: var(--spacing-md) var(--spacing-xl);
		background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
		border: none;
		border-radius: var(--radius-lg);
		color: white;
		font-size: 1rem;
		font-weight: 600;
		cursor: pointer;
		transition: var(--transition-normal);
	}

	.submit-btn:hover {
		transform: translateY(-2px);
		box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
	}

	/* Theatre Selection */
	.selection-info {
		display: flex;
		gap: var(--spacing-lg);
		margin-bottom: var(--spacing-xl);
	}

	.info-badge {
		display: flex;
		align-items: center;
		gap: var(--spacing-sm);
		padding: var(--spacing-sm) var(--spacing-md);
		background: rgba(102, 126, 234, 0.1);
		border: 1px solid rgba(102, 126, 234, 0.3);
		border-radius: var(--radius-full);
		color: var(--primary);
		font-size: 0.875rem;
	}

	/* Theatre Cards */
	.theatre-list {
		display: flex;
		flex-direction: column;
		gap: var(--spacing-md);
	}

	.theatre-card {
		background: rgba(255, 255, 255, 0.03);
		border: 1px solid rgba(255, 255, 255, 0.1);
		border-radius: var(--radius-lg);
		padding: var(--spacing-lg);
		transition: var(--transition-fast);
	}

	.theatre-card:hover {
		background: rgba(255, 255, 255, 0.05);
		border-color: rgba(255, 255, 255, 0.2);
	}

	.theatre-header {
		display: flex;
		align-items: center;
		gap: var(--spacing-md);
		margin-bottom: var(--spacing-md);
	}

	.theatre-radio {
		width: 20px;
		height: 20px;
		accent-color: var(--primary);
	}

	.theatre-name {
		font-weight: 600;
		font-size: 1.125rem;
	}

	.showtimes {
		display: flex;
		flex-wrap: wrap;
		gap: var(--spacing-sm);
		margin-left: 32px;
	}

	.showtime-btn {
		position: relative;
	}

	.showtime-btn input {
		position: absolute;
		opacity: 0;
	}

	.showtime-btn label {
		display: block;
		padding: var(--spacing-sm) var(--spacing-md);
		background: var(--bg-card);
		border: 1px solid rgba(255, 255, 255, 0.15);
		border-radius: var(--radius-md);
		color: var(--text-secondary);
		font-size: 0.875rem;
		cursor: pointer;
		transition: var(--transition-fast);
	}

	.showtime-btn input:checked+label {
		background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
		border-color: transparent;
		color: white;
	}

	.showtime-btn label:hover {
		border-color: var(--primary);
	}

	/* No Results */
	.no-results {
		text-align: center;
		padding: var(--spacing-2xl);
		color: var(--text-secondary);
	}

	.no-results i {
		font-size: 3rem;
		color: var(--text-muted);
		margin-bottom: var(--spacing-md);
	}
</style>

<div class="booking-container">
	<div class="page-header">
		<h1>Book Tickets</h1>
		<p>Select your movie, location, and showtime</p>
	</div>

	<!-- Step Indicator -->
	<div class="steps">
		<div class="step <?php echo $currentStep >= 1 ? ($currentStep > 1 ? 'completed' : 'active') : ''; ?>">
			<span class="step-number"><?php echo $currentStep > 1 ? '<i class="fas fa-check"></i>' : '1'; ?></span>
			<span>Select Movie</span>
		</div>
		<div class="step <?php echo $currentStep >= 2 ? 'active' : ''; ?>">
			<span class="step-number">2</span>
			<span>Choose Showtime</span>
		</div>
		<div class="step">
			<span class="step-number">3</span>
			<span>Select Seats</span>
		</div>
	</div>

	<?php if ($currentStep == 1): ?>
		<!-- Step 1: Select Movie & Location -->
		<div class="selection-card animate-fadeInUp">
			<form method="post">
				<div class="selection-grid">
					<div class="form-group">
						<label for="movie">Select Movie</label>
						<select name="mov" id="movie" class="form-select" required>
							<option value="" disabled selected>Choose a movie...</option>
							<?php foreach ($movies as $movie): ?>
								<option value="<?php echo e($movie['Movie_Name']); ?>">
									<?php echo e($movie['Movie_Name']); ?>
								</option>
							<?php endforeach; ?>
						</select>
					</div>

					<div class="form-group">
						<label for="location">Select Location</label>
						<select name="loc" id="location" class="form-select" required>
							<option value="" disabled selected>Choose a location...</option>
							<?php foreach ($locations as $location): ?>
								<option value="<?php echo e($location); ?>">
									<?php echo e($location); ?>
								</option>
							<?php endforeach; ?>
						</select>
					</div>
				</div>

				<button type="submit" name="search_show" class="submit-btn">
					<i class="fas fa-search"></i>
					Find Showtimes
				</button>
			</form>
		</div>

	<?php elseif ($currentStep == 2): ?>
		<!-- Step 2: Select Theatre & Time -->
		<div class="selection-card animate-fadeInUp">
			<div class="selection-info">
				<div class="info-badge">
					<i class="fas fa-film"></i>
					<?php echo e($mov); ?>
				</div>
				<div class="info-badge">
					<i class="fas fa-map-marker-alt"></i>
					<?php echo e($loc); ?>
				</div>
			</div>

			<?php if (count($theatres) > 0): ?>
				<form method="post">
					<input type="hidden" name="loc" value="<?php echo e($loc); ?>">
					<input type="hidden" name="mov" value="<?php echo e($mov); ?>">

					<div class="theatre-list">
						<?php foreach ($theatres as $index => $theatre): ?>
							<div class="theatre-card">
								<div class="theatre-header">
									<input type="radio" name="theatre" value="<?php echo e($theatre['Theatre_name']); ?>"
										id="theatre_<?php echo $index; ?>" class="theatre-radio" required>
									<label for="theatre_<?php echo $index; ?>" class="theatre-name">
										<?php echo e($theatre['Theatre_name']); ?>
									</label>
								</div>

								<div class="showtimes">
									<?php for ($i = 1; $i <= 5; $i++): ?>
										<?php if (!empty($theatre["time$i"])): ?>
											<div class="showtime-btn">
												<input type="radio" name="time" value="<?php echo e($theatre["time$i"]); ?>"
													id="time_<?php echo $index; ?>_<?php echo $i; ?>" required>
												<label for="time_<?php echo $index; ?>_<?php echo $i; ?>">
													<?php echo e($theatre["time$i"]); ?>
												</label>
											</div>
										<?php endif; ?>
									<?php endfor; ?>
								</div>
							</div>
						<?php endforeach; ?>
					</div>

					<button type="submit" name="submit3" class="submit-btn" style="margin-top: var(--spacing-xl);">
						<i class="fas fa-arrow-right"></i>
						Continue to Seat Selection
					</button>
				</form>

				<div style="text-align: center; margin-top: var(--spacing-lg);">
					<a href="booking.php" class="btn btn-secondary">
						<i class="fas fa-arrow-left"></i>
						Change Selection
					</a>
				</div>

			<?php else: ?>
				<div class="no-results">
					<i class="fas fa-calendar-times"></i>
					<h3>No Showtimes Available</h3>
					<p>Sorry, there are no showtimes available for this movie at this location.</p>
					<a href="booking.php" class="btn btn-primary" style="margin-top: var(--spacing-lg);">
						<i class="fas fa-arrow-left"></i>
						Try Different Selection
					</a>
				</div>
			<?php endif; ?>
		</div>
	<?php endif; ?>
</div>

<?php if (isset($redirectToLogin) && $redirectToLogin): ?>
	<script>
		setTimeout(function () {
			window.location.href = 'login.php';
		}, 2000);
	</script>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>