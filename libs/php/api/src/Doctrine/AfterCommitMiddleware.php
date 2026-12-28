<?php

namespace Lychen\Api\Doctrine;

use Doctrine\DBAL\Driver;
use Doctrine\DBAL\Driver\Connection;
use Doctrine\DBAL\Driver\Middleware;
use Doctrine\DBAL\Driver\Middleware\AbstractConnectionMiddleware;
use Doctrine\DBAL\Driver\Middleware\AbstractDriverMiddleware;

/**
 * Tells AfterCommit how each transaction ends. DBAL only calls the driver's commit() and
 * rollBack() for the outermost one: those nested in it are savepoints.
 */
final readonly class AfterCommitMiddleware implements Middleware
{
    public function __construct(private AfterCommit $afterCommit)
    {
    }

    public function wrap(Driver $driver): Driver
    {
        return new class($driver, $this->afterCommit) extends AbstractDriverMiddleware {
            public function __construct(Driver $driver, private readonly AfterCommit $afterCommit)
            {
                parent::__construct($driver);
            }

            public function connect(#[\SensitiveParameter] array $params): Connection
            {
                return new class(parent::connect($params), $this->afterCommit) extends AbstractConnectionMiddleware {
                    public function __construct(Connection $connection, private readonly AfterCommit $afterCommit)
                    {
                        parent::__construct($connection);
                    }

                    public function commit(): void
                    {
                        try {
                            parent::commit();
                        } catch (\Throwable $exception) {
                            $this->afterCommit->reset();

                            throw $exception;
                        }
                        $this->afterCommit->committed();
                    }

                    public function rollBack(): void
                    {
                        $this->afterCommit->reset();
                        parent::rollBack();
                    }
                };
            }
        };
    }
}
