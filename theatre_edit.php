<?php
/**
 * Admin - Edit Theatre - Movie Mania
 */
session_start();
$pageTitle = 'Edit Theatre';

include('dbcon.php');

// Check if ID is provided
if (!isset($_REQUEST['eid'])) {
	header('Location: theatres.php');
	exit();
}

$eid = mysqli_real_escape_string($con, $_REQUEST['eid']);

// Get theatre data
$qry = "SELECT * FROM theatres WHERE Theatre_id='$eid'";
$result = mysqli_query($con, $qry);
$theatre = mysqli_fetch_assoc($result);

if (!$theatre) {
	header('Location: theatres.php');
	exit();
}

// Handle update
if (isset($_POST['submit'])) {
	$theatreName = mysqli_real_escape_string($con, $_POST['theatre']);
	$movie = mysqli_real_escape_string($con, $_POST['movie_name']);
	$location = mysqli_real_escape_string($con, $_POST['location']);
	$time1 = mysqli_real_escape_string($con, $_POST['time1']);
	$time2 = mysqli_real_escape_string($con, $_POST['time2']);
	$time3 = mysqli_real_escape_string($con, $_POST['time3']);
	$time4 = mysqli_real_escape_string($con, $_POST['time4']);
	$time5 = mysqli_real_escape_string($con, $_POST['time5']);

	$update_qry = "UPDATE theatres SET 
        Theatre_Name='$theatreName', Movie_Name='$movie', Location='$location',
        time1='$time1', time2='$time2', time3='$time3', time4='$time4', time5='$time5' 
        WHERE Theatre_id='$eid'";

	if (mysqli_query($con, $update_qry)) {
		$_SESSION['updated2'] = true;
		header('Location: theatres.php');
		exit();
	}
}

// Get movies for dropdown
$moviesList = [];
$result = mysqli_query($con, "SELECT Movie_Name FROM movies ORDER BY Movie_Name");
while ($row = mysqli_fetch_assoc($result)) {
	$moviesList[] = $row['Movie_Name'];
}

require_once 'includes/admin_header.php';
?>

<div class="card">
	<div class="card-header">
		<h2 class="card-title"><i class="fas fa-edit"></i> Edit:
			<?php echo htmlspecialchars($theatre['Theatre_Name']); ?></h2>
		<a href="theatres.php" class="btn btn-secondary">
			<i class="fas fa-arrow-left"></i> Back
		</a>
	</div>

	<form action="theatre_edit.php?eid=<?php echo $eid; ?>" method="post">
		<div class="form-group">
			<label class="form-label">Theatre Name *</label>
			<input type="text" name="theatre" class="form-input"
				value="<?php echo htmlspecialchars($theatre['Theatre_Name']); ?>" required>
		</div>

		<div class="form-group">
			<label class="form-label">Movie *</label>
			<select name="movie_name" class="form-select" required>
				<?php foreach ($moviesList as $movie): ?>
					<option value="<?php echo htmlspecialchars($movie); ?>" <?php echo $movie === $theatre['Movie_Name'] ? 'selected' : ''; ?>>
						<?php echo htmlspecialchars($movie); ?>
					</option>
				<?php endforeach; ?>
			</select>
		</div>

		<div class="form-group">
			<label class="form-label">Location *</label>
			<input type="text" name="location" class="form-input"
				value="<?php echo htmlspecialchars($theatre['Location']); ?>" required>
		</div>

		<div class="form-grid">
			<div class="form-group">
				<label class="form-label">Time 1</label>
				<input type="time" name="time1" class="form-input"
					value="<?php echo htmlspecialchars($theatre['time1']); ?>">
			</div>
			<div class="form-group">
				<label class="form-label">Time 2</label>
				<input type="time" name="time2" class="form-input"
					value="<?php echo htmlspecialchars($theatre['time2']); ?>">
			</div>
			<div class="form-group">
				<label class="form-label">Time 3</label>
				<input type="time" name="time3" class="form-input"
					value="<?php echo htmlspecialchars($theatre['time3']); ?>">
			</div>
			<div class="form-group">
				<label class="form-label">Time 4</label>
				<input type="time" name="time4" class="form-input"
					value="<?php echo htmlspecialchars($theatre['time4']); ?>">
			</div>
			<div class="form-group">
				<label class="form-label">Time 5</label>
				<input type="time" name="time5" class="form-input"
					value="<?php echo htmlspecialchars($theatre['time5']); ?>">
			</div>
		</div>

		<div style="display: flex; gap: 12px; margin-top: 24px;">
			<a href="theatres.php" class="btn btn-secondary">Cancel</a>
			<button type="submit" name="submit" class="btn btn-primary">
				<i class="fas fa-save"></i> Update Show
			</button>
		</div>
	</form>
</div>

<?php require_once 'includes/admin_footer.php'; ?>