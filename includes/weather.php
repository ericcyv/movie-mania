<?php
/**
 * Weather API Helper
 * Fetches weather data from OpenWeatherMap API
 */

class Weather
{
    private const API_KEY = 'b39aa689ecf6edc0984cfefc043ff5ea';
    private const BASE_URL = 'https://api.openweathermap.org/data/2.5';

    /**
     * Get current weather for a city
     */
    public static function getCurrent($city = 'Kota Kinabalu', $country = 'MY')
    {
        $url = self::BASE_URL . "/weather?" . http_build_query([
            'q' => "$city,$country",
            'appid' => self::API_KEY,
            'units' => 'metric' // Celsius
        ]);

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 5,
            CURLOPT_SSL_VERIFYPEER => true
        ]);

        $response = curl_exec($ch);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            return null;
        }

        return json_decode($response, true);
    }

    /**
     * Get weather icon URL
     */
    public static function getIconUrl($iconCode, $size = '2x')
    {
        return "https://openweathermap.org/img/wn/{$iconCode}@{$size}.png";
    }

    /**
     * Format weather data for display
     */
    public static function formatWeather($data)
    {
        if (!$data || isset($data['cod']) && $data['cod'] != 200) {
            return null;
        }

        return [
            'temp' => round($data['main']['temp']),
            'feels_like' => round($data['main']['feels_like']),
            'humidity' => $data['main']['humidity'],
            'description' => ucfirst($data['weather'][0]['description']),
            'icon' => self::getIconUrl($data['weather'][0]['icon']),
            'city' => $data['name'],
            'country' => $data['sys']['country']
        ];
    }

    /**
     * Get formatted current weather
     */
    public static function getFormattedWeather($city = 'Kota Kinabalu', $country = 'MY')
    {
        $data = self::getCurrent($city, $country);
        return self::formatWeather($data);
    }
}
