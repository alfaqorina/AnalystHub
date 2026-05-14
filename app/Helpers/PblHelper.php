<?php

namespace App\Helpers;

class PblHelper
{
    public static function getGooglePreviewUrl($url)
    {
        if (!$url) return null;
        // convert /edit or /view to /viewform for forms; otherwise return as-is
        if (str_contains($url, 'docs.google.com/forms')) {
            return str_replace('/edit', '/viewform', $url);
        }
        return $url;
    }

    public static function getSpreadsheetPreviewUrl($url)
    {
        if (!$url) return null;
        if (str_contains($url, 'spreadsheets.google.com')) {
            return str_replace('/edit', '/preview', $url);
        }
        return $url;
    }

    public static function isPdfPath($path)
    {
        if (!$path) return false;
        return pathinfo($path, PATHINFO_EXTENSION) === 'pdf';
    }
}
