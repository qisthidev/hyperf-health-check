<?php

declare(strict_types=1);

namespace App\Controller;

use App\Event\DiagnosingHealth;
use Hyperf\Di\Annotation\Inject;
use Hyperf\View\RenderInterface;
use Psr\EventDispatcher\EventDispatcherInterface;
use Psr\Http\Message\ResponseInterface as Psr7ResponseInterface;
use Psr\Log\LoggerInterface;
use Throwable;

class HealthController
{
    #[Inject]
    private EventDispatcherInterface $eventDispatcher;

    #[Inject]
    private LoggerInterface $logger;

    #[Inject]
    private RenderInterface $render;

    public function show(): Psr7ResponseInterface
    {
        $exceptionMessage = null;
        $startTime = microtime(true);

        try {
            // Dispatch the event to run all health checks
            $this->eventDispatcher->dispatch(new DiagnosingHealth());
        } catch (Throwable $e) {
            // Log the exception for debugging
            $this->logger->error($e->getMessage(), ['exception' => $e]);
            $exceptionMessage = $e->getMessage();
        }

        $responseTime = round((microtime(true) - $startTime) * 1000);

        // The render method returns a complete PSR-7 response object.
        $response = $this->render->render('health-up', [
            'exception' => $exceptionMessage,
            'responseTime' => $responseTime,
        ]);

        // We only need to adjust the status code on the response returned by the view engine.
        return $response->withStatus($exceptionMessage ? 500 : 200);
    }
}
