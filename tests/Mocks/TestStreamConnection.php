<?php

namespace VladimirYuldashev\LaravelQueueRabbitMQ\Tests\Mocks;

use PhpAmqpLib\Connection\AMQPConnectionConfig;
use PhpAmqpLib\Connection\AMQPStreamConnection;

class TestStreamConnection extends AMQPStreamConnection
{
    public function getConfig(): ?AMQPConnectionConfig
    {
        return $this->config;
    }
}
