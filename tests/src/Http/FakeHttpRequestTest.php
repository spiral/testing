<?php

declare(strict_types=1);

namespace Spiral\Testing\Tests\Http;

use Nyholm\Psr7\Stream;
use Spiral\Testing\Http\FakeHttp;
use Spiral\Testing\Http\FileFactory;
use Spiral\Testing\Tests\Http\Stub\RequestEchoMiddleware;
use Spiral\Testing\Tests\TestCase;
use Testo\Assert;
use Testo\Codecov\Covers;
use Testo\Expect;
use Testo\Test;

/**
 * Checks the request {@see FakeHttp} builds; {@see RequestEchoMiddleware} answers with a dump of it.
 */
#[Covers(FakeHttp::class)]
final class FakeHttpRequestTest extends TestCase
{
    #[Test]
    public function arrayDataBecomesTheParsedBodyOfEveryMethod(): void
    {
        $http = $this->http();

        foreach (['patch' => 'PATCH', 'put' => 'PUT', 'delete' => 'DELETE'] as $call => $method) {
            $request = $http->$call('/resource', ['name' => 'Alice'])->getJsonParsedBody();

            Assert::same($request['method'], $method);
            Assert::same($request['parsedBody'], ['name' => 'Alice']);
        }
    }

    #[Test]
    public function streamDataBecomesTheRawBodyOfEveryMethod(): void
    {
        $http = $this->http();

        foreach (['patch' => 'PATCH', 'put' => 'PUT', 'delete' => 'DELETE'] as $call => $method) {
            $request = $http->$call('/resource', Stream::create('raw'))->getJsonParsedBody();

            Assert::same($request['method'], $method);
            Assert::same($request['body'], 'raw');
            Assert::null($request['parsedBody']);
        }
    }

    #[Test]
    public function jsonDataIsEncodedIntoTheBodyOfEveryMethod(): void
    {
        $http = $this->http();

        foreach (['patchJson' => 'PATCH', 'putJson' => 'PUT', 'deleteJson' => 'DELETE'] as $call => $method) {
            $request = $http->$call('/resource', ['name' => 'Alice'])->getJsonParsedBody();

            Assert::same($request['method'], $method);
            Assert::same($request['body'], '{"name":"Alice"}');
        }
    }

    #[Test]
    public function scalarDataIsRejected(): never
    {
        Expect::exception(\InvalidArgumentException::class)
            ->withMessage('$data should be an array or an object.');

        $this->http()->put('/resource', 'name=Alice');
    }

    #[Test]
    public function scalarJsonDataIsRejected(): never
    {
        Expect::exception(\InvalidArgumentException::class)
            ->withMessageContaining('$data should be array or instance of');

        $this->http()->putJson('/resource', 'name=Alice');
    }

    #[Test]
    public function queryOfTheUriIsMergedWithTheQueryArgument(): void
    {
        $request = $this->http()->get('/resource?page=2&sort=name', ['sort' => 'date'])->getJsonParsedBody();

        Assert::same($request['query'], ['page' => '2', 'sort' => 'date']);
    }

    #[Test]
    public function mergedQueryIsWrittenIntoTheUri(): void
    {
        $request = $this->http()->createRequest('/resource?page=2&sort=name', 'GET', ['sort' => 'date'], [], []);

        Assert::same($request->getUri()->getQuery(), 'page=2&sort=date');
    }

    #[Test]
    public function queryOfTheUriIsKeptWithoutQueryArgument(): void
    {
        $request = $this->http()->createRequest('/resource?tags[]=a', 'GET', [], [], []);

        Assert::same($request->getUri()->getQuery(), 'tags%5B%5D=a');
        Assert::same($request->getQueryParams(), ['tags' => ['a']]);
    }

    #[Test]
    public function attributesAreAddedToTheRequest(): void
    {
        $request = $this->http()->getWithAttributes('/resource', ['tenant' => 'acme'])->getJsonParsedBody();

        Assert::same($request['method'], 'GET');
        Assert::same($request['attributes']['tenant'], 'acme');
    }

    #[Test]
    public function defaultServerVariablesAreSentUntilFlushed(): void
    {
        $http = $this->http()->withServerVariables(['REMOTE_ADDR' => '10.0.0.1']);

        Assert::same($http->get('/resource')->getJsonParsedBody()['server'], ['REMOTE_ADDR' => '10.0.0.1']);
        Assert::same($http->flushServerVariables()->get('/resource')->getJsonParsedBody()['server'], []);
    }

    #[Test]
    public function defaultCookiesAreMergedWithTheRequestOnesUntilFlushed(): void
    {
        $http = $this->http()->withCookies(['a' => '1'])->withCookie('b', '2');

        Assert::same(
            $http->get('/resource', cookies: ['c' => '3'])->getJsonParsedBody()['cookies'],
            ['a' => '1', 'b' => '2', 'c' => '3'],
        );
        Assert::same($http->flushCookies()->get('/resource')->getJsonParsedBody()['cookies'], []);
    }

    #[Test]
    public function authorizationTokenIsSentAsAHeaderUntilHeadersAreFlushed(): void
    {
        $http = $this->http()->withAuthorizationToken('secret')->withHeader('X-Test', 'yes');

        $request = $http->get('/resource')->getJsonParsedBody();
        Assert::same($request['authorization'], 'Bearer secret');
        Assert::same($request['xTest'], 'yes');

        $request = $http->flushHeaders()->withAuthorizationToken('secret', 'Basic')->get('/resource')->getJsonParsedBody();
        Assert::same($request['authorization'], 'Basic secret');
        Assert::same($request['xTest'], '');
    }

    #[Test]
    public function fileFactoryIsShared(): void
    {
        $http = $this->http();

        Assert::instanceOf($http->getFileFactory(), FileFactory::class);
        Assert::same($http->getFileFactory(), $http->getFileFactory());
    }

    private function http(): FakeHttp
    {
        return $this->fakeHttp()->withMiddleware(RequestEchoMiddleware::class);
    }
}
