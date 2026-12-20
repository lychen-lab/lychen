<?php

namespace App;

use Symfony\Bundle\FrameworkBundle\Kernel\MicroKernelTrait;
use Symfony\Component\DependencyInjection\ChildDefinition;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Kernel as BaseKernel;
use Symfony\Component\Routing\Loader\Configurator\RoutingConfigurator;
use Temporal\Activity\ActivityInterface;
use Temporal\Workflow\WorkflowInterface;

class Kernel extends BaseKernel
{
    use MicroKernelTrait;

    /** The workflows and activities that the Temporal worker runs (TemporalWorker). */
    public const string TEMPORAL_WORKFLOW_TAG = 'app.temporal.workflow';
    public const string TEMPORAL_ACTIVITY_TAG = 'app.temporal.activity';

    protected function build(ContainerBuilder $container): void
    {
        // A class that carries Temporal's attribute is one of them: no list to keep.
        $container->registerAttributeForAutoconfiguration(
            WorkflowInterface::class,
            static function (ChildDefinition $definition): void {
                $definition->addTag(self::TEMPORAL_WORKFLOW_TAG);
            },
        );
        $container->registerAttributeForAutoconfiguration(
            ActivityInterface::class,
            static function (ChildDefinition $definition): void {
                $definition->addTag(self::TEMPORAL_ACTIVITY_TAG);
            },
        );
    }

    protected function configureContainer(ContainerConfigurator $container): void
    {
        $container->import('../config/{packages}/*.php');
        $container->import('../config/{packages}/'.$this->environment.'/*.php');

        if (is_file(\dirname(__DIR__).'/config/services.php')) {
            $container->import('../config/services.php');
            $container->import('../config/{services}_'.$this->environment.'.php');
        } else {
            $container->import('../config/{services}.php');
        }
    }

    protected function configureRoutes(RoutingConfigurator $routes): void
    {
        $routes->import('../config/{routes}/'.$this->environment.'/*.php');
        $routes->import('../config/{routes}/*.php');

        if (is_file(\dirname(__DIR__).'/config/routes.php')) {
            $routes->import('../config/routes.php');
        } else {
            $routes->import('../config/{routes}.php');
        }
    }
}
