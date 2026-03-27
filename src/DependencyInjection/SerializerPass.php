<?php

namespace GollumSF\SerializerDescribeAttributeBundle\DependencyInjection;

use GollumSF\SerializerDescribeAttributeBundle\Mapping\Loader\AttributeClassLoader;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Definition;

class SerializerPass implements CompilerPassInterface {

	public function process(ContainerBuilder $container): void {

		$container->setDefinition(
			AttributeClassLoader::class,
			new Definition(AttributeClassLoader::class, [])
		);

		$chainLoader = $container->getDefinition('serializer.mapping.chain_loader');
		/** @var array $loaders */
		$loaders = $chainLoader->getArgument(0);
		$loaders[] = $container->getDefinition(AttributeClassLoader::class);

		$chainLoader->setArgument(0, $loaders);
	}
}
