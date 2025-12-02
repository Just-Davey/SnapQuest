<?php

namespace App\Services;
use Illuminate\Support\Facades\Storage;

class AvatarService
{
    public static function generateGradientAvatar($username)
    {
        // Random colors
        $color1 = sprintf('#%06X', mt_rand(0, 0xFFFFFF));
        $color2 = sprintf('#%06X', mt_rand(0, 0xFFFFFF));

        // Simple SVG gradient
        $svg = <<<SVG
        <svg width="200" height="200" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <linearGradient id="grad" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="$color1" />
                    <stop offset="100%" stop-color="$color2" />
                </linearGradient>
            </defs>
            <rect width="200" height="200" fill="url(#grad)" />
        </svg>
        SVG;

        // File name based on username + timestamp
        $fileName = 'avatar_' . $username . '_' . time() . '.svg';

        // Save inside storage/app/public/avatars
        Storage::disk('public')->put("avatars/{$fileName}", $svg);

        return $fileName;
    }
}