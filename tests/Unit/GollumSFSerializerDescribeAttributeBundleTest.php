<?php

namespace Test\GollumSF\SerializerDescribeAttributeBundle\Unit;

use GollumSF\SerializerDescribeAttributeBundle\GollumSFSerializerDescribeAttributeBundle;
use GollumSF\SerializerDescribeAttributeBundle\Mapping\Loader\AttributeClassLoader;
use Nyholm\BundleTest\TestKernel;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\HttpKernel\KernelInterface;
use Symfony\Component\Serializer\Mapping\Loader\LoaderChain;

class GollumSFSerializerDescribeAttributeBundleTest extends KernelTestCase {

	protected function tearDown(): void {
		parent::tearDown();
		restore_exception_handler();
	}

	protected static function getKernelClass(): string {
		return TestKernel::class;
	}

	protected static function createKernel(array $options = []): KernelInterface {
		/** @var TestKernel $kernel */
		$kernel = parent::createKernel($options);
		$kernel->addTestBundle(GollumSFSerializerDescribeAttributeBundle::class);
		$kernel->addTestConfig(__DIR__.'/Resources/config.yaml');
		$kernel->addTestCompilerPass(new class implements CompilerPassInterface {
			public function process(ContainerBuilder $container): void {
				foreach ($container->getDefinitions() as $id => $definition) {
					if (str_starts_with($id, 'GollumSF')) {
						$definition->setPublic(true);
					}
				}
				if ($container->hasDefinition('serializer.mapping.chain_loader')) {
					$container->getDefinition('serializer.mapping.chain_loader')->setPublic(true);
				}
			}
		});
		$kernel->handleOptions($options);
		return $kernel;
	}

	public function testInitBundle(): void
	{
		$kernel = self::bootKernel();
		$container = $kernel->getContainer();

		/** @var LoaderChain $loaderChain */
		$loaderChain = $container->get('serializer.mapping.chain_loader');
		$loaders = $loaderChain->getLoaders();

		$this->assertInstanceOf(AttributeClassLoader::class, $container->get(AttributeClassLoader::class));
		$this->assertContainsEquals($container->get(AttributeClassLoader::class), $loaders);
	}
}
