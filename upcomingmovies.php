<?php
/**
 * Upcoming Movies Page - Movie Mania
 * Display movies that haven't been released yet
 */
session_start();
$pageTitle = 'Coming Soon';
$showBackButton = true;

require_once 'includes/db.php';

// Fetch upcoming movies (release date > today)
$upcomingMovies = [];
$qry = "SELECT * FROM movies WHERE Release_date > CURDATE() ORDER BY Release_date ASC";
$result = mysqli_query($con, $qry);
while ($row = mysqli_fetch_assoc($result)) {
  $upcomingMovies[] = $row;
}

require_once 'includes/header.php';
?>

<style>
  .upcoming-container {
    max-width: 1200px;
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

  /* Empty State */
  .empty-state {
    text-align: center;
    padding: var(--spacing-2xl);
  }

  .empty-state i {
    font-size: 5rem;
    color: var(--text-muted);
    margin-bottom: var(--spacing-lg);
  }

  .empty-state h2 {
    margin-bottom: var(--spacing-sm);
  }

  .empty-state p {
    color: var(--text-secondary);
  }

  /* Movie Cards Grid */
  .movies-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
    gap: var(--spacing-xl);
  }

  @media (max-width: 400px) {
    .movies-grid {
      grid-template-columns: 1fr;
    }
  }

  /* Movie Card */
  .movie-card {
    background: var(--bg-card);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: var(--radius-xl);
    overflow: hidden;
    transition: var(--transition-normal);
  }

  .movie-card:hover {
    transform: translateY(-8px);
    box-shadow: var(--shadow-xl);
    border-color: rgba(255, 255, 255, 0.2);
  }

  .movie-top {
    display: grid;
    grid-template-columns: 140px 1fr;
    gap: var(--spacing-lg);
    padding: var(--spacing-lg);
  }

  .movie-poster {
    width: 100%;
    aspect-ratio: 2/3;
    object-fit: cover;
    border-radius: var(--radius-lg);
  }

  .movie-info {
    display: flex;
    flex-direction: column;
  }

  .movie-title {
    font-size: 1.25rem;
    font-weight: 700;
    margin-bottom: var(--spacing-sm);
    line-height: 1.3;
  }

  .movie-meta {
    display: flex;
    flex-direction: column;
    gap: var(--spacing-sm);
    margin-bottom: var(--spacing-md);
  }

  .meta-item {
    display: flex;
    align-items: center;
    gap: var(--spacing-sm);
    font-size: 0.875rem;
    color: var(--text-secondary);
  }

  .meta-item i {
    color: var(--primary);
    width: 16px;
  }

  .genre-tag {
    display: inline-flex;
    align-items: center;
    gap: var(--spacing-xs);
    padding: var(--spacing-xs) var(--spacing-sm);
    background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
    border-radius: var(--radius-full);
    font-size: 0.75rem;
    color: white;
    width: fit-content;
  }

  /* Release Countdown */
  .release-badge {
    display: flex;
    align-items: center;
    gap: var(--spacing-sm);
    padding: var(--spacing-sm) var(--spacing-md);
    background: rgba(245, 158, 11, 0.1);
    border: 1px solid var(--accent);
    border-radius: var(--radius-md);
    color: var(--accent);
    font-size: 0.875rem;
    font-weight: 600;
    margin-top: auto;
  }

  /* Trailer Section */
  .movie-trailer {
    background: rgba(0, 0, 0, 0.3);
    padding: var(--spacing-md) var(--spacing-lg) var(--spacing-lg);
  }

  .trailer-label {
    display: flex;
    align-items: center;
    gap: var(--spacing-sm);
    font-size: 0.75rem;
    color: var(--text-secondary);
    text-transform: uppercase;
    letter-spacing: 0.05em;
    margin-bottom: var(--spacing-sm);
  }

  .trailer-container {
    position: relative;
    padding-bottom: 56.25%;
    border-radius: var(--radius-md);
    overflow: hidden;
  }

  .trailer-container iframe {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    border: none;
  }

  /* Synopsis */
  .movie-synopsis {
    padding: var(--spacing-md) var(--spacing-lg) var(--spacing-lg);
  }

  .synopsis-label {
    display: flex;
    align-items: center;
    gap: var(--spacing-sm);
    font-size: 0.75rem;
    color: var(--text-secondary);
    text-transform: uppercase;
    letter-spacing: 0.05em;
    margin-bottom: var(--spacing-sm);
  }

  .synopsis-text {
    font-size: 0.875rem;
    color: var(--text-secondary);
    line-height: 1.6;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
  }

  /* Cast Row */
  .movie-cast {
    display: flex;
    gap: var(--spacing-lg);
    padding: var(--spacing-md) var(--spacing-lg) var(--spacing-lg);
    border-top: 1px solid rgba(255, 255, 255, 0.1);
  }

  .cast-member {
    display: flex;
    align-items: center;
    gap: var(--spacing-sm);
  }

  .cast-photo {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid var(--primary);
  }

  .cast-info {
    line-height: 1.3;
  }

  .cast-role {
    font-size: 0.65rem;
    color: var(--primary);
    text-transform: uppercase;
  }

  .cast-name {
    font-size: 0.75rem;
    font-weight: 500;
  }
