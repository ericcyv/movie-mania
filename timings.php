<?php
/**
 * Admin - Timings Management - Movie Mania
 */
session_start();
$pageTitle = 'Timings';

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
		mysqli_query($con, "DELETE FROM timings WHERE id='$delid'");
		$message = 'Timing deleted successfully';
		$messageType = 'success';
	}
}

// Handle insert
if (isset($_POST['submit'])) {
	$time = mysqli_real_escape_string($con, $_POST['time']);
	$theatre = mysqli_real_escape_string($con, $_POST['theatre']);
	$grate = mysqli_real_escape_string($con, $_POST['grate']);
	$srate = mysqli_real_escape_string($con, $_POST['srate']);
	$seats = mysqli_real_escape_string($con, $_POST['seats']);

	// Check duplicate
	$qry = "SELECT * FROM timings WHERE Theatre_Name='$theatre' AND showtime='$time'";
	$result = mysqli_query($con, $qry);

	if (mysqli_num_rows($result) > 0) {
		$message = 'This timing already exists. Please update if needed.';
		$messageType = 'warning';
	} else {
		$qry = "INSERT INTO timings (showtime, Theatre_Name, ticket_rate_Gold, ticket_rate_Silver, seats) 
                VALUES ('$time', '$theatre', '$grate', '$srate', '$seats')";

		if (mysqli_query($con, $qry)) {
			$message = 'Timing added successfully';
			$messageType = 'success';
		} else {
			$message = 'Error adding timing: ' . mysqli_error($con);
			$messageType = 'danger';
		}
	}
}

// Handle update notification
if (isset($_SESSION['updated3']) && $_SESSION['updated3']) {
	$message = 'Timing updated successfully';
	$messageType = 'success';
	$_SESSION['updated3'] = NULL;
}

// Get all timings
$timings = [];
$result = mysqli_query($con, "SELECT * FROM timings ORDER BY id DESC");
while ($row = mysqli_fetch_assoc($result)) {
	$timings[] = $row;
}

// Get unique theatres for dropdown
$theatresList = [];
$result = mysqli_query($con, "SELECT DISTINCT Theatre_Name FROM theatres ORDER BY Theatre_Name");
while ($row = mysqli_fetch_assoc($result)) {
	$theatresList[] = $row['Theatre_Name'];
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
		<h2 class="card-title"><i class="fas fa-clock"></i> Timings & Pricing (<?php echo count($timings); ?>)</h2>
		<button class="btn btn-primary" onclick="openModal('addTimingModal')">
			<i class="fas fa-plus"></i> Add Timing
		</button>
	</div>

	<?php if (count($timings) > 0): ?>
		<table class="data-table">
			<thead>
				<tr>
					<th>#</th>
					<th>Showtime</th>
					<th>Theatre</th>
					<th>Gold Rate</th>
					<th>Silver Rate</th>
					<th>Seats</th>
					<th>Actions</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($timings as $index => $timing): ?>
					<tr>
						<td><?php echo $index + 1; ?></td>
						<td>
							<span class="badge badge-warning">
								<i class="fas fa-clock"></i> <?php echo htmlspecialchars($timing['showtime']); ?>
							</span>
						</td>
						<td><strong><?php echo htmlspecialchars($timing['Theatre_Name']); ?></strong></td>
						<td style="color: #fbbf24;">
							<i class="fas fa-crown"></i> RM <?php echo htmlspecialchars($timing['ticket_rate_Gold']); ?>
						</td>
						<td style="color: #c0c0c0;">
							<i class="fas fa-star"></i> RM <?php echo htmlspecialchars($timing['ticket_rate_Silver']); ?>
						</td>
						<td>
							<span
								class="badge badge-<?php echo $timing['seats'] > 20 ? 'success' : ($timing['seats'] > 0 ? 'warning' : 'danger'); ?>">
								<?php echo htmlspecialchars($timing['seats']); ?> seats
							</span>
						</td>
						<td>
							<div style="display: flex; gap: 8px;">
								<a href="edit_timings.php?eid=<?php echo $timing['id']; ?>" class="btn-icon edit">
									<i class="fas fa-edit"></i>
								</a>
								<form method="POST" style="display:inline"
									onsubmit="return confirm('Are you sure you want to delete this timing?')">
									<input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
									<input type="hidden" name="delete_id" value="<?php echo $timing['id']; ?>">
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
			<i class="fas fa-clock"></i>
			<h3>No Timings Found</h3>
			<p>Add your first timing to get started</p>
			<button class="btn btn-primary mt-4" onclick="openModal('addTimingModal')">
				<i class="fas fa-plus"></i> Add Timing
			</button>
		</div>
	<?php endif; ?>
</div>

<!-- Add Timing Modal -->
<div class="modal-overlay" id="addTimingModal">
	<div class="modal-content">
		<div class="modal-header">
			<h3 class="modal-title"><i class="fas fa-plus-circle"></i> Add Timing</h3>
			<button class="modal-close" onclick="closeModal('addTimingModal')">
				<i class="fas fa-times"></i>
			</button>
		</div>
		<form action="timings.php" method="post">
			<div class="modal-body">
				<div class="form-group">
					<label class="form-label">Theatre *</label>
					<select name="theatre" class="form-select" required>
						<option value="">Select a theatre...</option>
						<?php foreach ($theatresList as $theatre): ?>
							<option value="<?php echo htmlspecialchars($theatre); ?>">
								<?php echo htmlspecialchars($theatre); ?>
							</option>
						<?php endforeach; ?>
					</select>
				</div>

				<div class="form-group">
					<label class="form-label">Showtime *</label>
					<input type="time" name="time" class="form-input" required>
				</div>

				<div class="form-grid">
					<div class="form-group">
						<label class="form-label">Gold Rate (RM) *</label>
						<input type="number" name="grate" class="form-input" placeholder="25" required>
					</div>
					<div class="form-group">
						<label class="form-label">Silver Rate (RM) *</label>
						<input type="number" name="srate" class="form-input" placeholder="18" required>
					</div>
				</div>

				<div class="form-group">
					<label class="form-label">Available Seats *</label>
					<input type="number" name="seats" class="form-input" placeholder="120" required>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" onclick="closeModal('addTimingModal')">Cancel</button>
				<button type="submit" name="submit" class="btn btn-primary">
					<i class="fas fa-save"></i> Save Timing
				</button>
			</div>
		</form>
	</div>
</div>

<?php require_once 'includes/admin_footer.php'; ?>