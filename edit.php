<?php
/**
 * Admin - Edit Movie - Movie Mania
 */
session_start();
$pageTitle = 'Edit Movie';

include('dbcon.php');

// Check if ID is provided
if (!isset($_REQUEST['eid'])) {
	header('Location: movie.php');
	exit();
}

$eid = mysqli_real_escape_string($con, $_REQUEST['eid']);

// Get movie data
$qry = "SELECT * FROM movies WHERE Movie_id='$eid'";
$result = mysqli_query($con, $qry);
$movie = mysqli_fetch_assoc($result);

if (!$movie) {
	header('Location: movie.php');
	exit();
}

// Handle update
if (isset($_POST['submit'])) {
	$movieName = mysqli_real_escape_string($con, $_POST['movie']);
	$actor = mysqli_real_escape_string($con, $_POST['actor']);
	$actress = mysqli_real_escape_string($con, $_POST['actress']);
	$director = mysqli_real_escape_string($con, $_POST['director']);
	$runtime = mysqli_real_escape_string($con, $_POST['rtime']);
	$rdate = mysqli_real_escape_string($con, $_POST['rdate']);
	$type = mysqli_real_escape_string($con, $_POST['type']);
	$info = mysqli_real_escape_string($con, $_POST['info']);
	$trailer = mysqli_real_escape_string($con, $_POST['trailer']);
	$wiki = mysqli_real_escape_string($con, $_POST['wiki']);

	$update_qry = "UPDATE movies SET 
        Movie_Name='$movieName', Actor='$actor', Actress='$actress', 
        RunTime='$runtime', Release_date='$rdate', Director='$director', 
        type='$type', Description='$info', trailer='$trailer', wiki='$wiki' 
        WHERE Movie_id='$eid'";

	if (mysqli_query($con, $update_qry)) {
		// Handle file uploads
		$file = $_FILES["poster"]["name"];
		$temp = $_FILES["poster"]["tmp_name"];

		if (!empty($file[0])) {
			$newName = time() . '_poster.' . pathinfo($file[0], PATHINFO_EXTENSION);
			move_uploaded_file($temp[0], "Image/" . $newName);
			mysqli_query($con, "UPDATE movies SET poster='$newName' WHERE Movie_id='$eid'");
		}
		if (!empty($file[1])) {
			$newName = time() . '_actor.' . pathinfo($file[1], PATHINFO_EXTENSION);
			move_uploaded_file($temp[1], "Image/" . $newName);
			mysqli_query($con, "UPDATE movies SET ActorImg='$newName' WHERE Movie_id='$eid'");
		}
		if (!empty($file[2])) {
			$newName = time() . '_actress.' . pathinfo($file[2], PATHINFO_EXTENSION);
			move_uploaded_file($temp[2], "Image/" . $newName);
			mysqli_query($con, "UPDATE movies SET ActressImg='$newName' WHERE Movie_id='$eid'");
		}
		if (!empty($file[3])) {
			$newName = time() . '_director.' . pathinfo($file[3], PATHINFO_EXTENSION);
			move_uploaded_file($temp[3], "Image/" . $newName);
			mysqli_query($con, "UPDATE movies SET DirectorImg='$newName' WHERE Movie_id='$eid'");
		}

		$_SESSION['updated1'] = true;
		header('Location: movie.php');
		exit();
	}
}

require_once 'includes/admin_header.php';
?>

