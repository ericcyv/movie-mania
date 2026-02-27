<?php
/**
 * Admin - Movies Management - Movie Mania
 */
session_start();
$pageTitle = 'Movies';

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

		// Get poster to unlink
		$result = mysqli_query($con, "SELECT poster FROM movies WHERE Movie_id='$delid'");
		$row = mysqli_fetch_assoc($result);
		if ($row && $row['poster'] && strpos($row['poster'], 'http') !== 0) {
			@unlink("Image/" . $row['poster']);
		}

		mysqli_query($con, "DELETE FROM movies WHERE Movie_id='$delid'");
		$message = 'Movie deleted successfully';
		$messageType = 'success';
	}
}

// Handle insert
if (isset($_POST['submit'])) {
	$movie = mysqli_real_escape_string($con, $_POST['movie_name']);
	$actor = mysqli_real_escape_string($con, $_POST['actor']);
	$actress = mysqli_real_escape_string($con, $_POST['actress']);
	$director = mysqli_real_escape_string($con, $_POST['director']);
	$rdate = mysqli_real_escape_string($con, $_POST['rdate']);
	$runtime = mysqli_real_escape_string($con, $_POST['runtime']);
	$type = mysqli_real_escape_string($con, $_POST['type']);
	$info = mysqli_real_escape_string($con, $_POST['info']);
	$trailer = mysqli_real_escape_string($con, $_POST['trailer']);
	$wiki = mysqli_real_escape_string($con, $_POST['wiki']);

	// TMDB data
	$tmdb_id = !empty($_POST['tmdb_id']) ? intval($_POST['tmdb_id']) : null;
	$poster_url = mysqli_real_escape_string($con, $_POST['poster_url'] ?? '');

	// Check duplicate
	$qry = "SELECT * FROM movies WHERE Movie_Name='$movie' AND Actor='$actor' AND Release_date='$rdate'";
	$result = mysqli_query($con, $qry);

	if (mysqli_num_rows($result) > 0) {
		$message = 'Movie already exists';
		$messageType = 'warning';
	} else {
		// Handle file uploads
		$file = $_FILES["poster"]["name"];
		$posterName = $actorImg = $actressImg = $directorImg = '';

		if (!empty($file[0])) {
			$allowed = ['jpg', 'jpeg', 'png', 'gif'];
			$temp = $_FILES["poster"]["tmp_name"];

			for ($i = 0; $i < 4; $i++) {
				if (!empty($file[$i])) {
					$ext = strtolower(pathinfo($file[$i], PATHINFO_EXTENSION));
					if (in_array($ext, $allowed)) {
						$newName = time() . '_' . $i . '.' . $ext;
						move_uploaded_file($temp[$i], "Image/" . $newName);
						if ($i == 0)
							$posterName = $newName;
						elseif ($i == 1)
							$actorImg = $newName;
						elseif ($i == 2)
							$actressImg = $newName;
						else
							$directorImg = $newName;
					}
				}
			}
		}

		// Use TMDB poster URL if no file was uploaded
		if (empty($posterName) && !empty($poster_url)) {
			$posterName = $poster_url;
		}

		$qry = "INSERT INTO movies (Movie_Name, Actor, Actress, Release_date, Director, poster, RunTime, type, ActorImg, ActressImg, DirectorImg, Description, trailer, wiki) 
                VALUES ('$movie', '$actor', '$actress', '$rdate', '$director', '$posterName', '$runtime', '$type', '$actorImg', '$actressImg', '$directorImg', '$info', '$trailer', '$wiki')";

		if (mysqli_query($con, $qry)) {
			$message = 'Movie added successfully';
			$messageType = 'success';
		} else {
			$message = 'Error adding movie: ' . mysqli_error($con);
			$messageType = 'danger';
		}
	}
}

// Handle update notification
if (isset($_SESSION['updated1']) && $_SESSION['updated1']) {
	$message = 'Movie updated successfully';
	$messageType = 'success';
	$_SESSION['updated1'] = NULL;
}

