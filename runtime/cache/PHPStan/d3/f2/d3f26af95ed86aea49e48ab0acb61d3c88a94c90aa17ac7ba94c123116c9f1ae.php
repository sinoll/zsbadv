<?php declare(strict_types = 1);

// osfsl-D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2/base/StaticInstanceInterface.php-PHPStan\BetterReflection\Reflection\ReflectionClass-yii\base\StaticInstanceInterface
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-35d8b2b7e37ed1598f6d2d426e7c802f170752b84db209e3a2a1df8f67467cee-8.3.29-6.70.0.0',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'yii\\base\\StaticInstanceInterface',
        'filename' => 'D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2/base/StaticInstanceInterface.php',
      ),
    ),
    'namespace' => 'yii\\base',
    'name' => 'yii\\base\\StaticInstanceInterface',
    'shortName' => 'StaticInstanceInterface',
    'isInterface' => true,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => '/**
 * StaticInstanceInterface is the interface for providing static instances to classes,
 * which can be used to obtain class meta information that can not be expressed in static methods.
 * For example: adjustments made by DI or behaviors reveal only at object level, but might be needed
 * at class (static) level as well.
 *
 * To implement the [[instance()]] method you may use [[StaticInstanceTrait]].
 *
 * @author Paul Klimov <klimov.paul@gmail.com>
 * @since 2.0.13
 * @see StaticInstanceTrait
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 22,
    'endLine' => 30,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => NULL,
    'implementsClassNames' => 
    array (
    ),
    'traitClassNames' => 
    array (
    ),
    'immediateConstants' => 
    array (
    ),
    'immediateProperties' => 
    array (
    ),
    'immediateMethods' => 
    array (
      'instance' => 
      array (
        'name' => 'instance',
        'parameters' => 
        array (
          'refresh' => 
          array (
            'name' => 'refresh',
            'default' => 
            array (
              'code' => 'false',
              'attributes' => 
              array (
                'startLine' => 29,
                'endLine' => 29,
                'startTokenPos' => 30,
                'startFilePos' => 1028,
                'endTokenPos' => 30,
                'endFilePos' => 1032,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 29,
            'endLine' => 29,
            'startColumn' => 37,
            'endColumn' => 52,
            'parameterIndex' => 0,
            'isOptional' => true,
          ),
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns static class instance, which can be used to obtain meta information.
 * @param bool $refresh whether to re-create static instance even, if it is already cached.
 * @return static class instance.
 */',
        'startLine' => 29,
        'endLine' => 29,
        'startColumn' => 5,
        'endColumn' => 54,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\StaticInstanceInterface',
        'implementingClassName' => 'yii\\base\\StaticInstanceInterface',
        'currentClassName' => 'yii\\base\\StaticInstanceInterface',
        'aliasName' => NULL,
      ),
    ),
    'traitsData' => 
    array (
      'aliases' => 
      array (
      ),
      'modifiers' => 
      array (
      ),
      'precedences' => 
      array (
      ),
      'hashes' => 
      array (
      ),
    ),
  ),
));