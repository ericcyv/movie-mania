<?php
/**
 * Admin - Theatres Management - Movie Mania
 */
session_start();
$pageTitle = 'Theatres';

include('dbcon.php');

$message = '';
$messageType = '';

// Include db.php for security functions
require_once 'includes/db.php';

// Handle delete (POST only with CSRF)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
	if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
		$message = 'Invalid security token';
		$messageType = 'error';
	} else {
		$delid = mysqli_real_escape_string($con, $_POST['delete_id']);
		mysqli_query($con, "DELETE FROM theatres WHERE Theatre_id='$delid'");
		$message = 'Theatre show deleted successfully';
		$messageType = 'success';
	}
}

// Handle insert
if (isset($_POST['submit'])) {
	$theatre = mysqli_real_escape_string($con, $_POST['theatre']);
	$movie = mysqli_real_escape_string($con, $_POST['movie_name']);
	$location = mysqli_real_escape_string($con, $_POST['location']);
	$time1 = mysqli_real_escape_string($con, $_POST['time1']);
	$time2 = mysqli_real_escape_string($con, $_POST['time2']);
	$time3 = mysqli_real_escape_string($con, $_POST['time3']);
	$time4 = mysqli_real_escape_string($con, $_POST['time4']);
	$time5 = mysqli_real_escape_string($con, $_POST['time5']);

	// Check duplicate
	$qry = "SELECT * FROM theatres WHERE Theatre_Name='$theatre' AND Movie_Name='$movie' AND Location='$location'";
	$result = mysqli_query($con, $qry);

	if (mysqli_num_rows($result) > 0) {
		$message = 'This show already exists. Please update if needed.';
		$messageType = 'warning';
	} else {
		$qry = "INSERT INTO theatres (Theatre_Name, Movie_Name, Location, time1, time2, time3, time4, time5) 
                VALUES ('$theatre', '$movie', '$location', '$time1', '$time2', '$time3', '$time4', '$time5')";

		if (mysqli_query($con, $qry)) {
			$message = 'Theatre show added successfully';
			$messageType = 'success';
		} else {
			$message = 'Error adding show: ' . mysqli_error($con);
			$messageType = 'danger';
		}
	}
}

// Handle update notification
if (isset($_SESSION['updated2']) && $_SESSION['updated2']) {
	$message = 'Theatre show updated successfully';
	$messageType = 'success';
	$_SESSION['updated2'] = NULL;
}

// Get all theatres
$theatres = [];
$result = mysqli_query($con, "SELECT * FROM theatres ORDER BY Theatre_id DESC");
while ($row = mysqli_fetch_assoc($result)) {
	$theatres[] = $row;
}

// Get movies for dropdown
$moviesList = [];
$result = mysqli_query($con, "SELECT Movie_Name FROM movies ORDER BY Movie_Name");
while ($row = mysqli_fetch_assoc($result)) {
	$moviesList[] = $row['Movie_Name'];
}

require_once 'includes/admin_header.php';
?>

<?php if ($message): ?>
	<div class="alert alert-<?php echo $messageType; ?>">
		<i
			class="fas fa-<?php echo $messageType === 'success' ? 'check-circle' : ($messageType === 'danger' ? 'exclamation-circle' : 'exclamation-triangle'); ?>"></i>
		<?php echo htmlspecialchars($message); ?>
	</div>
<?php endif; ?>

