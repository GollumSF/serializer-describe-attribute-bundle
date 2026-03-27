<?php

namespace Test\GollumSF\SerializerDescribeAttributeBundle\ProjectTest\Model;

class EntityParent {
    public $propertyParentA = 'propertyParentA';
    public $propertyParentB = 'propertyParentB';

    public function getPropertyParentA() {
        return $this->propertyParentA;
    }

    public function getPropertyParentB() {
        return $this->propertyParentB;
    }
}
