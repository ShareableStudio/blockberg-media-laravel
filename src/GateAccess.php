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

use Blockberg\Media\Access\Access;
use Blockberg\Media\Access\Permission;
use Blockberg\Media\Storage\StoragePath;
use Illuminate\Contracts\Auth\Access\Gate;

/**
 * Asks a gate of the application, with the permission and the path.
 */
final class GateAccess implements Access
{
    public function __construct(
        private readonly Gate $gate,
        private readonly string $ability,
    ) {
    }

    public function allows(Permission $permission, StoragePath $path): bool
    {
        return $this->gate->allows($this->ability, [$permission, $path]);
    }
}
