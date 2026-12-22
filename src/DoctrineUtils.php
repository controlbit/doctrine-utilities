<?php

declare(strict_types=1);

namespace ControlBit\DoctrineUtils;

use ControlBit\DoctrineUtils\DependencyInjection\Extension;
use Doctrine\Bundle\DoctrineBundle\DoctrineBundle;
use Symfony\Component\Config\Definition\Configurator\DefinitionConfigurator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\ExtensionInterface;
use Symfony\Component\DependencyInjection\Extension\PrependExtensionInterface;
use Symfony\Component\DependencyInjection\Kernel\RequiredBundle;
use Symfony\Component\HttpKernel\Bundle\Bundle;

#[RequiredBundle(DoctrineBundle::class)]
class DoctrineUtils extends Bundle
{
    public function getNamespace(): string
    {
        return 'doctrine_utils';
    }

    public function getContainerExtension(): ?ExtensionInterface
    {
        return new Extension();
    }
}