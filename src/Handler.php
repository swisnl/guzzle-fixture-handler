<?php

namespace Swis\Guzzle\Fixture;

use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\Promise\PromiseInterface;
use Psr\Http\Message\RequestInterface;
use Swis\Http\Fixture\ResponseBuilderInterface;

class Handler implements \Countable
{
    protected ResponseBuilderInterface $responseBuilder;

    protected MockHandler $mockHandler;

    public function __construct(
        ResponseBuilderInterface $responseBuilder,
        ?array $queue = null,
        ?callable $onFulfilled = null,
        ?callable $onRejected = null,
    ) {
        $this->responseBuilder = $responseBuilder;
        $this->mockHandler = new MockHandler($queue, $onFulfilled, $onRejected);
    }

    /**
     * @throws \RuntimeException
     */
    public function __invoke(RequestInterface $request, array $options): PromiseInterface
    {
        $this->mockHandler->append($this->responseBuilder->build($request));

        return ($this->mockHandler)($request, $options);
    }

    /**
     * Adds one or more variadic requests, exceptions, callables, or promises to the queue.
     *
     * @param mixed ...$values
     */
    public function append(...$values): void
    {
        $this->mockHandler->append(...$values);
    }

    /**
     * Get the last received request.
     */
    public function getLastRequest(): ?RequestInterface
    {
        return $this->mockHandler->getLastRequest();
    }

    /**
     * Get the last received request options.
     */
    public function getLastOptions(): array
    {
        return $this->mockHandler->getLastOptions();
    }

    /**
     * Returns the number of remaining items in the queue.
     */
    public function count(): int
    {
        return $this->mockHandler->count();
    }

    /**
     * Clears the queue.
     */
    public function reset(): void
    {
        $this->mockHandler->reset();
    }
}
