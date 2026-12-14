<?php

/**
 * PHP version 7.3
 *
 * @category ErrorTest
 * @package  RetailCrm\Tests\ResourceGroup
 */

namespace RetailCrm\Tests\ResourceGroup;

use League\Event\EventDispatcher;
use RetailCrm\Api\Enum\RequestMethod;
use RetailCrm\Api\Event\FailureRequestEvent;
use RetailCrm\Api\Exception\Api\AccountDoesNotExistException;
use RetailCrm\Api\Exception\Api\ApiErrorException;
use RetailCrm\Api\Exception\Api\NotFoundException;
use RetailCrm\Api\Interfaces\RequestSenderInterface;
use RetailCrm\Api\Model\Request\Costs\CostsCreateRequest;
use RetailCrm\TestUtils\Factory\TestClientFactory;
use RetailCrm\TestUtils\TestCase\AbstractApiResourceGroupTestCase;

/**
 * Class ErrorTest. Doesn't test any section; it's sole purpose is to check how error handling works for
 * responses with errors from API.
 *
 * @category ErrorTest
 * @package  RetailCrm\Tests\ResourceGroup
 */
class ErrorTest extends AbstractApiResourceGroupTestCase
{
    public function testErrorResponseHandling(): void
    {
        $json = <<<'EOF'
{
    "success": false,
    "errorMsg": "Method Not Allowed"
}
EOF;
        $this->expectException(ApiErrorException::class);
        $this->expectExceptionCode(405);
        $this->expectExceptionMessage('Method Not Allowed');

        $mock = static::createUnversionedApiMockBuilder('api-versions');
        $mock->matchMethod(RequestMethod::GET)
            ->reply(405)
            ->withBody($json);

        $client = TestClientFactory::createClient($mock->getClient());
        $client->api->apiVersions();
    }

    public function testPostErrorResponseHandling(): void
    {
        $json = <<<'EOF'
{
    "success": false,
    "errorMsg": "Invalid data"
}
EOF;
        $this->expectException(ApiErrorException::class);
        $this->expectExceptionCode(405);
        $this->expectExceptionMessage('Invalid data');

        $mock = static::createApiMockBuilder('costs/create');
        $mock->matchMethod(RequestMethod::POST)
            ->reply(405)
            ->withBody($json);

        $client = TestClientFactory::createClient($mock->getClient());
        $client->costs->create(new CostsCreateRequest());
    }

    /**
     * @dataProvider errorResponses
     */
    public function testAccountDetection(
        string $method,
        int $status,
        string $contentType,
        string $body,
        string $exception,
        string $message
    ): void {
        $this->expectException($exception);
        $this->expectExceptionCode($status);
        $this->expectExceptionMessage($message);

        $mock = RequestMethod::GET === $method
            ? static::createUnversionedApiMockBuilder('credentials')
            : static::createApiMockBuilder('costs/create');
        $mock->matchMethod($method)
            ->reply($status)
            ->withHeader('Content-Type', $contentType)
            ->withBody($body);

        $client = TestClientFactory::createClient($mock->getClient());
        if (RequestMethod::GET === $method) {
            $client->api->credentials();
        } else {
            $client->costs->create(new CostsCreateRequest());
        }
    }

    public function errorResponses(): iterable
    {
        foreach ([RequestMethod::GET, RequestMethod::POST] as $method) {
            yield $method . ' missing account' => [
                $method, 404, 'application/json', '{"errorMsg":"Account does not exist.","success":false}',
                AccountDoesNotExistException::class, 'Account does not exist.',
            ];
            yield $method . ' HTML method error' => [
                $method, 405, 'text/html; charset=utf-8', '<html><h1>405 Not Allowed</h1><hr>nginx</html>',
                ApiErrorException::class, 'Method Not Allowed',
            ];
        }

        yield 'missing resource' => [
            RequestMethod::GET, 404, 'application/json', '{"errorMsg":"Not found","success":false}',
            NotFoundException::class, 'Not found',
        ];
    }

    /**
     * @dataProvider suppressedRequests
     */
    public function testSuppressedHtmlMethodError(bool $custom): void
    {
        $dispatcher = new EventDispatcher();
        $events = [];
        $dispatcher->subscribeTo(FailureRequestEvent::class, static function (FailureRequestEvent $event) use (&$events) {
            $events[] = $event;
            $event->suppressThrow();
        });

        $mock = static::createUnversionedApiMockBuilder('credentials');
        $mock->matchMethod(RequestMethod::GET)
            ->reply(405)
            ->withHeader('Content-Type', 'text/html')
            ->withBody('<html>405 Not Allowed</html>');

        $client = TestClientFactory::createClient($mock->getClient(), null, $dispatcher);
        if ($custom) {
            $client->customMethods->register('check', static function (RequestSenderInterface $sender) {
                return $sender->send(RequestMethod::GET, sprintf('https://%s/api/credentials', $sender->host()));
            });
            self::assertSame(
                ['success' => false, 'errorMsg' => 'Method Not Allowed'],
                $client->customMethods->call('check')
            );
        } else {
            self::assertFalse($client->api->credentials()->success);
        }

        self::assertCount(1, $events);
        self::assertInstanceOf(ApiErrorException::class, $events[0]->getException());
        self::assertSame(405, $events[0]->getException()->getCode());
    }

    public function suppressedRequests(): iterable
    {
        yield 'typed' => [false];
        yield 'custom' => [true];
    }
}