</style>

<div class="upcoming-container">
  <div class="page-header animate-fadeIn">
    <h1><i class="fas fa-film"></i> Coming Soon</h1>
    <p>Get a sneak peek at upcoming releases</p>
  </div>

  <?php if (count($upcomingMovies) > 0): ?>
    <div class="movies-grid">
      <?php foreach ($upcomingMovies as $movie):
        $releaseDate = new DateTime($movie['Release_date']);
        $today = new DateTime();
        $daysUntil = $today->diff($releaseDate)->days;
        $posterUrl = $movie['poster'];
        if (!empty($posterUrl) && (strpos($posterUrl, 'http://') === 0 || strpos($posterUrl, 'https://') === 0)) {
          $posterSrc = $posterUrl;
        } else {
          $posterSrc = 'Image/' . $posterUrl;
        }
        ?>
        <div class="movie-card animate-fadeInUp">
          <div class="movie-top">
            <img src="<?php echo e($posterSrc); ?>" alt="<?php echo e($movie['Movie_Name']); ?>" class="movie-poster"
              onerror="this.src='Images/placeholder.png'">

            <div class="movie-info">
              <h2 class="movie-title"><?php echo e($movie['Movie_Name']); ?></h2>

              <div class="movie-meta">
                <span class="genre-tag">
                  <i class="fas fa-tag"></i>
                  <?php echo e($movie['type']); ?>
                </span>
                <span class="meta-item">
                  <i class="fas fa-clock"></i>
                  <?php echo e($movie['RunTime']); ?>
                </span>
                <span class="meta-item">
                  <i class="fas fa-calendar"></i>
                  <?php echo date('M d, Y', strtotime($movie['Release_date'])); ?>
                </span>
              </div>

              <div class="release-badge">
                <i class="fas fa-hourglass-half"></i>
                <?php echo $daysUntil; ?> days until release
              </div>
            </div>
          </div>

          <!-- Trailer -->
          <div class="movie-trailer">
            <div class="trailer-label">
              <i class="fas fa-play-circle"></i>
              Watch Trailer
            </div>
            <div class="trailer-container">
              <iframe src="https://www.youtube.com/embed/<?php echo e($movie['trailer']); ?>?rel=0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                allowfullscreen loading="lazy">
              </iframe>
            </div>
          </div>

          <!-- Synopsis -->
          <div class="movie-synopsis">
            <div class="synopsis-label">
              <i class="fas fa-align-left"></i>
              Synopsis
            </div>
            <p class="synopsis-text">
              <?php echo e($movie['Description']); ?>
            </p>
          </div>

          <!-- Cast -->
          <div class="movie-cast">
            <div class="cast-member">
              <img src="Image/<?php echo e($movie['ActorImg']); ?>" alt="Actor" class="cast-photo"
                onerror="this.src='Images/person_placeholder.png'">
              <div class="cast-info">
                <span class="cast-role">Actor</span>
                <span class="cast-name"><?php echo e($movie['Actor']); ?></span>
              </div>
            </div>
            <div class="cast-member">
              <img src="Image/<?php echo e($movie['DirectorImg']); ?>" alt="Director" class="cast-photo"
                onerror="this.src='Images/person_placeholder.png'">
              <div class="cast-info">
                <span class="cast-role">Director</span>
                <span class="cast-name"><?php echo e($movie['Director']); ?></span>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

  <?php else: ?>
    <div class="empty-state">
      <i class="fas fa-calendar-check"></i>
      <h2>No Upcoming Movies</h2>
      <p>Check back later for new releases!</p>
      <a href="userdashboard.php" class="btn btn-primary btn-lg" style="margin-top: var(--spacing-lg);">
        <i class="fas fa-home"></i> Browse Current Movies
      </a>
    </div>
  <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>