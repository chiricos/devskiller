<?php

namespace App\Compiler;

use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use App\Service\ArchiverService;
use Symfony\Component\DependencyInjection\Reference;

class ArchiverCompilerPass implements CompilerPassInterface
{
    /**
     * @param ContainerBuilder $containerBuilder
     */
    public function process(ContainerBuilder $containerBuilder): void
    {
        if (!$containerBuilder->hasDefinition(ArchiverService::class)) {
            return;
        }

        $definition = $containerBuilder->getDefinition(ArchiverService::class);

        $taggedServices = $containerBuilder->findTaggedServiceIds('app.archiver');

        foreach ($taggedServices as $id => $tags) {
            $definition->addMethodCall('addArchiver', [new Reference($id)]);
        }
    }
}