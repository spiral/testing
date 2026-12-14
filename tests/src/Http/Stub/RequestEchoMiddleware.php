<?php

declare(strict_types=1);

namespace Spiral\Testing\Tests\Http\Stub;

use Nyholm\Psr7\Response;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;

/**
 * Answers every request with a JSON dump of the request itself.
 */
final class RequestEchoMiddleware implements MiddlewareInterface
{
    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        return new Response(200, ['Content-Type' => 'application/json'], \json_encode([
            'method' => $request->getMethod(),
            'uri' => (string) $request->getUri(),
            'query' => $request->getQueryParams(),
            'parsedBody' => $request->getParsedBody(),
            'body' => (string) $request->getBody(),
            'cookies' => $request->getCookieParams(),
            'server' => $request->getServerParams(),
            'authorization' => $request->getHeaderLine('Authorization'),
            'xTest' => $request->getHeaderLine('X-Test'),
            'attributes' => $request->getAttributes(),
        ], \JSON_THROW_ON_ERROR));
    }
}
