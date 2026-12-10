<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DestinationController;
use Illuminate\Support\Facades\Route;

$resolvePublicStorageFile = function (string $relativePath): ?string {
    $cleanPath = ltrim(str_replace('\\', '/', $relativePath), '/');
    $cleanPath = preg_replace('#^(public/|storage/)#i', '', $cleanPath);
    if ($cleanPath === '' || str_contains($cleanPath, '..')) {
        return null;
    }

    $baseDir = realpath(storage_path('app/public'));
    if ($baseDir !== false) {
        $exactPath = $baseDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $cleanPath);
        $realExact = realpath($exactPath);
        if ($realExact !== false && str_starts_with($realExact, $baseDir . DIRECTORY_SEPARATOR) && is_file($realExact)) {
            return $realExact;
        }

        // Fallback case-insensitive per segmen folder & nama file untuk Linux container
        $currentDir = $baseDir;
        $segments = explode('/', $cleanPath);
        $found = true;
        foreach ($segments as $segment) {
            if ($segment === '' || $segment === '.' || $segment === '..' || !is_dir($currentDir)) {
                $found = false;
                break;
            }

            $targetLower = strtolower($segment);
            $matched = null;
            foreach (scandir($currentDir) as $entry) {
                if ($entry === '.' || $entry === '..') {
                    continue;
                }
                if (strtolower($entry) === $targetLower) {
                    $matched = $currentDir . DIRECTORY_SEPARATOR . $entry;
                    break;
                }
            }

            if ($matched === null) {
                $found = false;
                break;
            }
            $currentDir = $matched;
        }

        if ($found) {
            $realMatched = realpath($currentDir);
            if ($realMatched !== false && str_starts_with($realMatched, $baseDir . DIRECTORY_SEPARATOR) && is_file($realMatched)) {
                return $realMatched;
            }
        }
    }

    // Fallback ke folder public/ dan public/images/ (untuk foto dari seeder)
    $publicExact = public_path(str_replace('/', DIRECTORY_SEPARATOR, $cleanPath));
    if (is_file($publicExact)) {
        return $publicExact;
    }

    $publicImagesExact = public_path('images' . DIRECTORY_SEPARATOR . basename($cleanPath));
    if (is_file($publicImagesExact)) {
        return $publicImagesExact;
    }

    return null;
};

Route::get('/', [DashboardController::class, 'home'])->name('home');
Route::get('/tentang-kami', [DashboardController::class, 'about'])->name('about');
Route::get('/destinasi', [DestinationController::class, 'publicIndex'])->name('destinations.index');
Route::get('/destinasi/{slug}', [DestinationController::class, 'publicShow'])->name('destinations.show');

Route::get('/foto-destinasi/{file}', function (string $file) use ($resolvePublicStorageFile) {
    $safeName = basename($file);
    $fullPath = $resolvePublicStorageFile('destinations/' . $safeName);

    if ($fullPath === null) {
        abort(404);
    }

    return response()->file($fullPath);
})->name('destinations.photo');

Route::get('/storage/{path}', function (string $path) use ($resolvePublicStorageFile) {
    if (str_contains($path, '..')) {
        abort(403);
    }

    $fullPath = $resolvePublicStorageFile($path);

    if ($fullPath === null) {
        abort(404);
    }

    return response()->file($fullPath);
})->where('path', '.*');

require __DIR__.'/auth.php';
require __DIR__.'/user.php';
require __DIR__.'/admin.php';
