<?php
/**
 * TMDB API Endpoint
 * AJAX endpoint for searching and fetching movie data from TMDB
 */

header('Content-Type: application/json');

require_once 'includes/tmdb.php';

$action = $_GET['action'] ?? '';
$response = ['success' => false, 'error' => 'Invalid action'];

switch ($action) {
    case 'search':
        $query = $_GET['query'] ?? '';
        if (strlen($query) < 2) {
            $response = ['success' => false, 'error' => 'Query too short'];
            break;
        }

        $results = TMDB::searchMovies($query);
        if (isset($results['error'])) {
            $response = ['success' => false, 'error' => $results['error']];
        } else {
            // Format results with poster URLs
            $movies = [];
            foreach ($results['results'] ?? [] as $movie) {
                $movies[] = [
                    'id' => $movie['id'],
                    'title' => $movie['title'],
                    'release_date' => $movie['release_date'] ?? '',
                    'year' => !empty($movie['release_date']) ? substr($movie['release_date'], 0, 4) : '',
                    'poster' => TMDB::getPosterUrl($movie['poster_path'] ?? '', 'w92'),
                    'poster_full' => TMDB::getPosterUrl($movie['poster_path'] ?? '', 'w500'),
                    'overview' => substr($movie['overview'] ?? '', 0, 150) . '...',
                    'rating' => $movie['vote_average'] ?? 0
                ];
            }
            $response = [
                'success' => true,
                'results' => $movies,
                'total' => $results['total_results'] ?? 0
            ];
        }
        break;

    case 'details':
        $tmdbId = intval($_GET['id'] ?? 0);
        if ($tmdbId <= 0) {
            $response = ['success' => false, 'error' => 'Invalid movie ID'];
            break;
        }

        $movie = TMDB::getFullMovieData($tmdbId);
        if (isset($movie['error'])) {
            $response = ['success' => false, 'error' => $movie['error']];
        } else {
            // Add full image URLs
            $movie['poster_url'] = TMDB::getPosterUrl($movie['poster']);
            $movie['backdrop_url'] = TMDB::getBackdropUrl($movie['backdrop']);
            $movie['actor_img_url'] = TMDB::getProfileUrl($movie['actor_img']);
            $movie['actress_img_url'] = TMDB::getProfileUrl($movie['actress_img']);
            $movie['director_img_url'] = TMDB::getProfileUrl($movie['director_img']);

            $response = ['success' => true, 'movie' => $movie];
        }
        break;

    case 'trending':
        $results = TMDB::getTrending();
        if (isset($results['error'])) {
            $response = ['success' => false, 'error' => $results['error']];
        } else {
            $movies = [];
            foreach ($results['results'] ?? [] as $movie) {
                $movies[] = [
                    'id' => $movie['id'],
                    'title' => $movie['title'],
                    'poster' => TMDB::getPosterUrl($movie['poster_path'] ?? ''),
                    'rating' => $movie['vote_average'] ?? 0
                ];
            }
            $response = ['success' => true, 'results' => $movies];
        }
        break;

    default:
        $response = ['success' => false, 'error' => 'Unknown action'];
}

echo json_encode($response);
