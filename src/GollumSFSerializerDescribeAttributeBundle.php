<?php

namespace GollumSF\SerializerDescribeAttributeBundle;

use GollumSF\SerializerDescribeAttributeBundle\DependencyInjection\SerializerPass;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\HttpKernel\Bundle\Bundle;

/**
 * GollumSFSerializerDescribeAttributeBundle
 *
 * @author Damien Duboeuf <smeagolworms4@gmail.com>
 */
class GollumSFSerializerDescribeAttributeBundle extends Bundle {

	public function build(ContainerBuilder $container): void {
		$container->addCompilerPass(new SerializerPass());
	}
}
