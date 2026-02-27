<?php
/**
 * Admin - Edit Timing - Movie Mania
 */
session_start();
$pageTitle = 'Edit Timing';

include('dbcon.php');

// Check if ID is provided
if (!isset($_REQUEST['eid'])) {
	header('Location: timings.php');
	exit();
}

$eid = mysqli_real_escape_string($con, $_REQUEST['eid']);

// Get timing data
$qry = "SELECT * FROM timings WHERE id='$eid'";
$result = mysqli_query($con, $qry);
$timing = mysqli_fetch_assoc($result);

if (!$timing) {
	header('Location: timings.php');
	exit();
}

// Handle update
if (isset($_POST['submit'])) {
	$time = mysqli_real_escape_string($con, $_POST['time']);
	$theatre = mysqli_real_escape_string($con, $_POST['theatre']);
	$grate = mysqli_real_escape_string($con, $_POST['grate']);
	$srate = mysqli_real_escape_string($con, $_POST['srate']);
	$seats = mysqli_real_escape_string($con, $_POST['seats']);

	$update_qry = "UPDATE timings SET 
        showtime='$time', Theatre_Name='$theatre', 
        ticket_rate_Gold='$grate', ticket_rate_Silver='$srate', seats='$seats' 
        WHERE id='$eid'";

	if (mysqli_query($con, $update_qry)) {
		$_SESSION['updated3'] = true;
		header('Location: timings.php');
		exit();
	}
}

// Get unique theatres for dropdown
$theatresList = [];
$result = mysqli_query($con, "SELECT DISTINCT Theatre_Name FROM theatres ORDER BY Theatre_Name");
while ($row = mysqli_fetch_assoc($result)) {
	$theatresList[] = $row['Theatre_Name'];
}

require_once 'includes/admin_header.php';
?>

<div class="card">
	<div class="card-header">
		<h2 class="card-title"><i class="fas fa-edit"></i> Edit Timing:
			<?php echo htmlspecialchars($timing['showtime']); ?></h2>
		<a href="timings.php" class="btn btn-secondary">
			<i class="fas fa-arrow-left"></i> Back
		</a>
	</div>

	<form action="edit_timings.php?eid=<?php echo $eid; ?>" method="post">
		<div class="form-group">
			<label class="form-label">Theatre *</label>
			<select name="theatre" class="form-select" required>
				<?php foreach ($theatresList as $theatre): ?>
					<option value="<?php echo htmlspecialchars($theatre); ?>" <?php echo $theatre === $timing['Theatre_Name'] ? 'selected' : ''; ?>>
						<?php echo htmlspecialchars($theatre); ?>
					</option>
				<?php endforeach; ?>
			</select>
		</div>

		<div class="form-group">
			<label class="form-label">Showtime *</label>
			<input type="time" name="time" class="form-input"
				value="<?php echo htmlspecialchars($timing['showtime']); ?>" required>
		</div>

		<div class="form-grid">
			<div class="form-group">
				<label class="form-label">Gold Rate (RM) *</label>
				<input type="number" name="grate" class="form-input"
					value="<?php echo htmlspecialchars($timing['ticket_rate_Gold']); ?>" required>
			</div>
			<div class="form-group">
				<label class="form-label">Silver Rate (RM) *</label>
				<input type="number" name="srate" class="form-input"
					value="<?php echo htmlspecialchars($timing['ticket_rate_Silver']); ?>" required>
			</div>
		</div>

		<div class="form-group">
			<label class="form-label">Available Seats *</label>
			<input type="number" name="seats" class="form-input"
				value="<?php echo htmlspecialchars($timing['seats']); ?>" required>
		</div>

		<div style="display: flex; gap: 12px; margin-top: 24px;">
			<a href="timings.php" class="btn btn-secondary">Cancel</a>
			<button type="submit" name="submit" class="btn btn-primary">
				<i class="fas fa-save"></i> Update Timing
			</button>
		</div>
	</form>
</div>

<?php require_once 'includes/admin_footer.php'; ?>