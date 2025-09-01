<?php

declare(strict_types=1);

namespace App\Listener;

use App\Event\DiagnosingHealth;
use Hyperf\DbConnection\Db;
use Hyperf\Event\Annotation\Listener;
use Hyperf\Event\Contract\ListenerInterface;
use Psr\Container\ContainerInterface;

#[Listener]
class HealthDiagnosticListener implements ListenerInterface
{
    private ContainerInterface $container;

    public function __construct(ContainerInterface $container)
    {
        $this->container = $container;
    }

    public function listen(): array
    {
        return [
            DiagnosingHealth::class,
        ];
    }

    /**
     * @param DiagnosingHealth $event
     */
    public function process(object $event): void
    {
        // Add all your health checks here.
        // If any check fails, it should throw an exception.

        // Example: Check default database connection
        $this->checkDatabase();

        // Example: Check another service (e.g., Redis)
        // $this->checkRedis();
    }

    /**
     * Pings the database to ensure connectivity.
     * Throws an exception if the connection fails.
     */
    private function checkDatabase(): void
    {
        // Using Db::connection()->ping() is an efficient way to check
        // if the database server is alive and reachable.
        Db::connection()->select('SELECT 1');
    }
}
