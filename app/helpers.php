<?php

if (!function_exists('getYouTubeId')) {
    function getYouTubeId($url)
    {
        if (str_contains($url, 'youtube.com') || str_contains($url, 'youtu.be')) {
            preg_match(
                '/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/',
                $url,
                $matches
            );
            return $matches[1] ?? null;
        }
        return null;
    }
}