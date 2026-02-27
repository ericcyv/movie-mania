<?php
/**
 * Movie Details Page - Movie Mania
 * Display movie information, trailer, and cast
 */
session_start();
$pageTitle = 'Movie Details';
$showBackButton = true;

require_once 'includes/db.php';

$movie = null;
$notFound = false;

// Handle request by ID
if (isset($_REQUEST['id'])) {
	$id = mysqli_real_escape_string($con, $_REQUEST['id']);
	$qry = "SELECT * FROM movies WHERE Movie_id='$id'";
	$result = mysqli_query($con, $qry);
	$movie = mysqli_fetch_assoc($result);
}
// Handle session-based ID (from search)
elseif (isset($_SESSION['mid'])) {
	$id = $_SESSION['mid'];
	$qry = "SELECT * FROM movies WHERE Movie_id='$id'";
	$result = mysqli_query($con, $qry);
	$movie = mysqli_fetch_assoc($result);
	$_SESSION['mid'] = null;
}
// Handle not found
elseif (isset($_SESSION['noid'])) {
	$searchTerm = $_SESSION['noid'];
	$notFound = true;
	$_SESSION['noid'] = null;
}

require_once 'includes/header.php';
?>

<style>
	.movie-details-container {
		max-width: 1200px;
		margin: 0 auto;
	}

	/* Not Found State */
	.not-found {
		text-align: center;
		padding: var(--spacing-2xl);
	}

	.not-found-icon {
		font-size: 5rem;
		color: var(--text-muted);
		margin-bottom: var(--spacing-lg);
	}

	.not-found h2 {
		margin-bottom: var(--spacing-sm);
	}

	.not-found p {
		color: var(--text-secondary);
		margin-bottom: var(--spacing-xl);
	}

	/* Movie Header */
	.movie-header {
		display: grid;
		grid-template-columns: 340px 1fr;
		gap: var(--spacing-2xl);
		margin-bottom: var(--spacing-2xl);
	}

	@media (max-width: 768px) {
		.movie-header {
			grid-template-columns: 1fr;
		}
	}

	.movie-poster {
		border-radius: var(--radius-xl);
		overflow: hidden;
		box-shadow: var(--shadow-xl);
	}

	.movie-poster img {
		width: 100%;
		height: auto;
		display: block;
	}

	.movie-info {
		display: flex;
		flex-direction: column;
	}

	.movie-title {
		font-size: 2.5rem;
		font-weight: 700;
		margin-bottom: var(--spacing-md);
	}

	.movie-meta {
		display: flex;
		flex-wrap: wrap;
		gap: var(--spacing-md);
		margin-bottom: var(--spacing-lg);
	}

	.meta-badge {
		display: flex;
		align-items: center;
		gap: var(--spacing-xs);
		padding: var(--spacing-xs) var(--spacing-md);
		background: var(--bg-card);
		border-radius: var(--radius-full);
		font-size: 0.875rem;
		color: var(--text-secondary);
	}

	.meta-badge i {
		color: var(--primary);
	}

	.genre-badge {
		background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
		color: white;
	}

	.genre-badge i {
		color: white;
	}

	/* Trailer Section */
	.trailer-section {
		margin-bottom: var(--spacing-xl);
	}

	.trailer-section h3 {
		margin-bottom: var(--spacing-md);
		color: var(--text-secondary);
	}

	.trailer-container {
		position: relative;
		width: 100%;
		padding-bottom: 56.25%;
		border-radius: var(--radius-lg);
		overflow: hidden;
		background: var(--bg-card);
	}

	.trailer-container iframe {
		position: absolute;
		top: 0;
		left: 0;
		width: 100%;
		height: 100%;
		border: none;
	}

	/* Actions */
	.movie-actions {
		margin-top: auto;
		display: flex;
		gap: var(--spacing-md);
	}

	.book-btn {
		display: flex;
		align-items: center;
		gap: var(--spacing-sm);
		padding: var(--spacing-md) var(--spacing-2xl);
		background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
		border-radius: var(--radius-lg);
		color: white;
		font-size: 1rem;
		font-weight: 600;
		transition: var(--transition-normal);
		box-shadow: 0 4px 20px rgba(102, 126, 234, 0.3);
	}

	.book-btn:hover {
		transform: translateY(-2px);
		box-shadow: 0 8px 30px rgba(102, 126, 234, 0.4);
	}

	.wiki-btn {
		display: flex;
		align-items: center;
		gap: var(--spacing-sm);
		padding: var(--spacing-md) var(--spacing-xl);
		background: var(--bg-card);
		border: 1px solid rgba(255, 255, 255, 0.2);
		border-radius: var(--radius-lg);
		color: var(--text-primary);
		font-weight: 500;
		transition: var(--transition-fast);
	}

	.wiki-btn:hover {
		background: var(--bg-card-hover);
	}

	/* Cast Section */
	.section-title {
		font-size: 1.5rem;
		margin-bottom: var(--spacing-lg);
		display: flex;
		align-items: center;
		gap: var(--spacing-sm);
	}

	.section-title i {
		color: var(--primary);
	}

	.cast-grid {
		display: grid;
		grid-template-columns: repeat(3, 1fr);
		gap: var(--spacing-lg);
		margin-bottom: var(--spacing-2xl);
	}

	@media (max-width: 768px) {
		.cast-grid {
			grid-template-columns: 1fr;
		}
	}

	.cast-card {
		display: flex;
		align-items: center;
		gap: var(--spacing-md);
		padding: var(--spacing-lg);
		background: var(--bg-card);
		border: 1px solid rgba(255, 255, 255, 0.1);
		border-radius: var(--radius-lg);
		transition: var(--transition-fast);
	}

	.cast-card:hover {
		border-color: rgba(255, 255, 255, 0.2);
		transform: translateY(-2px);
	}

	.cast-photo {
		width: 80px;
		height: 80px;
		border-radius: 50%;
		object-fit: cover;
		border: 2px solid var(--primary);
	}

	.cast-info {
		flex: 1;
	}

	.cast-role {
		font-size: 0.75rem;
		color: var(--primary);
		text-transform: uppercase;
		letter-spacing: 0.05em;
		margin-bottom: var(--spacing-xs);
	}

	.cast-name {
		font-weight: 600;
	}

	/* Synopsis Section */
	.synopsis-section {
		background: var(--bg-card);
		border: 1px solid rgba(255, 255, 255, 0.1);
		border-radius: var(--radius-xl);
		padding: var(--spacing-xl);
	}

	.synopsis-text {
		color: var(--text-secondary);
		line-height: 1.8;
	}
