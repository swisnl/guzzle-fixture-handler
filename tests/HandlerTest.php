<?php

namespace Swis\Guzzle\Fixture\Tests;

use GuzzleHttp\Client;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use GuzzleHttp\Psr7\Uri;
use PHPUnit\Framework\TestCase;
use Swis\Guzzle\Fixture\Handler;
use Swis\Guzzle\Fixture\ResponseBuilder;
use Swis\Http\Fixture\ResponseBuilderInterface;

class HandlerTest extends TestCase
{
    /**
     * @test
     */
    public function itCallsTheResponseBuilderOnInvoke()
    {
        $request = new Request('GET', new Uri('https://example.com'));
        /** @var \PHPUnit\Framework\MockObject\MockObject&ResponseBuilderInterface $responseBuilder */
        $responseBuilder = $this->getMockBuilder(ResponseBuilderInterface::class)->getMock();
        $responseBuilder->expects($this->once())
            ->method('build')
            ->with($request)
            ->willReturn(new Response());

        $handler = new Handler($responseBuilder);
        /* @noinspection ImplicitMagicMethodCallInspection */
        $handler->__invoke($request, []);
    }

    /**
     * @test
     */
    public function itCanBeUsedWithAGuzzleClient(): void
    {
        $handler = new Handler(new ResponseBuilder(__DIR__.'/_fixtures'));
        $client = new Client(['handler' => HandlerStack::create($handler), 'http_errors' => false]);

        $response = $client->request('GET', 'https://example.com/api/articles');

        $this->assertSame(500, $response->getStatusCode());
        $this->assertSame('PHPUnit', $response->getHeaderLine('X-Made-With'));
        $this->assertSame(file_get_contents(__DIR__.'/_fixtures/example.com/api/articles.mock'), (string) $response->getBody());
        $this->assertSame('https://example.com/api/articles', (string) $handler->getLastRequest()->getUri());
        $this->assertArrayHasKey('http_errors', $handler->getLastOptions());
    }

    /**
     * @test
     */
    public function itDelegatesTheQueueToTheMockHandler(): void
    {
        /** @var \PHPUnit\Framework\MockObject\MockObject&ResponseBuilderInterface $responseBuilder */
        $responseBuilder = $this->getMockBuilder(ResponseBuilderInterface::class)->getMock();
        $responseBuilder->method('build')->willReturn(new Response(200));

        $handler = new Handler($responseBuilder, [new Response(201)]);
        $this->assertCount(1, $handler);

        $handler->append(new Response(202));
        $this->assertCount(2, $handler);

        // Queued responses take precedence, the fixture response is appended to the back of the queue
        $response = $handler(new Request('GET', 'https://example.com'), [])->wait();
        $this->assertSame(201, $response->getStatusCode());
        $this->assertCount(2, $handler);

        $handler->reset();
        $this->assertCount(0, $handler);
    }

    /**
     * @test
     */
    public function itCallsTheFulfilledCallback(): void
    {
        /** @var \PHPUnit\Framework\MockObject\MockObject&ResponseBuilderInterface $responseBuilder */
        $responseBuilder = $this->getMockBuilder(ResponseBuilderInterface::class)->getMock();
        $responseBuilder->method('build')->willReturn(new Response(200));

        $fulfilled = null;
        $handler = new Handler($responseBuilder, null, static function ($response) use (&$fulfilled) {
            $fulfilled = $response;
        });

        $response = $handler(new Request('GET', 'https://example.com'), [])->wait();

        $this->assertSame($response, $fulfilled);
    }
}
