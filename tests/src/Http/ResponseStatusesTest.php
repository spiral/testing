<?php

declare(strict_types=1);

namespace Spiral\Testing\Tests\Http;

use Nyholm\Psr7\Response;
use Spiral\Testing\Http\TestResponse;
use Spiral\Testing\Tests\TestCase;
use Testo\Assert;
use Testo\Assert\State\Assertion\AssertionException;
use Testo\Data\DataSet;
use Testo\Expect;
use Testo\Test;

final class ResponseStatusesTest extends TestCase
{
    #[Test]
    public function testGetOk(): void
    {
        $response = $this->fakeHttp()->get('/status/200');
        $response->assertOk();
        $response->assertStatus(200);
    }

    #[Test]
    public function testGetWithStatusCreated(): void
    {
        $response = $this->fakeHttp()->get('/status/201');
        $response->assertCreated();
        $response->assertStatus(201);
    }

    #[Test]
    public function testGetWithStatusAccepted(): void
    {
        $response = $this->fakeHttp()->get('/status/202');
        $response->assertAccepted();
        $response->assertStatus(202);
    }

    #[Test]
    public function testGetWithStatusNotFound(): void
    {
        $response = $this->fakeHttp()->get('/status/404');
        $response->assertNotFound();
        $response->assertStatus(404);
    }

    #[Test]
    public function testGetWithStatusForbidden(): void
    {
        $response = $this->fakeHttp()->get('/status/403');
        $response->assertForbidden();
        $response->assertStatus(403);
    }

    #[Test]
    public function testGetWithStatusUnauthorized(): void
    {
        $response = $this->fakeHttp()->get('/status/401');
        $response->assertUnauthorized();
        $response->assertStatus(401);
    }

    #[Test]
    public function testGetWithStatusUnprocessable(): void
    {
        $response = $this->fakeHttp()->get('/status/422');
        $response->assertUnprocessable();
        $response->assertStatus(422);
    }

    #[Test]
    public function testGetWithStatusNoContent(): void
    {
        $this->fakeHttp()->get('/status/204')->assertNoContent();
    }

    #[Test]
    public function testNoContentFailsWhenBodyWasWritten(): void
    {
        $response = new Response(204);
        $response->getBody()->write('not empty');

        Expect::exception(AssertionException::class)->withMessageContaining('Response content should be empty.');

        (new TestResponse($response))->assertNoContent();
    }

    #[Test]
    public function testNoContentFailsWhenBodyWasAlreadyRead(): void
    {
        $response = new TestResponse(new Response(204, [], 'not empty'));
        $response->assertBodySame('not empty');

        Expect::exception(AssertionException::class)->withMessageContaining('Response content should be empty.');

        $response->assertNoContent();
    }

    #[Test]
    #[DataSet([201, true], '201')]
    #[DataSet([302, true], '302')]
    #[DataSet([308, true], '308')]
    #[DataSet([200, false], '200')]
    #[DataSet([304, false], '304')]
    public function testIsRedirect(int $status, bool $expected): void
    {
        Assert::same((new TestResponse(new Response($status)))->isRedirect(), $expected);
    }
}
