<?php
/**
 * Admin Dashboard - Movie Mania
 * Main dashboard with stats and quick actions
 */
session_start();
$pageTitle = 'Dashboard';

include('dbcon.php');

// Get stats
$usersCount = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) as count FROM users"))['count'];
$moviesCount = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) as count FROM movies"))['count'];
$theatresCount = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) as count FROM theatres"))['count'];
$timingsCount = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) as count FROM timings"))['count'];
$bookingsCount = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) as count FROM bookings"))['count'];

// Get recent bookings
$recentBookings = [];
$result = mysqli_query($con, "SELECT * FROM bookings ORDER BY id DESC LIMIT 5");
while ($row = mysqli_fetch_assoc($result)) {
	$recentBookings[] = $row;
}

require_once 'includes/admin_header.php';
?>

<!-- Stats Grid -->
<div class="stats-grid">
	<div class="stat-card">
		<div class="stat-icon users">
			<i class="fas fa-users"></i>
		</div>
		<div class="stat-info">
			<h3><?php echo $usersCount; ?></h3>
			<p>Total Users</p>
		</div>
	</div>

	<div class="stat-card">
		<div class="stat-icon movies">
			<i class="fas fa-film"></i>
		</div>
		<div class="stat-info">
			<h3><?php echo $moviesCount; ?></h3>
			<p>Movies</p>
		</div>
	</div>

	<div class="stat-card">
		<div class="stat-icon theatres">
			<i class="fas fa-building"></i>
		</div>
		<div class="stat-info">
			<h3><?php echo $theatresCount; ?></h3>
			<p>Theatre Shows</p>
		</div>
	</div>

	<div class="stat-card">
		<div class="stat-icon timings">
			<i class="fas fa-ticket-alt"></i>
		</div>
		<div class="stat-info">
			<h3><?php echo $bookingsCount; ?></h3>
			<p>Total Bookings</p>
		</div>
	</div>
</div>

<!-- Quick Actions -->
<div class="card" style="margin-bottom: 32px;">
	<div class="card-header">
		<h2 class="card-title"><i class="fas fa-bolt"></i> Quick Actions</h2>
	</div>
	<div class="quick-actions">
		<a href="movie.php" class="action-card">
			<i class="fas fa-plus-circle"></i>
			<span>Add Movie</span>
		</a>
		<a href="theatres.php" class="action-card">
			<i class="fas fa-calendar-plus"></i>
			<span>Add Show</span>
		</a>
		<a href="timings.php" class="action-card">
			<i class="fas fa-clock"></i>
			<span>Manage Timings</span>
		</a>
		<a href="users.php" class="action-card">
			<i class="fas fa-user-cog"></i>
			<span>View Users</span>
		</a>
	</div>
</div>

<!-- Recent Bookings -->
<div class="card">
	<div class="card-header">
		<h2 class="card-title"><i class="fas fa-history"></i> Recent Bookings</h2>
	</div>

	<?php if (count($recentBookings) > 0): ?>
		<table class="data-table">
			<thead>
				<tr>
					<th>User</th>
					<th>Movie</th>
					<th>Theatre</th>
					<th>Date</th>
					<th>Time</th>
					<th>Seats</th>
					<th>Amount</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($recentBookings as $booking): ?>
					<tr>
						<td><strong><?php echo htmlspecialchars($booking['username']); ?></strong></td>
						<td><?php echo htmlspecialchars($booking['movie']); ?></td>
						<td><?php echo htmlspecialchars($booking['theatre']); ?></td>
						<td><?php echo htmlspecialchars($booking['date']); ?></td>
						<td><?php echo htmlspecialchars($booking['movie_time']); ?></td>
						<td><span class="badge badge-success"><?php echo htmlspecialchars($booking['seats']); ?></span></td>
						<td><strong>RM <?php echo htmlspecialchars($booking['amount']); ?></strong></td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	<?php else: ?>
		<div class="empty-state">
			<i class="fas fa-inbox"></i>
			<h3>No Bookings Yet</h3>
			<p>Bookings will appear here when users make reservations</p>
		</div>
	<?php endif; ?>
</div>

<?php require_once 'includes/admin_footer.php'; ?>