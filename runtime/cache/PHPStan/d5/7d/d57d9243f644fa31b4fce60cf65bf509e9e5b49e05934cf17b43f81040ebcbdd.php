<?php declare(strict_types = 1);

// osfsl-D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2/test/BaseActiveFixture.php-PHPStan\BetterReflection\Reflection\ReflectionClass-yii\test\BaseActiveFixture
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-5cd4c85ee2557e43c8b341716f4d5967e394a1bf4e5a992776c2b9b8883f21ea-8.3.29-6.70.0.0',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'yii\\test\\BaseActiveFixture',
        'filename' => 'D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2/test/BaseActiveFixture.php',
      ),
    ),
    'namespace' => 'yii\\test',
    'name' => 'yii\\test\\BaseActiveFixture',
    'shortName' => 'BaseActiveFixture',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 64,
    'docComment' => '/**
 * BaseActiveFixture is the base class for fixture classes that support accessing fixture data as ActiveRecord objects.
 *
 * For more details and usage information on BaseActiveFixture, see the [guide article on fixtures](guide:test-fixtures).
 *
 * @author Qiang Xue <qiang.xue@gmail.com>
 * @since 2.0
 *
 * @implements \\IteratorAggregate<string, array<string, mixed>>
 * @implements \\ArrayAccess<string, array<string, mixed>|null>
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 24,
    'endLine' => 106,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => 'yii\\test\\DbFixture',
    'implementsClassNames' => 
    array (
      0 => 'IteratorAggregate',
      1 => 'ArrayAccess',
      2 => 'Countable',
    ),
    'traitClassNames' => 
    array (
      0 => 'yii\\base\\ArrayAccessTrait',
      1 => 'yii\\test\\FileFixtureTrait',
    ),
    'immediateConstants' => 
    array (
    ),
    'immediateProperties' => 
    array (
      'modelClass' => 
      array (
        'declaringClassName' => 'yii\\test\\BaseActiveFixture',
        'implementingClassName' => 'yii\\test\\BaseActiveFixture',
        'name' => 'modelClass',
        'modifiers' => 1,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var string the AR model class associated with this fixture.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 32,
        'endLine' => 32,
        'startColumn' => 5,
        'endColumn' => 23,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'data' => 
      array (
        'declaringClassName' => 'yii\\test\\BaseActiveFixture',
        'implementingClassName' => 'yii\\test\\BaseActiveFixture',
        'name' => 'data',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[]',
          'attributes' => 
          array (
            'startLine' => 36,
            'endLine' => 36,
            'startTokenPos' => 67,
            'startFilePos' => 1167,
            'endTokenPos' => 68,
            'endFilePos' => 1168,
          ),
        ),
        'docComment' => '/**
 * @var array<string, array<string, mixed>> the data rows. Each array element represents one row of data (column name => column value).
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 36,
        'endLine' => 36,
        'startColumn' => 5,
        'endColumn' => 22,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      '_models' => 
      array (
        'declaringClassName' => 'yii\\test\\BaseActiveFixture',
        'implementingClassName' => 'yii\\test\\BaseActiveFixture',
        'name' => '_models',
        'modifiers' => 4,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[]',
          'attributes' => 
          array (
            'startLine' => 41,
            'endLine' => 41,
            'startTokenPos' => 79,
            'startFilePos' => 1272,
            'endTokenPos' => 80,
            'endFilePos' => 1273,
          ),
        ),
        'docComment' => '/**
 * @var \\yii\\db\\ActiveRecord[] the loaded AR models
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 41,
        'endLine' => 41,
        'startColumn' => 5,
        'endColumn' => 26,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
    ),
    'immediateMethods' => 
    array (
      'getModel' => 
      array (
        'name' => 'getModel',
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
            'startLine' => 51,
            'endLine' => 51,
            'startColumn' => 30,
            'endColumn' => 34,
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
 * Returns the AR model by the specified model name.
 * A model name is the key of the corresponding data row in [[data]].
 * @param string $name the model name.
 * @return \\yii\\db\\ActiveRecord|null the AR model, or null if the model cannot be found in the database
 * @throws \\yii\\base\\InvalidConfigException if [[modelClass]] is not set.
 */',
        'startLine' => 51,
        'endLine' => 72,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\test',
        'declaringClassName' => 'yii\\test\\BaseActiveFixture',
        'implementingClassName' => 'yii\\test\\BaseActiveFixture',
        'currentClassName' => 'yii\\test\\BaseActiveFixture',
        'aliasName' => NULL,
      ),
      'load' => 
      array (
        'name' => 'load',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Loads the fixture.
 *
 * The default implementation simply stores the data returned by [[getData()]] in [[data]].
 * You should usually override this method by putting the data into the underlying database.
 */',
        'startLine' => 80,
        'endLine' => 83,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\test',
        'declaringClassName' => 'yii\\test\\BaseActiveFixture',
        'implementingClassName' => 'yii\\test\\BaseActiveFixture',
        'currentClassName' => 'yii\\test\\BaseActiveFixture',
        'aliasName' => NULL,
      ),
      'getData' => 
      array (
        'name' => 'getData',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the fixture data.
 *
 * @return array<string, array<string, mixed>> the data to be put into the database
 * @throws InvalidConfigException if the specified data file does not exist.
 * @see loadData()
 */',
        'startLine' => 92,
        'endLine' => 95,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'yii\\test',
        'declaringClassName' => 'yii\\test\\BaseActiveFixture',
        'implementingClassName' => 'yii\\test\\BaseActiveFixture',
        'currentClassName' => 'yii\\test\\BaseActiveFixture',
        'aliasName' => NULL,
      ),
      'unload' => 
      array (
        'name' => 'unload',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * {@inheritdoc}
 */',
        'startLine' => 100,
        'endLine' => 105,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\test',
        'declaringClassName' => 'yii\\test\\BaseActiveFixture',
        'implementingClassName' => 'yii\\test\\BaseActiveFixture',
        'currentClassName' => 'yii\\test\\BaseActiveFixture',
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