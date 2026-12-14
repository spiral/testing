<?php

declare(strict_types=1);

namespace Spiral\Testing\Tests\Http;

use Nyholm\Psr7\Response;
use Spiral\Testing\Http\TestResponse;
use Testo\Assert\State\Assertion\AssertionException;
use Testo\Data\DataSet;
use Testo\Expect;
use Testo\Test;

#[Test]
final class TestResponseHeadersTest
{
    #[DataSet(['0'], 'zero')]
    #[DataSet([''], 'empty string')]
    public function comparesFalsyExpectedValue(string $expected): void
    {
        $response = new TestResponse(new Response(200, ['X-Count' => '5']));

        Expect::exception(AssertionException::class)->withMessageContaining('Header [X-Count] was found');

        $response->assertHasHeader('X-Count', $expected);
    }

    public function matchesZeroValue(): void
    {
        $response = new TestResponse(new Response(200, ['X-Count' => '0']));

        $response->assertHasHeader('X-Count', '0');
    }
}