// Get all movies
$movies = [];
$result = mysqli_query($con, "SELECT * FROM movies ORDER BY Movie_id DESC");
while ($row = mysqli_fetch_assoc($result)) {
	$movies[] = $row;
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
		<h2 class="card-title"><i class="fas fa-film"></i> Movies (<?php echo count($movies); ?>)</h2>
		<button class="btn btn-primary" onclick="openModal('addMovieModal')">
			<i class="fas fa-plus"></i> Add Movie
		</button>
	</div>

	<?php if (count($movies) > 0): ?>
		<table class="data-table">
			<thead>
				<tr>
					<th>Poster</th>
					<th>Movie</th>
					<th>Cast</th>
					<th>Release Date</th>
					<th>Runtime</th>
					<th>Genre</th>
					<th>Actions</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($movies as $movie): ?>
					<tr>
						<td>
							<img src="Image/<?php echo htmlspecialchars($movie['poster']); ?>"
								alt="<?php echo htmlspecialchars($movie['Movie_Name']); ?>" class="poster"
								onerror="this.src='Images/placeholder.png'">
						</td>
						<td><strong><?php echo htmlspecialchars($movie['Movie_Name']); ?></strong></td>
						<td>
							<small class="text-muted">Actor:</small> <?php echo htmlspecialchars($movie['Actor']); ?><br>
							<small class="text-muted">Director:</small> <?php echo htmlspecialchars($movie['Director']); ?>
						</td>
						<td><?php echo htmlspecialchars($movie['Release_date']); ?></td>
						<td><?php echo htmlspecialchars($movie['RunTime']); ?></td>
						<td><span class="badge badge-success"><?php echo htmlspecialchars($movie['type']); ?></span></td>
						<td>
							<div style="display: flex; gap: 8px;">
								<a href="edit.php?eid=<?php echo $movie['Movie_id']; ?>" class="btn-icon edit">
									<i class="fas fa-edit"></i>
								</a>
								<form method="POST" style="display:inline"
									onsubmit="return confirm('Are you sure you want to delete this movie?')">
									<input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
									<input type="hidden" name="delete_id" value="<?php echo $movie['Movie_id']; ?>">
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
			<i class="fas fa-film"></i>
			<h3>No Movies Found</h3>
			<p>Add your first movie to get started</p>
			<button class="btn btn-primary mt-4" onclick="openModal('addMovieModal')">
				<i class="fas fa-plus"></i> Add Movie
			</button>
		</div>
	<?php endif; ?>
</div>

<!-- Add Movie Modal -->
<div class="modal-overlay" id="addMovieModal">
	<div class="modal-content" style="max-width: 800px;">
		<div class="modal-header">
			<h3 class="modal-title"><i class="fas fa-plus-circle"></i> Add New Movie</h3>
			<button class="modal-close" onclick="closeModal('addMovieModal')">
				<i class="fas fa-times"></i>
			</button>
		</div>
		<form action="movie.php" method="post" enctype="multipart/form-data" id="addMovieForm">
			<div class="modal-body">
				<!-- TMDB Search Section -->
				<div class="tmdb-search-section"
					style="margin-bottom: 24px; padding: 20px; background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1)); border-radius: 12px; border: 1px solid rgba(102, 126, 234, 0.3);">
					<label class="form-label"
						style="display: flex; align-items: center; gap: 8px; margin-bottom: 12px;">
						<i class="fas fa-database" style="color: #01b4e4;"></i>
						<span>Search TMDB Database</span>
						<span style="font-size: 0.75rem; color: var(--text-muted); font-weight: normal;">(Auto-fill
							movie details)</span>
					</label>
					<div style="position: relative;">
						<input type="text" id="tmdbSearch" class="form-input"
							placeholder="Type movie name to search TMDB..." style="padding-left: 40px;">
						<i class="fas fa-search"
							style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--text-muted);"></i>
						<div id="tmdbResults"
							style="display: none; position: absolute; top: 100%; left: 0; right: 0; background: var(--bg-card); border: 1px solid rgba(255,255,255,0.1); border-radius: 8px; max-height: 300px; overflow-y: auto; z-index: 1000; margin-top: 4px;">
						</div>
					</div>
					<div id="tmdbPreview"
						style="display: none; margin-top: 16px; padding: 16px; background: rgba(0,0,0,0.2); border-radius: 8px;">
						<div style="display: flex; gap: 16px; align-items: flex-start;">
							<img id="tmdbPosterPreview" src="" alt=""
								style="width: 100px; border-radius: 8px; display: none;">
							<div>
								<h4 id="tmdbMovieTitle" style="margin-bottom: 8px;"></h4>
								<p id="tmdbMovieInfo" style="font-size: 0.875rem; color: var(--text-secondary);"></p>
							</div>
						</div>
					</div>
				</div>

				<!-- Hidden fields for TMDB data -->
				<input type="hidden" name="tmdb_id" id="tmdbId">
				<input type="hidden" name="poster_url" id="posterUrl">

				<div class="form-grid">
					<div class="form-group">
						<label class="form-label">Movie Name *</label>
						<input type="text" name="movie_name" id="movieName" class="form-input" required>
					</div>
					<div class="form-group">
						<label class="form-label">Genre *</label>
						<input type="text" name="type" id="movieGenre" class="form-input"
							placeholder="Action, Drama, etc." required>
					</div>
					<div class="form-group">
						<label class="form-label">Actor *</label>
						<input type="text" name="actor" id="movieActor" class="form-input" required>
					</div>
					<div class="form-group">
						<label class="form-label">Actress *</label>
						<input type="text" name="actress" id="movieActress" class="form-input" required>
					</div>
					<div class="form-group">
						<label class="form-label">Director *</label>
						<input type="text" name="director" id="movieDirector" class="form-input" required>
					</div>
					<div class="form-group">
						<label class="form-label">Release Date *</label>
						<input type="date" name="rdate" id="movieDate" class="form-input" required>
					</div>
					<div class="form-group">
						<label class="form-label">Runtime *</label>
						<input type="text" name="runtime" id="movieRuntime" class="form-input" placeholder="2h 30m"
							required>
					</div>
					<div class="form-group">
						<label class="form-label">Trailer (YouTube ID)</label>
						<input type="text" name="trailer" id="movieTrailer" class="form-input"
							placeholder="dQw4w9WgXcQ">
					</div>
				</div>

				<div class="form-group">
					<label class="form-label">Description *</label>
					<textarea name="info" id="movieInfo" class="form-textarea" rows="3" required></textarea>
				</div>

				<div class="form-group">
					<label class="form-label">Wikipedia Link</label>
					<input type="text" name="wiki" class="form-input" placeholder="https://en.wikipedia.org/...">
				</div>

				<div class="form-grid">
					<div class="form-group">
						<label class="form-label">Poster Image <span id="posterNote"
								style="font-size: 0.75rem; color: var(--text-muted);">(or use TMDB
								poster)</span></label>
						<input type="file" name="poster[]" id="posterFile" class="form-input" accept="image/*">
					</div>
					<div class="form-group">
						<label class="form-label">Actor Image</label>
						<input type="file" name="poster[]" class="form-input" accept="image/*">
					</div>
					<div class="form-group">
						<label class="form-label">Actress Image</label>
						<input type="file" name="poster[]" class="form-input" accept="image/*">
					</div>
					<div class="form-group">
						<label class="form-label">Director Image</label>
						<input type="file" name="poster[]" class="form-input" accept="image/*">
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" onclick="closeModal('addMovieModal')">Cancel</button>
				<button type="submit" name="submit" class="btn btn-primary">
					<i class="fas fa-save"></i> Save Movie
				</button>
			</div>
		</form>
	</div>
