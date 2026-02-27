<?php
/**
 * TMDB API Helper Class
 * Provides methods to interact with The Movie Database API
 */

class TMDB
{
    private const API_KEY = '5f37f5e05779b2be47337e126339089e';
    private const BASE_URL = 'https://api.themoviedb.org/3';
    private const IMAGE_BASE_URL = 'https://image.tmdb.org/t/p/';

    /**
     * Make API request to TMDB
     */
    private static function request($endpoint, $params = [])
    {
        $params['api_key'] = self::API_KEY;
        $url = self::BASE_URL . $endpoint . '?' . http_build_query($params);

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_HTTPHEADER => [
                'Accept: application/json'
            ]
        ]);

        $response = curl_exec($ch);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            return ['error' => $error];
        }

        return json_decode($response, true);
    }

    /**
     * Search for movies by title
     */
    public static function searchMovies($query, $page = 1)
    {
        return self::request('/search/movie', [
            'query' => $query,
            'page' => $page,
            'include_adult' => false
        ]);
    }

    /**
     * Get movie details by TMDB ID
     */
    public static function getMovieDetails($tmdbId)
    {
        return self::request("/movie/{$tmdbId}");
    }

    /**
     * Get movie credits (cast and crew)
     */
    public static function getMovieCredits($tmdbId)
    {
        return self::request("/movie/{$tmdbId}/credits");
    }

    /**
     * Get movie videos (trailers, teasers, etc.)
     */
    public static function getMovieVideos($tmdbId)
    {
        return self::request("/movie/{$tmdbId}/videos");
    }

    /**
     * Get full movie data including credits and videos
     */
    public static function getFullMovieData($tmdbId)
    {
        $movie = self::getMovieDetails($tmdbId);
        if (isset($movie['error']) || !isset($movie['id'])) {
            return $movie;
        }

        $credits = self::getMovieCredits($tmdbId);
        $videos = self::getMovieVideos($tmdbId);

        // Get director
        $director = '';
        $directorImg = '';
        if (isset($credits['crew'])) {
            foreach ($credits['crew'] as $person) {
                if ($person['job'] === 'Director') {
                    $director = $person['name'];
                    $directorImg = $person['profile_path'] ?? '';
                    break;
                }
            }
        }

        // Get lead actors (first 2)
        $actor = '';
        $actorImg = '';
        $actress = '';
        $actressImg = '';
        if (isset($credits['cast'])) {
            $castCount = 0;
            foreach ($credits['cast'] as $person) {
                if ($castCount === 0) {
                    $actor = $person['name'];
                    $actorImg = $person['profile_path'] ?? '';
                } elseif ($castCount === 1) {
                    $actress = $person['name'];
                    $actressImg = $person['profile_path'] ?? '';
                    break;
                }
                $castCount++;
            }
        }

        // Get YouTube trailer
        $trailer = '';
        if (isset($videos['results'])) {
            foreach ($videos['results'] as $video) {
                if ($video['site'] === 'YouTube' && ($video['type'] === 'Trailer' || $video['type'] === 'Teaser')) {
                    $trailer = $video['key'];
                    break;
                }
            }
        }

        // Format runtime
        $runtime = '';
        if (isset($movie['runtime']) && $movie['runtime'] > 0) {
            $hours = floor($movie['runtime'] / 60);
            $mins = $movie['runtime'] % 60;
            $runtime = ($hours > 0 ? "{$hours}h " : '') . "{$mins}m";
        }

        // Get genres
        $genres = [];
        if (isset($movie['genres'])) {
            foreach ($movie['genres'] as $genre) {
                $genres[] = $genre['name'];
            }
        }

        return [
            'tmdb_id' => $movie['id'],
            'title' => $movie['title'],
            'overview' => $movie['overview'] ?? '',
            'release_date' => $movie['release_date'] ?? '',
            'runtime' => $runtime,
            'genres' => implode(', ', $genres),
            'poster' => $movie['poster_path'] ?? '',
            'backdrop' => $movie['backdrop_path'] ?? '',
            'rating' => $movie['vote_average'] ?? 0,
            'director' => $director,
            'director_img' => $directorImg,
            'actor' => $actor,
            'actor_img' => $actorImg,
            'actress' => $actress,
            'actress_img' => $actressImg,
            'trailer' => $trailer,
            'cast' => array_slice($credits['cast'] ?? [], 0, 10)
        ];
    }

    /**
     * Get poster URL
     */
    public static function getPosterUrl($path, $size = 'w500')
    {
        if (empty($path)) {
            return '';
        }
        return self::IMAGE_BASE_URL . $size . $path;
    }

    /**
     * Get backdrop URL
     */
    public static function getBackdropUrl($path, $size = 'w1280')
    {
        if (empty($path)) {
            return '';
        }
        return self::IMAGE_BASE_URL . $size . $path;
    }

    /**
     * Get profile image URL
     */
    public static function getProfileUrl($path, $size = 'w185')
    {
        if (empty($path)) {
            return '';
        }
        return self::IMAGE_BASE_URL . $size . $path;
    }

    /**
     * Get trending movies
     */
    public static function getTrending($timeWindow = 'week')
    {
        return self::request("/trending/movie/{$timeWindow}");
    }

    /**
     * Get now playing movies
     */
    public static function getNowPlaying($page = 1)
    {
        return self::request('/movie/now_playing', ['page' => $page]);
    }

    /**
     * Get upcoming movies
     */
    public static function getUpcoming($page = 1)
    {
        return self::request('/movie/upcoming', ['page' => $page]);
    }
}