</style>

<div class="movie-details-container">
	<?php if ($notFound): ?>
		<!-- Not Found State -->
		<div class="not-found">
			<i class="fas fa-film not-found-icon"></i>
			<h2>No Results Found</h2>
			<p>We couldn't find any movies matching "<?php echo e($searchTerm ?? ''); ?>"</p>
			<a href="userdashboard.php" class="btn btn-primary btn-lg">
				<i class="fas fa-home"></i> Back to Dashboard
			</a>
		</div>

	<?php elseif ($movie): ?>
		<!-- Movie Header -->
		<?php
		$posterUrl = $movie['poster'];
		if (!empty($posterUrl) && (strpos($posterUrl, 'http://') === 0 || strpos($posterUrl, 'https://') === 0)) {
			$posterSrc = $posterUrl;
		} else {
			$posterSrc = 'Image/' . $posterUrl;
		}
		?>
		<div class="movie-header animate-fadeIn">
			<div class="movie-poster">
				<img src="<?php echo e($posterSrc); ?>" alt="<?php echo e($movie['Movie_Name']); ?>"
					onerror="this.src='Images/placeholder.png'">
			</div>

			<div class="movie-info">
				<h1 class="movie-title"><?php echo e($movie['Movie_Name']); ?></h1>

				<div class="movie-meta">
					<span class="meta-badge genre-badge">
						<i class="fas fa-tag"></i>
						<?php echo e($movie['type']); ?>
					</span>
					<span class="meta-badge">
						<i class="fas fa-clock"></i>
						<?php echo e($movie['RunTime']); ?>
					</span>
					<span class="meta-badge">
						<i class="fas fa-calendar"></i>
						<?php echo e($movie['Release_date']); ?>
					</span>
				</div>

				<!-- Trailer -->
				<div class="trailer-section">
					<h3><i class="fas fa-play-circle"></i> Watch Trailer</h3>
					<div class="trailer-container">
						<iframe src="https://www.youtube.com/embed/<?php echo e($movie['trailer']); ?>?rel=0"
							allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
							allowfullscreen>
						</iframe>
					</div>
				</div>

				<div class="movie-actions">
					<a href="booking.php" class="book-btn">
						<i class="fas fa-ticket"></i>
						Book Tickets
					</a>
					<?php if (!empty($movie['wiki'])): ?>
						<a href="<?php echo e($movie['wiki']); ?>" target="_blank" class="wiki-btn">
							<i class="fab fa-wikipedia-w"></i>
							More Info
						</a>
					<?php endif; ?>
				</div>
			</div>
		</div>

		<!-- Cast Section -->
		<h2 class="section-title"><i class="fas fa-users"></i> Cast & Crew</h2>
		<div class="cast-grid">
			<div class="cast-card">
				<img src="Image/<?php echo e($movie['ActorImg']); ?>" alt="Actor" class="cast-photo"
					onerror="this.src='Images/person_placeholder.png'">
				<div class="cast-info">
					<span class="cast-role">Lead Actor</span>
					<span class="cast-name"><?php echo e($movie['Actor']); ?></span>
				</div>
			</div>

			<div class="cast-card">
				<img src="Image/<?php echo e($movie['ActressImg']); ?>" alt="Actress" class="cast-photo"
					onerror="this.src='Images/person_placeholder.png'">
				<div class="cast-info">
					<span class="cast-role">Lead Actress</span>
					<span class="cast-name"><?php echo e($movie['Actress']); ?></span>
				</div>
			</div>

			<div class="cast-card">
				<img src="Image/<?php echo e($movie['DirectorImg']); ?>" alt="Director" class="cast-photo"
					onerror="this.src='Images/person_placeholder.png'">
				<div class="cast-info">
					<span class="cast-role">Director</span>
					<span class="cast-name"><?php echo e($movie['Director']); ?></span>
				</div>
			</div>
		</div>

		<!-- Synopsis Section -->
		<h2 class="section-title"><i class="fas fa-align-left"></i> Synopsis</h2>
		<div class="synopsis-section">
			<p class="synopsis-text"><?php echo e($movie['Description']); ?></p>
		</div>
	<?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>