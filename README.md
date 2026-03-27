# GollumSFSerializerDescribeAttributeBundle
[![Build Status](https://github.com/GollumSF/serializer-describe-attribute-bundle/actions/workflows/symfony_6.4.yml/badge.svg?branch=master)](https://github.com/GollumSF/serializer-describe-attribute-bundle/actions)
[![Build Status](https://github.com/GollumSF/serializer-describe-attribute-bundle/actions/workflows/symfony_7.4.yml/badge.svg?branch=master)](https://github.com/GollumSF/serializer-describe-attribute-bundle/actions)
[![Build Status](https://github.com/GollumSF/serializer-describe-attribute-bundle/actions/workflows/symfony_8.0.yml/badge.svg?branch=master)](https://github.com/GollumSF/serializer-describe-attribute-bundle/actions)

[![Coverage](https://coveralls.io/repos/github/GollumSF/serializer-describe-attribute-bundle/badge.svg?branch=master)](https://coveralls.io/github/GollumSF/serializer-describe-attribute-bundle)
[![License](https://poser.pugx.org/gollumsf/serializer-describe-attribute-bundle/license?)](https://packagist.org/packages/gollumsf/serializer-describe-attribute-bundle)
[![Latest Stable Version](https://poser.pugx.org/gollumsf/serializer-describe-attribute-bundle/v/stable?)](https://packagist.org/packages/gollumsf/serializer-describe-attribute-bundle)
[![Latest Unstable Version](https://poser.pugx.org/gollumsf/serializer-describe-attribute-bundle/v/unstable?)](https://packagist.org/packages/gollumsf/serializer-describe-attribute-bundle)
[![Discord](https://img.shields.io/discord/671741944149573687?color=purple&label=discord)](https://discord.gg/xMBc5SQ)

Add class attribute for describe serializer property

## Requirements:

- PHP >= 8.2
- Symfony 6.4, 7.x or 8.0

## Installation:

```shell
composer require gollumsf/serializer-describe-attribute-bundle
```

### config/bundles.php
```php
return [
    // [ ... ]
    GollumSF\SerializerDescribeAttributeBundle\GollumSFSerializerDescribeAttributeBundle::class => ['all' => true],
];
```

## Usage:

```php
use GollumSF\SerializerDescribeAttributeBundle\Attribute\SerializerDescribe;

class EntityParent {
    private $propertyA;
}

#[SerializerDescribe([
    'propertyA' => [
        'groups' => [
            'group_1', 'group_2'
        ]
    ],
    'propertyB' => [
        'serializedName' => 'new_name',
        'maxDepth' => 2
    ]
])]
class EntityChild extends EntityParent {
    private $propertyB;
}
```