<div class="card">
	<div class="card-header">
		<h2 class="card-title"><i class="fas fa-building"></i> Theatre Shows (<?php echo count($theatres); ?>)</h2>
		<button class="btn btn-primary" onclick="openModal('addTheatreModal')">
			<i class="fas fa-plus"></i> Add Show
		</button>
	</div>

	<?php if (count($theatres) > 0): ?>
		<table class="data-table">
			<thead>
				<tr>
					<th>#</th>
					<th>Theatre</th>
					<th>Movie</th>
					<th>Location</th>
					<th>Showtimes</th>
					<th>Actions</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($theatres as $index => $theatre): ?>
					<tr>
						<td><?php echo $index + 1; ?></td>
						<td><strong><?php echo htmlspecialchars($theatre['Theatre_Name']); ?></strong></td>
						<td><?php echo htmlspecialchars($theatre['Movie_Name']); ?></td>
						<td>
							<span class="badge badge-success">
								<i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($theatre['Location']); ?>
							</span>
						</td>
						<td>
							<?php
							$times = array_filter([$theatre['time1'], $theatre['time2'], $theatre['time3'], $theatre['time4'], $theatre['time5']]);
							foreach ($times as $time): ?>
								<span class="badge badge-warning" style="margin: 2px;"><?php echo htmlspecialchars($time); ?></span>
							<?php endforeach; ?>
						</td>
						<td>
							<div style="display: flex; gap: 8px;">
								<a href="theatre_edit.php?eid=<?php echo $theatre['Theatre_id']; ?>" class="btn-icon edit">
									<i class="fas fa-edit"></i>
								</a>
								<form method="POST" style="display:inline"
									onsubmit="return confirm('Are you sure you want to delete this show?')">
									<input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
									<input type="hidden" name="delete_id" value="<?php echo $theatre['Theatre_id']; ?>">
									<button type="submit" class="btn-icon delete">
										<i class="fas fa-trash"></i>
									</button>
								</form>
							</div>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	<?php else: ?>
		<div class="empty-state">
			<i class="fas fa-building"></i>
			<h3>No Theatre Shows Found</h3>
			<p>Add your first theatre show to get started</p>
			<button class="btn btn-primary mt-4" onclick="openModal('addTheatreModal')">
				<i class="fas fa-plus"></i> Add Show
			</button>
		</div>
	<?php endif; ?>
</div>

<!-- Add Theatre Modal -->
<div class="modal-overlay" id="addTheatreModal">
	<div class="modal-content">
		<div class="modal-header">
			<h3 class="modal-title"><i class="fas fa-plus-circle"></i> Add Theatre Show</h3>
			<button class="modal-close" onclick="closeModal('addTheatreModal')">
				<i class="fas fa-times"></i>
			</button>
		</div>
		<form action="theatres.php" method="post">
			<div class="modal-body">
				<div class="form-group">
					<label class="form-label">Theatre Name *</label>
					<input type="text" name="theatre" class="form-input" placeholder="e.g., GSC AEON Bukit Tinggi"
						required>
				</div>

				<div class="form-group">
					<label class="form-label">Movie *</label>
					<select name="movie_name" class="form-select" required>
						<option value="">Select a movie...</option>
						<?php foreach ($moviesList as $movie): ?>
							<option value="<?php echo htmlspecialchars($movie); ?>"><?php echo htmlspecialchars($movie); ?>
							</option>
						<?php endforeach; ?>
					</select>
				</div>

				<div class="form-group">
					<label class="form-label">Location *</label>
					<input type="text" name="location" class="form-input" placeholder="e.g., Kuala Lumpur" required>
				</div>

				<div class="form-grid">
					<div class="form-group">
						<label class="form-label">Time 1</label>
						<input type="time" name="time1" class="form-input">
					</div>
					<div class="form-group">
						<label class="form-label">Time 2</label>
						<input type="time" name="time2" class="form-input">
					</div>
					<div class="form-group">
						<label class="form-label">Time 3</label>
						<input type="time" name="time3" class="form-input">
					</div>
					<div class="form-group">
						<label class="form-label">Time 4</label>
						<input type="time" name="time4" class="form-input">
					</div>
					<div class="form-group">
						<label class="form-label">Time 5</label>
						<input type="time" name="time5" class="form-input">
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" onclick="closeModal('addTheatreModal')">Cancel</button>
				<button type="submit" name="submit" class="btn btn-primary">
					<i class="fas fa-save"></i> Save Show
				</button>
			</div>
		</form>
	</div>
</div>

<?php require_once 'includes/admin_footer.php'; ?>