<div class="card">
	<div class="card-header">
		<h2 class="card-title"><i class="fas fa-edit"></i> Edit: <?php echo htmlspecialchars($movie['Movie_Name']); ?>
		</h2>
		<a href="movie.php" class="btn btn-secondary">
			<i class="fas fa-arrow-left"></i> Back
		</a>
	</div>

	<form action="edit.php?eid=<?php echo $eid; ?>" method="post" enctype="multipart/form-data">
		<div class="form-grid">
			<div class="form-group">
				<label class="form-label">Movie Name *</label>
				<input type="text" name="movie" class="form-input"
					value="<?php echo htmlspecialchars($movie['Movie_Name']); ?>" required>
			</div>
			<div class="form-group">
				<label class="form-label">Genre *</label>
				<input type="text" name="type" class="form-input"
					value="<?php echo htmlspecialchars($movie['type']); ?>" required>
			</div>
			<div class="form-group">
				<label class="form-label">Actor *</label>
				<input type="text" name="actor" class="form-input"
					value="<?php echo htmlspecialchars($movie['Actor']); ?>" required>
			</div>
			<div class="form-group">
				<label class="form-label">Actress *</label>
				<input type="text" name="actress" class="form-input"
					value="<?php echo htmlspecialchars($movie['Actress']); ?>" required>
			</div>
			<div class="form-group">
				<label class="form-label">Director *</label>
				<input type="text" name="director" class="form-input"
					value="<?php echo htmlspecialchars($movie['Director']); ?>" required>
			</div>
			<div class="form-group">
				<label class="form-label">Release Date *</label>
				<input type="date" name="rdate" class="form-input"
					value="<?php echo htmlspecialchars($movie['Release_date']); ?>" required>
			</div>
			<div class="form-group">
				<label class="form-label">Runtime *</label>
				<input type="text" name="rtime" class="form-input"
					value="<?php echo htmlspecialchars($movie['RunTime']); ?>" required>
			</div>
			<div class="form-group">
				<label class="form-label">Trailer (YouTube ID)</label>
				<input type="text" name="trailer" class="form-input"
					value="<?php echo htmlspecialchars($movie['trailer']); ?>">
			</div>
		</div>

		<div class="form-group">
			<label class="form-label">Description *</label>
			<textarea name="info" class="form-textarea" rows="4"
				required><?php echo htmlspecialchars($movie['Description']); ?></textarea>
		</div>

		<div class="form-group">
			<label class="form-label">Wikipedia Link</label>
			<input type="text" name="wiki" class="form-input" value="<?php echo htmlspecialchars($movie['wiki']); ?>">
		</div>

		<!-- Current Images Preview -->
		<div style="display: flex; gap: 20px; margin-bottom: 20px; flex-wrap: wrap;">
			<?php if ($movie['poster']): ?>
				<div style="text-align: center;">
					<img src="Image/<?php echo htmlspecialchars($movie['poster']); ?>"
						style="width: 100px; height: 150px; object-fit: cover; border-radius: 8px; margin-bottom: 8px;"
						onerror="this.style.display='none'">
					<div style="font-size: 0.75rem; color: #94a3b8;">Poster</div>
				</div>
			<?php endif; ?>
			<?php if ($movie['ActorImg']): ?>
				<div style="text-align: center;">
					<img src="Image/<?php echo htmlspecialchars($movie['ActorImg']); ?>"
						style="width: 80px; height: 80px; object-fit: cover; border-radius: 50%; margin-bottom: 8px;"
						onerror="this.style.display='none'">
					<div style="font-size: 0.75rem; color: #94a3b8;">Actor</div>
				</div>
			<?php endif; ?>
			<?php if ($movie['ActressImg']): ?>
				<div style="text-align: center;">
					<img src="Image/<?php echo htmlspecialchars($movie['ActressImg']); ?>"
						style="width: 80px; height: 80px; object-fit: cover; border-radius: 50%; margin-bottom: 8px;"
						onerror="this.style.display='none'">
					<div style="font-size: 0.75rem; color: #94a3b8;">Actress</div>
				</div>
			<?php endif; ?>
			<?php if ($movie['DirectorImg']): ?>
				<div style="text-align: center;">
					<img src="Image/<?php echo htmlspecialchars($movie['DirectorImg']); ?>"
						style="width: 80px; height: 80px; object-fit: cover; border-radius: 50%; margin-bottom: 8px;"
						onerror="this.style.display='none'">
					<div style="font-size: 0.75rem; color: #94a3b8;">Director</div>
				</div>
			<?php endif; ?>
		</div>

		<div class="form-grid">
			<div class="form-group">
				<label class="form-label">Update Poster</label>
				<input type="file" name="poster[]" class="form-input" accept="image/*">
			</div>
			<div class="form-group">
				<label class="form-label">Update Actor Image</label>
				<input type="file" name="poster[]" class="form-input" accept="image/*">
			</div>
			<div class="form-group">
				<label class="form-label">Update Actress Image</label>
				<input type="file" name="poster[]" class="form-input" accept="image/*">
			</div>
			<div class="form-group">
				<label class="form-label">Update Director Image</label>
				<input type="file" name="poster[]" class="form-input" accept="image/*">
			</div>
		</div>

		<div style="display: flex; gap: 12px; margin-top: 24px;">
			<a href="movie.php" class="btn btn-secondary">Cancel</a>
			<button type="submit" name="submit" class="btn btn-primary">
				<i class="fas fa-save"></i> Update Movie
			</button>
		</div>
	</form>
</div>

<?php require_once 'includes/admin_footer.php'; ?>