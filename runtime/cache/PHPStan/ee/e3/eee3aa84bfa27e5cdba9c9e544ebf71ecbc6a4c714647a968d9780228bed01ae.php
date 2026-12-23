<?php declare(strict_types = 1);

// osfsl-D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2/test/Fixture.php-PHPStan\BetterReflection\Reflection\ReflectionClass-yii\test\Fixture
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-b59c6d659b68c8c65c7df43de061820ddad10c7cc931e570fb2cd092781e3f67-8.3.29-6.70.0.0',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'yii\\test\\Fixture',
        'filename' => 'D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2/test/Fixture.php',
      ),
    ),
    'namespace' => 'yii\\test',
    'name' => 'yii\\test\\Fixture',
    'shortName' => 'Fixture',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => '/**
 * Fixture represents a fixed state of a test environment.
 *
 * Each fixture instance represents a particular aspect of a test environment. For example,
 * you may use `UserFixture` to initialize the user database table with a set of known data. You may
 * load the fixture when running every test method so that the user table always contains the fixed data
 * and thus allows your test predictable and repeatable.
 *
 * A fixture may depend on other fixtures, specified via the [[depends]] property. When a fixture is being loaded,
 * its dependent fixtures will be automatically loaded BEFORE the fixture; and when the fixture is being unloaded,
 * its dependent fixtures will be unloaded AFTER the fixture.
 *
 * You should normally override [[load()]] to specify how to set up a fixture; and override [[unload()]]
 * for clearing up a fixture.
 *
 * For more details and usage information on Fixture, see the [guide article on fixtures](guide:test-fixtures).
 *
 * @author Qiang Xue <qiang.xue@gmail.com>
 * @since 2.0
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 32,
    'endLine' => 86,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => 'yii\\base\\Component',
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
      'depends' => 
      array (
        'declaringClassName' => 'yii\\test\\Fixture',
        'implementingClassName' => 'yii\\test\\Fixture',
        'name' => 'depends',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[]',
          'attributes' => 
          array (
            'startLine' => 38,
            'endLine' => 38,
            'startTokenPos' => 33,
            'startFilePos' => 1468,
            'endTokenPos' => 34,
            'endFilePos' => 1469,
          ),
        ),
        'docComment' => '/**
 * @var array the fixtures that this fixture depends on. This must be a list of the dependent
 * fixture class names.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 38,
        'endLine' => 38,
        'startColumn' => 5,
        'endColumn' => 25,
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
 * This method is called before performing every test method.
 * You should override this method with concrete implementation about how to set up the fixture.
 */',
        'startLine' => 46,
        'endLine' => 48,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\test',
        'declaringClassName' => 'yii\\test\\Fixture',
        'implementingClassName' => 'yii\\test\\Fixture',
        'currentClassName' => 'yii\\test\\Fixture',
        'aliasName' => NULL,
      ),
      'beforeLoad' => 
      array (
        'name' => 'beforeLoad',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * This method is called BEFORE any fixture data is loaded for the current test.
 */',
        'startLine' => 53,
        'endLine' => 55,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\test',
        'declaringClassName' => 'yii\\test\\Fixture',
        'implementingClassName' => 'yii\\test\\Fixture',
        'currentClassName' => 'yii\\test\\Fixture',
        'aliasName' => NULL,
      ),
      'afterLoad' => 
      array (
        'name' => 'afterLoad',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * This method is called AFTER all fixture data have been loaded for the current test.
 */',
        'startLine' => 60,
        'endLine' => 62,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\test',
        'declaringClassName' => 'yii\\test\\Fixture',
        'implementingClassName' => 'yii\\test\\Fixture',
        'currentClassName' => 'yii\\test\\Fixture',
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
 * Unloads the fixture.
 * This method is called after every test method finishes.
 * You may override this method to perform necessary cleanup work for the fixture.
 */',
        'startLine' => 69,
        'endLine' => 71,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\test',
        'declaringClassName' => 'yii\\test\\Fixture',
        'implementingClassName' => 'yii\\test\\Fixture',
        'currentClassName' => 'yii\\test\\Fixture',
        'aliasName' => NULL,
      ),
      'beforeUnload' => 
      array (
        'name' => 'beforeUnload',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * This method is called BEFORE any fixture data is unloaded for the current test.
 */',
        'startLine' => 76,
        'endLine' => 78,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\test',
        'declaringClassName' => 'yii\\test\\Fixture',
        'implementingClassName' => 'yii\\test\\Fixture',
        'currentClassName' => 'yii\\test\\Fixture',
        'aliasName' => NULL,
      ),
      'afterUnload' => 
      array (
        'name' => 'afterUnload',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * This method is called AFTER all fixture data have been unloaded for the current test.
 */',
        'startLine' => 83,
        'endLine' => 85,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\test',
        'declaringClassName' => 'yii\\test\\Fixture',
        'implementingClassName' => 'yii\\test\\Fixture',
        'currentClassName' => 'yii\\test\\Fixture',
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