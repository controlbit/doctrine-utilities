<?php
declare(strict_types=1);

namespace ControlBit\DoctrineUtils\DependencyInjection;

use ControlBit\DoctrineUtils\Types\CurrencyType;
use ControlBit\DoctrineUtils\Types\EntityType;
use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Definition;
use Symfony\Component\DependencyInjection\Extension\Extension as SymfonyExtension;
use Symfony\Component\DependencyInjection\Loader\YamlFileLoader;
use Symfony\Component\DependencyInjection\Reference;

/**
 * @psalm-type Config = array{
 *     enabled: bool,
 *     connections: string[],
 * }
 */
final class Extension extends SymfonyExtension
{
    /**
     * @var string[]
     */
    private const array TYPE_CLASSES = [
        EntityType::class,
        CurrencyType::class,
    ];

    public function getAlias(): string
    {
        return 'doctrine_utils';
    }

    public function load(array $configs, ContainerBuilder $container): void
    {
        $configuration = new Configuration();
        $config        = $this->processConfiguration($configuration, $configs);

        /** @var Config $config */
        if (false === $config['enabled']) {
            return;
        }

        $loader = new YamlFileLoader(
            $container,
            new FileLocator(__DIR__.'/../Resources/Config')
        );

        $loader->load('factory.yaml');
        $loader->load('event.yaml');
        $loader->load('generator.yaml');

        $this->registerTypes(
            $container,
            $config['connections'],
        );
    }

    /**
     * @param  ContainerBuilder  $container
     * @param  string[]          $connections
     *
     * @return void
     */
    private function registerTypes(ContainerBuilder $container, array $connections): void
    {
        foreach ($connections as $connection) {
            foreach (self::TYPE_CLASSES as $typeClass) {
                $definition = new Definition($typeClass)
                    ->setPublic(true)
                    ->setAutowired(true)
                    ->setAutoconfigured(true)
                    ->addTag(
                        'doctrine.dbal.type',
                        ['connection' => $connection, 'type_name' => $typeClass::NAME]
                    )
                ;

                if ($typeClass === EntityType::class) {
                    $definition->setArgument('$container', new Reference('service_container'));
                }

                $serviceId = 'controlbit.doctrine_utilities.type.'.$typeClass::NAME.'.'.$connection;
                $container->setDefinition($serviceId, $definition);
            }
        }
    }
}