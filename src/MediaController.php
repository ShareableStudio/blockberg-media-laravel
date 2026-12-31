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

use Blockberg\Media\MediaLibrary;
use Illuminate\Http\Request;
use Nyholm\Psr7\Factory\Psr17Factory;
use Symfony\Bridge\PsrHttpMessage\Factory\HttpFoundationFactory;
use Symfony\Bridge\PsrHttpMessage\Factory\PsrHttpFactory;
use Symfony\Component\HttpFoundation\Response;

/** @internal */
final class MediaController
{
    public function __invoke(Request $request, MediaLibrary $library): Response
    {
        $factory = new Psr17Factory();
        $response = $library->handle((new PsrHttpFactory($factory, $factory, $factory, $factory))->createRequest($request));

        // Streamed, so a large download is not held in memory.
        return (new HttpFoundationFactory())->createResponse($response, $response->hasHeader('Content-Disposition'));
    }
}
