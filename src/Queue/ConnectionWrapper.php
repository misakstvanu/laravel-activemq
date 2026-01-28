<?php

namespace Elielelie\ActiveMQ\Queue;

use Stomp\Exception\ConnectionException;
use Stomp\Network\Connection;

class ConnectionWrapper
{
    public Connection $connection;

    /**
     * @throws ConnectionException
     */
    public function __construct()
    {
        $protocol         = Config::get('protocol');
        $host             = Config::get('host');
        $port             = Config::get('port');
        $context          = Config::get('stomp_context');

        $this->connection = new Connection("$protocol://$host:$port", context: $context);

        $this->connection->setReadTimeout(0, 250000);
    }
}