</div>

<script>
	// TMDB Search functionality
	(function () {
		const searchInput = document.getElementById('tmdbSearch');
		const resultsDiv = document.getElementById('tmdbResults');
		const previewDiv = document.getElementById('tmdbPreview');
		let searchTimeout;

		searchInput.addEventListener('input', function () {
			clearTimeout(searchTimeout);
			const query = this.value.trim();

			if (query.length < 2) {
				resultsDiv.style.display = 'none';
				return;
			}

			searchTimeout = setTimeout(() => {
				fetch(`tmdb_api.php?action=search&query=${encodeURIComponent(query)}`)
					.then(res => res.json())
					.then(data => {
						if (data.success && data.results.length > 0) {
							resultsDiv.innerHTML = data.results.map(movie => `
							<div class="tmdb-result-item" data-id="${movie.id}" style="display: flex; gap: 12px; padding: 12px; cursor: pointer; border-bottom: 1px solid rgba(255,255,255,0.05); transition: background 0.2s;">
								<img src="${movie.poster || 'Images/placeholder.png'}" alt="" style="width: 45px; height: 67px; object-fit: cover; border-radius: 4px;" onerror="this.src='Images/placeholder.png'">
								<div style="flex: 1; min-width: 0;">
									<div style="font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">${movie.title}</div>
									<div style="font-size: 0.75rem; color: var(--text-muted);">${movie.year || 'N/A'} • ⭐ ${movie.rating.toFixed(1)}</div>
								</div>
							</div>
						`).join('');
							resultsDiv.style.display = 'block';

							// Add hover effects
							resultsDiv.querySelectorAll('.tmdb-result-item').forEach(item => {
								item.addEventListener('mouseenter', () => item.style.background = 'rgba(255,255,255,0.05)');
								item.addEventListener('mouseleave', () => item.style.background = 'transparent');
								item.addEventListener('click', () => selectMovie(item.dataset.id));
							});
						} else {
							resultsDiv.innerHTML = '<div style="padding: 16px; text-align: center; color: var(--text-muted);">No movies found</div>';
							resultsDiv.style.display = 'block';
						}
					})
					.catch(err => console.error('TMDB search error:', err));
			}, 300);
		});

		// Hide results when clicking outside
		document.addEventListener('click', (e) => {
			if (!searchInput.contains(e.target) && !resultsDiv.contains(e.target)) {
				resultsDiv.style.display = 'none';
			}
		});

		function selectMovie(tmdbId) {
			resultsDiv.style.display = 'none';
			searchInput.value = 'Loading...';
			searchInput.disabled = true;

			fetch(`tmdb_api.php?action=details&id=${tmdbId}`)
				.then(res => res.json())
				.then(data => {
					if (data.success) {
						const movie = data.movie;

						// Fill form fields
						document.getElementById('tmdbId').value = movie.tmdb_id;
						document.getElementById('movieName').value = movie.title;
						document.getElementById('movieGenre').value = movie.genres;
						document.getElementById('movieActor').value = movie.actor;
						document.getElementById('movieActress').value = movie.actress;
						document.getElementById('movieDirector').value = movie.director;
						document.getElementById('movieDate').value = movie.release_date;
						document.getElementById('movieRuntime').value = movie.runtime;
						document.getElementById('movieTrailer').value = movie.trailer;
						document.getElementById('movieInfo').value = movie.overview;
						document.getElementById('posterUrl').value = movie.poster_url;

						// Show preview
						const posterPreview = document.getElementById('tmdbPosterPreview');
						if (movie.poster_url) {
							posterPreview.src = movie.poster_url;
							posterPreview.style.display = 'block';
						}
						document.getElementById('tmdbMovieTitle').textContent = movie.title;
						document.getElementById('tmdbMovieInfo').innerHTML = `
						${movie.genres} • ${movie.runtime}<br>
						⭐ ${movie.rating.toFixed(1)} • ${movie.release_date}
					`;
						previewDiv.style.display = 'block';

						searchInput.value = movie.title;
						document.getElementById('posterNote').textContent = '(TMDB poster will be used)';
						document.getElementById('posterNote').style.color = '#01b4e4';
					}
				})
				.catch(err => console.error('TMDB details error:', err))
				.finally(() => {
					searchInput.disabled = false;
				});
		}
	})();
</script>

<?php require_once 'includes/admin_footer.php'; ?>