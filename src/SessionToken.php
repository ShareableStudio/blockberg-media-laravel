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

use Blockberg\Media\Security\Csrf;
use Illuminate\Contracts\Session\Session;

/**
 * Laravel's own token, so one header satisfies its middleware and the library.
 */
final class SessionToken implements Csrf
{
    public function __construct(
        private readonly Session $session,
    ) {
    }

    public function token(): string
    {
        return (string) $this->session->token();
    }

    public function check(string $token): bool
    {
        $expected = $this->token();

        return $expected !== '' && hash_equals($expected, $token);
    }
}
