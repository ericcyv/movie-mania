<?php
/**
 * User Dashboard - Movie Mania
 * Main landing page with movie listings
 */
session_start();
$_SESSION['theatre_n'] = null;
$_SESSION['timer'] = null;

// Page configuration
$pageTitle = 'Dashboard';
$showSearch = true;

require_once 'includes/db.php';

// Handle search
$searchMessage = '';
if (isset($_POST['search1'])) {
	$movie = mysqli_real_escape_string($con, $_POST['search']);
	$qry1 = "SELECT Movie_id FROM movies WHERE Movie_Name LIKE '%$movie%'";
	$result = mysqli_query($con, $qry1);
	if (mysqli_num_rows($result) > 0) {
		$row = mysqli_fetch_array($result);
		$_SESSION['mid'] = $row['Movie_id'];
		header('location:mdetails.php');
		exit();
	} else {
		$_SESSION['noid'] = $movie;
		header('location:mdetails.php');
		exit();
	}
}

// Fetch all movies
$movies = [];
$qry = "SELECT * FROM movies";
$result = mysqli_query($con, $qry);
while ($row = mysqli_fetch_assoc($result)) {
	$movies[] = $row;
}

// Fetch user bookings if logged in
$bookings = [];
if (isLoggedIn()) {
	$user = mysqli_real_escape_string($con, $_SESSION['name']);
	$qry = "SELECT * FROM bookings WHERE username='$user' ORDER BY id DESC LIMIT 5";
	$result = mysqli_query($con, $qry);
	while ($row = mysqli_fetch_assoc($result)) {
		$bookings[] = $row;
	}
}

// Fetch weather data
require_once 'includes/weather.php';
$weather = Weather::getFormattedWeather('Kota Kinabalu', 'MY');

require_once 'includes/header.php';
?>

<!-- Custom Styles -->
<style>
	.dashboard-layout {
		display: grid;
		grid-template-columns: 1fr 320px;
		gap: var(--spacing-xl);
	}

	@media (max-width: 992px) {
		.dashboard-layout {
			grid-template-columns: 1fr;
		}
	}

	/* Sidebar */
	.sidebar {
		position: sticky;
		top: 90px;
		height: fit-content;
	}

	.sidebar-card {
		background: var(--bg-card);
		backdrop-filter: blur(20px);
		border: 1px solid rgba(255, 255, 255, 0.1);
		border-radius: var(--radius-xl);
		padding: var(--spacing-xl);
	}

	.profile-section {
		text-align: center;
		margin-bottom: var(--spacing-xl);
	}

	.profile-avatar {
		width: 100px;
		height: 100px;
		border-radius: 50%;
		background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
		display: flex;
		align-items: center;
		justify-content: center;
		margin: 0 auto var(--spacing-md);
		font-size: 2.5rem;
	}

	.profile-name {
		font-size: 1.25rem;
		font-weight: 600;
		margin-bottom: var(--spacing-xs);
	}

	.profile-email {
		color: var(--text-secondary);
		font-size: 0.875rem;
	}

	.bookings-section h4 {
		font-size: 0.875rem;
		color: var(--text-secondary);
		text-transform: uppercase;
		letter-spacing: 0.05em;
		margin-bottom: var(--spacing-md);
	}

	.booking-item {
		background: rgba(255, 255, 255, 0.05);
		border-radius: var(--radius-md);
		padding: var(--spacing-md);
		margin-bottom: var(--spacing-sm);
	}

	.booking-movie {
		font-weight: 600;
		margin-bottom: var(--spacing-xs);
	}

	.booking-details {
		font-size: 0.75rem;
		color: var(--text-secondary);
	}

	.guest-notice {
		text-align: center;
		padding: var(--spacing-xl);
	}

	.guest-notice i {
		font-size: 2.5rem;
		color: var(--text-muted);
		margin-bottom: var(--spacing-md);
	}

	.guest-notice p {
		color: var(--text-secondary);
		margin-bottom: var(--spacing-lg);
	}

	/* Movie Grid */
	.movies-grid {
		display: grid;
		grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
		gap: var(--spacing-lg);
	}

	.movie-card {
		position: relative;
		border-radius: var(--radius-lg);
		overflow: hidden;
		background: var(--bg-card);
		transition: var(--transition-normal);
	}

	.movie-card:hover {
		transform: translateY(-8px);
		box-shadow: var(--shadow-xl);
	}

	.movie-poster {
		width: 100%;
		aspect-ratio: 2/3;
		object-fit: cover;
	}

	.movie-info {
		position: absolute;
		bottom: 0;
		left: 0;
		right: 0;
		padding: var(--spacing-lg);
		background: linear-gradient(to top, rgba(0, 0, 0, 0.95) 0%, transparent 100%);
	}

	.movie-title {
		font-size: 1rem;
		font-weight: 600;
		margin-bottom: var(--spacing-xs);
	}

	.movie-genre {
		font-size: 0.75rem;
		color: var(--primary);
	}

	.movie-overlay {
		position: absolute;
		inset: 0;
		background: rgba(0, 0, 0, 0.7);
		display: flex;
		align-items: center;
		justify-content: center;
		opacity: 0;
		transition: var(--transition-normal);
	}

	.movie-card:hover .movie-overlay {
		opacity: 1;
	}

	/* Action Buttons */
	.action-buttons {
		display: flex;
		gap: var(--spacing-md);
		margin-bottom: var(--spacing-2xl);
	}

	.action-btn {
		flex: 1;
		padding: var(--spacing-lg);
		background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
		border-radius: var(--radius-lg);
		color: white;
		font-weight: 600;
		font-size: 1rem;
		display: flex;
		align-items: center;
		justify-content: center;
		gap: var(--spacing-sm);
		transition: var(--transition-normal);
		box-shadow: 0 4px 20px rgba(102, 126, 234, 0.3);
	}

	.action-btn:hover {
		transform: translateY(-2px);
		box-shadow: 0 8px 30px rgba(102, 126, 234, 0.4);
	}

	.action-btn.secondary {
		background: var(--bg-card);
		border: 1px solid rgba(255, 255, 255, 0.1);
		box-shadow: none;
	}

	.action-btn.secondary:hover {
		background: var(--bg-card-hover);
		box-shadow: var(--shadow-md);
	}
