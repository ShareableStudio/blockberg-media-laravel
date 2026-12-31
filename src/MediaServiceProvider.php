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

namespace Blockberg\Media\Laravel;

use Blockberg\Media\Access\DenyAll;
use Blockberg\Media\Config;
use Blockberg\Media\MediaLibrary;
use Illuminate\Contracts\Auth\Access\Gate;
use Illuminate\Contracts\Events\Dispatcher;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\ServiceProvider;

/**
 * Registers the library and its route. An application that needs more, such as a folder for each user, binds
 * `Blockberg\Media\Config` itself.
 */
final class MediaServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/blockberg-media.php', 'blockberg-media');

        // Bound, not shared: a worker serves many users, and a Config may depend on the one signed in.
        $this->app->bindIf(Config::class, static function (Application $app): Config {
            $settings = $app->make('config')->get('blockberg-media');
            $gate = $app->make(Gate::class);
            // By class, because an object in a configuration file can't be cached.
            $floes = array_map(
                static fn (mixed $floe): mixed => is_string($floe) ? $app->make($floe) : $floe,
                $settings['options']['floes'] ?? [],
            );

            return new Config(...['floes' => $floes] + $settings['options'] + [
                'folder' => $settings['folder'],
                'url' => $settings['url'],
                'access' => $gate->has($settings['gate']) ? new GateAccess($gate, $settings['gate']) : new DenyAll(),
                'csrf' => new SessionToken($app->make('session.store')),
                'events' => new EventBridge($app->make(Dispatcher::class)),
            ]);
        });
        $this->app->bind(MediaLibrary::class, static fn (Application $app): MediaLibrary => new MediaLibrary($app->make(Config::class)));
    }

    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__ . '/../routes/blockberg-media.php');

        if ($this->app->runningInConsole()) {
            $this->publishes([__DIR__ . '/../config/blockberg-media.php' => $this->app->configPath('blockberg-media.php')], 'blockberg-media-config');
        }
    }
}
