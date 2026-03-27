<?php

namespace Test\GollumSF\SerializerDescribeAttributeBundle\Integration\Model;

use GollumSF\SerializerDescribeAttributeBundle\GollumSFSerializerDescribeAttributeBundle;
use Nyholm\BundleTest\TestKernel;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\HttpKernel\KernelInterface;
use Symfony\Component\Serializer\Exception\MappingException;
use Symfony\Component\Serializer\SerializerInterface;
use Test\GollumSF\SerializerDescribeAttributeBundle\ProjectTest\Model\EntityChild;
use Test\GollumSF\SerializerDescribeAttributeBundle\ProjectTest\Model\EntityError;

class SerializeTest extends KernelTestCase
{
	protected function tearDown(): void
	{
		parent::tearDown();
		restore_exception_handler();
	}

	protected static function getKernelClass(): string
	{
		return TestKernel::class;
	}

	protected static function createKernel(array $options = []): KernelInterface
	{
		/** @var TestKernel $kernel */
		$kernel = parent::createKernel($options);
		$kernel->addTestBundle(GollumSFSerializerDescribeAttributeBundle::class);
		$kernel->addTestConfig(__DIR__ . '/../../ProjectTest/Resources/config/config.yaml');
		$kernel->addTestCompilerPass(new class implements CompilerPassInterface {
			public function process(ContainerBuilder $container): void {
				foreach ($container->getDefinitions() as $id => $definition) {
					if (str_starts_with($id, 'GollumSF')) {
						$definition->setPublic(true);
					}
				}
				if ($container->hasDefinition('serializer')) {
					$container->getDefinition('serializer')->setPublic(true);
				}
				if ($container->hasAlias('serializer')) {
					$container->getAlias('serializer')->setPublic(true);
				}
			}
		});
		$kernel->handleOptions($options);
		return $kernel;
	}

	public static function provideSerialize(): array
	{
		return [
			[['group_1'], [
				'propertyChildAOverride' => 'propertyChildA',
				'propertyParentA' => 'propertyParentA',
				'propertyChildBB' => "propertyChildB",
			]],
			[['group_2'], [
				'propertyParentA' => 'propertyParentA',
			]],
			[['group_3'], [
				'propertyChildAOverride' => 'propertyChildA',
			]],
			[['group_4'], [
				'propertyChildBB' => "propertyChildB",
			]]
		];
	}

	#[DataProvider('provideSerialize')]
	public function testSerialize($groups, $result): void
	{
		$kernel = self::bootKernel();
		$obj = new EntityChild();

		/** @var SerializerInterface $serializer */
		$serializer = $kernel->getContainer()->get('serializer');

		$this->assertEquals($result, $serializer->normalize($obj, 'json', ['groups' => $groups]));
	}

	public function testSerializeDepth(): void
	{
		$kernel = self::bootKernel();

		$obj1 = new EntityChild();
		$obj2 = new EntityChild();
		$obj3 = new EntityChild();
		$obj4 = new EntityChild();
		$obj5 = new EntityChild();
		$obj6 = new EntityChild();
		$obj1->propertyChildA = $obj2;
		$obj2->propertyChildA = $obj3;
		$obj3->propertyChildA = $obj4;
		$obj4->propertyChildA = $obj5;
		$obj5->propertyChildA = $obj6;

		/** @var SerializerInterface $serializer */
		$serializer = $kernel->getContainer()->get('serializer');

		$this->assertEquals([
			"propertyChildAOverride" => [
				"propertyChildAOverride" => [
					"propertyChildAOverride" => []
				]
			]
		], $serializer->normalize($obj1, 'json', ['groups' => 'group_3', 'enable_max_depth' => true]));
	}

	public function testSerializeMappingError(): void
	{
		$kernel = self::bootKernel();
		$obj = new EntityError();

		/** @var SerializerInterface $serializer */
		$serializer = $kernel->getContainer()->get('serializer');

		$this->expectException(MappingException::class);

		$serializer->normalize($obj, 'json', ['groups' => 'group_1']);
	}
}
