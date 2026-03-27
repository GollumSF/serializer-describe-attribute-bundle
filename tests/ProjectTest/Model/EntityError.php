<?php

namespace Test\GollumSF\SerializerDescribeAttributeBundle\ProjectTest\Model;

use GollumSF\SerializerDescribeAttributeBundle\Attribute\SerializerDescribe;

#[SerializerDescribe([
 	'errorProps' => [
		'groups' => [
 			'group_1'
		]
	]
 ])]
class EntityError extends EntityParent {
}
