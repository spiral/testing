<?php

declare(strict_types=1);

namespace Spiral\Testing\Tests\Http;

use Nyholm\Psr7\Response;
use Spiral\Testing\Http\TestResponse;
use Testo\Assert;
use Testo\Test;

#[Test]
final class TestResponseCookiesTest
{
    public function parsesCookieWithAttributes(): void
    {
        $response = new TestResponse(new Response(200, ['Set-Cookie' => 'token=a%20b; Path=/; HttpOnly']));

        Assert::same($response->getCookies(), ['token' => 'a b']);
    }

    public function parsesCookieWithoutAttributes(): void
    {
        $response = new TestResponse(new Response(200, ['Set-Cookie' => 'token=abc']));

        Assert::same($response->getCookies(), ['token' => 'abc']);
    }

    public function keepsEqualsSignsInValue(): void
    {
        $response = new TestResponse(new Response(200, ['Set-Cookie' => 'token=YWJj==; Path=/']));

        $response->assertCookieSame('token', 'YWJj==');
    }
}
