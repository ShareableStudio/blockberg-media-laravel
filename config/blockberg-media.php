<?php

/**
 * This file is part of Blockberg Media.
 *
 * @copyright 2026 Shareable.Studio
 * @author    Yang <yang@shareable.studio>
 * @link      https://blockberg.dev
 * @license   MIT (see LICENSE)
 */

declare(strict_types=1);

return [
    // The address of the library, named "blockberg-media": route('blockberg-media', ['r' => 'app']) shows it.
    'path' => 'blockberg-media',

    // "web" gives the session, "auth" lets only signed-in users in.
    'middleware' => ['web', 'auth'],

    // The gate that says who may do what. Until you define it, everything is refused:
    // Gate::define('blockberg-media', fn (User $user, Permission $permission, StoragePath $path) => $user->is_editor);
    'gate' => 'blockberg-media',

    // The folder with the files, and its address. For this one, run: php artisan storage:link
    'folder' => storage_path('app/public/media'),
    'url' => '/storage/media',

    // Any other option of Blockberg\Media\Config, for example 'slugNames' => true or 'maxBytes' => 50 * 1024 * 1024.
    // Floes are named by their class and made by the container: 'floes' => [App\Media\DatedNames::class].
    'options' => [],
];
