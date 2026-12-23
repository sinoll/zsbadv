<?php declare(strict_types = 1);

// osfsl-D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2/base/DynamicContentAwareInterface.php-PHPStan\BetterReflection\Reflection\ReflectionClass-yii\base\DynamicContentAwareInterface
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-bc12ec58cd40e43eebe51df97aa49c6a1a5e32e984a2459e839fd062c071cfbb-8.3.29-6.70.0.0',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'yii\\base\\DynamicContentAwareInterface',
        'filename' => 'D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2/base/DynamicContentAwareInterface.php',
      ),
    ),
    'namespace' => 'yii\\base',
    'name' => 'yii\\base\\DynamicContentAwareInterface',
    'shortName' => 'DynamicContentAwareInterface',
    'isInterface' => true,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => '/**
 * DynamicContentAwareInterface is the interface that should be implemented by classes
 * which support a [[View]] dynamic content feature.
 *
 * @author Sergey Makinen <sergey@makinen.ru>
 * @since 2.0.14
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 17,
    'endLine' => 40,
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
      'getDynamicPlaceholders' => 
      array (
        'name' => 'getDynamicPlaceholders',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns a list of placeholders for dynamic content. This method
 * is used internally to implement the content caching feature.
 * @return array a list of placeholders.
 */',
        'startLine' => 24,
        'endLine' => 24,
        'startColumn' => 5,
        'endColumn' => 45,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\DynamicContentAwareInterface',
        'implementingClassName' => 'yii\\base\\DynamicContentAwareInterface',
        'currentClassName' => 'yii\\base\\DynamicContentAwareInterface',
        'aliasName' => NULL,
      ),
      'setDynamicPlaceholders' => 
      array (
        'name' => 'setDynamicPlaceholders',
        'parameters' => 
        array (
          'placeholders' => 
          array (
            'name' => 'placeholders',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 31,
            'endLine' => 31,
            'startColumn' => 44,
            'endColumn' => 56,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Sets a list of placeholders for dynamic content. This method
 * is used internally to implement the content caching feature.
 * @param array $placeholders a list of placeholders.
 */',
        'startLine' => 31,
        'endLine' => 31,
        'startColumn' => 5,
        'endColumn' => 58,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\DynamicContentAwareInterface',
        'implementingClassName' => 'yii\\base\\DynamicContentAwareInterface',
        'currentClassName' => 'yii\\base\\DynamicContentAwareInterface',
        'aliasName' => NULL,
      ),
      'addDynamicPlaceholder' => 
      array (
        'name' => 'addDynamicPlaceholder',
        'parameters' => 
        array (
          'name' => 
          array (
            'name' => 'name',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 39,
            'endLine' => 39,
            'startColumn' => 43,
            'endColumn' => 47,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'statements' => 
          array (
            'name' => 'statements',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 39,
            'endLine' => 39,
            'startColumn' => 50,
            'endColumn' => 60,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Adds a placeholder for dynamic content.
 * This method is used internally to implement the content caching feature.
 * @param string $name the placeholder name.
 * @param string $statements the PHP statements for generating the dynamic content.
 */',
        'startLine' => 39,
        'endLine' => 39,
        'startColumn' => 5,
        'endColumn' => 62,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\DynamicContentAwareInterface',
        'implementingClassName' => 'yii\\base\\DynamicContentAwareInterface',
        'currentClassName' => 'yii\\base\\DynamicContentAwareInterface',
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