</style>

<div class="container">
	<!-- Hero Section with Weather -->
	<div class="hero animate-fadeIn" style="position: relative;">
		<div class="hero-content">
			<h1 class="hero-title">Welcome to <span class="text-gradient">Movie Mania</span></h1>
			<p class="hero-subtitle">Book your favorite movies at UMSKAL's premier cinema</p>
		</div>
		
		<?php if ($weather): ?>
		<!-- Weather Widget -->
		<div class="weather-widget" style="
			position: absolute;
			top: 20px;
			right: 20px;
			background: rgba(255,255,255,0.1);
			backdrop-filter: blur(10px);
			border: 1px solid rgba(255,255,255,0.2);
			border-radius: 16px;
			padding: 12px 20px;
			display: flex;
			align-items: center;
			gap: 12px;
		">
			<img src="<?php echo e($weather['icon']); ?>" alt="Weather" style="width: 50px; height: 50px;">
			<div>
				<div style="font-size: 1.5rem; font-weight: 700;"><?php echo $weather['temp']; ?>°C</div>
				<div style="font-size: 0.75rem; color: var(--text-secondary);">
					<?php echo e($weather['description']); ?><br>
					📍 <?php echo e($weather['city']); ?>
				</div>
			</div>
		</div>
		<?php endif; ?>
	</div>

	<div class="dashboard-layout">
		<!-- Main Content -->
		<div class="main-area">
			<!-- Action Buttons -->
			<div class="action-buttons">
				<a href="booking.php" class="action-btn">
					<i class="fas fa-ticket"></i>
					Book Now
				</a>
				<a href="upcomingmovies.php" class="action-btn secondary">
					<i class="fas fa-film"></i>
					Upcoming Movies
				</a>
			</div>

			<!-- Now Showing -->
			<div class="section-header">
				<h2 class="section-title">Now Showing</h2>
			</div>

			<div class="movies-grid">
				<?php foreach ($movies as $movie):
					$posterUrl = $movie['poster'];
					// Check if it's an external URL or local file
					if (!empty($posterUrl) && (strpos($posterUrl, 'http://') === 0 || strpos($posterUrl, 'https://') === 0)) {
						$posterSrc = $posterUrl;
					} else {
						$posterSrc = 'Image/' . $posterUrl;
					}
					?>
					<a href="mdetails.php?id=<?php echo e($movie['Movie_id']); ?>" class="movie-card">
						<img src="<?php echo e($posterSrc); ?>" alt="<?php echo e($movie['Movie_Name']); ?>"
							class="movie-poster" onerror="this.src='Images/placeholder.png'">
						<div class="movie-info">
							<h3 class="movie-title"><?php echo e($movie['Movie_Name']); ?></h3>
							<span class="movie-genre"><?php echo e($movie['type']); ?></span>
						</div>
						<div class="movie-overlay">
							<span class="btn btn-primary">View Details</span>
						</div>
					</a>
				<?php endforeach; ?>
			</div>
		</div>

		<!-- Sidebar -->
		<aside class="sidebar">
			<div class="sidebar-card">
				<?php if (isLoggedIn()): ?>
					<div class="profile-section">
						<div class="profile-avatar">
							<i class="fas fa-user"></i>
						</div>
						<h3 class="profile-name"><?php echo e($_SESSION['name']); ?></h3>
						<p class="profile-email"><?php echo e($_SESSION['email'] ?? ''); ?></p>
					</div>

					<div class="bookings-section">
						<h4>Recent Bookings</h4>
						<?php if (count($bookings) > 0): ?>
							<?php foreach ($bookings as $booking): ?>
								<div class="booking-item">
									<div class="booking-movie"><?php echo e($booking['movie']); ?></div>
									<div class="booking-details">
										<div><i class="fas fa-building"></i> <?php echo e($booking['theatre']); ?></div>
										<div><i class="fas fa-map-marker-alt"></i> <?php echo e($booking['location']); ?></div>
										<div><i class="fas fa-calendar"></i> <?php echo e($booking['date']); ?> &bull; <i
												class="fas fa-clock"></i> <?php echo e($booking['movie_time']); ?></div>
										<div><i class="fas fa-chair"></i> Seats:
											<strong><?php echo e($booking['seats']); ?></strong>
										</div>
										<div class="booking-amount"><i class="fas fa-receipt"></i> RM
											<?php echo e($booking['amount']); ?>
										</div>
									</div>
								</div>
							<?php endforeach; ?>
						<?php else: ?>
							<p class="text-muted text-center">No bookings yet</p>
						<?php endif; ?>
					</div>
				<?php else: ?>
					<div class="guest-notice">
						<i class="fas fa-user-lock"></i>
						<p>Sign in to book tickets and view your booking history</p>
						<a href="login.php" class="btn btn-primary btn-lg">
							<i class="fas fa-sign-in-alt"></i> Sign In
						</a>
					</div>
				<?php endif; ?>
			</div>
		</aside>
	</div>
</div>

<?php require_once 'includes/footer.php'; ?>