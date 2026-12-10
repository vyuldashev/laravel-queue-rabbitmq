<?php

namespace VladimirYuldashev\LaravelQueueRabbitMQ\Tests\Feature;

use VladimirYuldashev\LaravelQueueRabbitMQ\Queue\Connection\ConfigFactory;
use VladimirYuldashev\LaravelQueueRabbitMQ\Tests\TestCase;

class ConfigFactoryTest extends TestCase
{
    public static function buildConnectionName(array $config): string
    {
        return 'worker:'.$config['queue'];
    }

    public function testConnectionNameDefaultsToEmptyString(): void
    {
        $this->assertSame('', ConfigFactory::make()->getConnectionName());
    }

    public function testConnectionNameFromString(): void
    {
        $config = ConfigFactory::make(['connection_name' => 'orders-worker']);

        $this->assertSame('orders-worker', $config->getConnectionName());
    }

    public function testConnectionNameFromClosure(): void
    {
        $config = ConfigFactory::make([
            'queue' => 'orders',
            'connection_name' => fn (array $config): string => 'worker:'.$config['queue'],
        ]);

        $this->assertSame('worker:orders', $config->getConnectionName());
    }

    /**
     * An array callable survives `config:cache`, unlike a closure.
     */
    public function testConnectionNameFromArrayCallable(): void
    {
        $config = ConfigFactory::make([
            'queue' => 'orders',
            'connection_name' => [self::class, 'buildConnectionName'],
        ]);

        $this->assertSame('worker:orders', $config->getConnectionName());
    }

    public function testConnectionNameFallsBackToEmptyStringWhenCallableReturnsNull(): void
    {
        $config = ConfigFactory::make(['connection_name' => fn () => null]);

        $this->assertSame('', $config->getConnectionName());
    }
}
