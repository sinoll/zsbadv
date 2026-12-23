<?php declare(strict_types = 1);

// osfsl-D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2/di/ServiceLocator.php-PHPStan\BetterReflection\Reflection\ReflectionClass-yii\di\ServiceLocator
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-b6659126909f65f2157ecec4741791b83cd5325797ca1bd301ff3488ae93493f-8.3.29-6.70.0.0',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'yii\\di\\ServiceLocator',
        'filename' => 'D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2/di/ServiceLocator.php',
      ),
    ),
    'namespace' => 'yii\\di',
    'name' => 'yii\\di\\ServiceLocator',
    'shortName' => 'ServiceLocator',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => '/**
 * ServiceLocator implements a [service locator](https://en.wikipedia.org/wiki/Service_locator_pattern).
 *
 * To use ServiceLocator, you first need to register component IDs with the corresponding component
 * definitions with the locator by calling [[set()]] or [[setComponents()]].
 * You can then call [[get()]] to retrieve a component with the specified ID. The locator will automatically
 * instantiate and configure the component according to the definition.
 *
 * For example,
 *
 * ```
 * $locator = new \\yii\\di\\ServiceLocator;
 * $locator->setComponents([
 *     \'db\' => [
 *         \'class\' => \'yii\\db\\Connection\',
 *         \'dsn\' => \'sqlite:path/to/file.db\',
 *     ],
 *     \'cache\' => [
 *         \'class\' => \'yii\\caching\\DbCache\',
 *         \'db\' => \'db\',
 *     ],
 * ]);
 *
 * $db = $locator->get(\'db\');  // or $locator->db
 * $cache = $locator->get(\'cache\');  // or $locator->cache
 * ```
 *
 * Because [[\\yii\\base\\Module]] extends from ServiceLocator, modules and the application are all service locators.
 * Modules add [tree traversal](guide:concept-service-locator#tree-traversal) for service resolution.
 *
 * For more details and usage information on ServiceLocator, see the [guide article on service locators](guide:concept-service-locator).
 *
 * @property array $components The list of the component definitions or the loaded component instances (ID =>
 * definition or instance).
 *
 * @author Qiang Xue <qiang.xue@gmail.com>
 * @since 2.0
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 53,
    'endLine' => 268,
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
      '_components' => 
      array (
        'declaringClassName' => 'yii\\di\\ServiceLocator',
        'implementingClassName' => 'yii\\di\\ServiceLocator',
        'name' => '_components',
        'modifiers' => 4,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[]',
          'attributes' => 
          array (
            'startLine' => 58,
            'endLine' => 58,
            'startTokenPos' => 48,
            'startFilePos' => 1941,
            'endTokenPos' => 49,
            'endFilePos' => 1942,
          ),
        ),
        'docComment' => '/**
 * @var array shared component instances indexed by their IDs
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 58,
        'endLine' => 58,
        'startColumn' => 5,
        'endColumn' => 30,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      '_definitions' => 
      array (
        'declaringClassName' => 'yii\\di\\ServiceLocator',
        'implementingClassName' => 'yii\\di\\ServiceLocator',
        'name' => '_definitions',
        'modifiers' => 4,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[]',
          'attributes' => 
          array (
            'startLine' => 62,
            'endLine' => 62,
            'startTokenPos' => 60,
            'startFilePos' => 2054,
            'endTokenPos' => 61,
            'endFilePos' => 2055,
          ),
        ),
        'docComment' => '/**
 * @var array component definitions indexed by their IDs
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 62,
        'endLine' => 62,
        'startColumn' => 5,
        'endColumn' => 31,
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
      '__get' => 
      array (
        'name' => '__get',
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
            'startLine' => 71,
            'endLine' => 71,
            'startColumn' => 27,
            'endColumn' => 31,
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
 * Getter magic method.
 * This method is overridden to support accessing components like reading properties.
 * @param string $name component or property name
 * @return mixed the named property value
 */',
        'startLine' => 71,
        'endLine' => 78,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\di',
        'declaringClassName' => 'yii\\di\\ServiceLocator',
        'implementingClassName' => 'yii\\di\\ServiceLocator',
        'currentClassName' => 'yii\\di\\ServiceLocator',
        'aliasName' => NULL,
      ),
      '__isset' => 
      array (
        'name' => '__isset',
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
            'startLine' => 86,
            'endLine' => 86,
            'startColumn' => 29,
            'endColumn' => 33,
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
 * Checks if a property value is null.
 * This method overrides the parent implementation by checking if the named component is loaded.
 * @param string $name the property name or the event name
 * @return bool whether the property value is null
 */',
        'startLine' => 86,
        'endLine' => 93,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\di',
        'declaringClassName' => 'yii\\di\\ServiceLocator',
        'implementingClassName' => 'yii\\di\\ServiceLocator',
        'currentClassName' => 'yii\\di\\ServiceLocator',
        'aliasName' => NULL,
      ),
      'has' => 
      array (
        'name' => 'has',
        'parameters' => 
        array (
          'id' => 
          array (
            'name' => 'id',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 109,
            'endLine' => 109,
            'startColumn' => 25,
            'endColumn' => 27,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'checkInstance' => 
          array (
            'name' => 'checkInstance',
            'default' => 
            array (
              'code' => 'false',
              'attributes' => 
              array (
                'startLine' => 109,
                'endLine' => 109,
                'startTokenPos' => 174,
                'startFilePos' => 3841,
                'endTokenPos' => 174,
                'endFilePos' => 3845,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 109,
            'endLine' => 109,
            'startColumn' => 30,
            'endColumn' => 51,
            'parameterIndex' => 1,
            'isOptional' => true,
          ),
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns a value indicating whether the locator has the specified component definition or has instantiated the component.
 * This method may return different results depending on the value of `$checkInstance`.
 *
 * - If `$checkInstance` is false (default), the method will return a value indicating whether the locator has the specified
 *   component definition.
 * - If `$checkInstance` is true, the method will return a value indicating whether the locator has
 *   instantiated the specified component.
 *
 * @param string $id component ID (e.g. `db`).
 * @param bool $checkInstance whether the method should check if the component is shared and instantiated.
 * @return bool whether the locator has the specified component definition or has instantiated the component.
 * @see set()
 */',
        'startLine' => 109,
        'endLine' => 112,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\di',
        'declaringClassName' => 'yii\\di\\ServiceLocator',
        'implementingClassName' => 'yii\\di\\ServiceLocator',
        'currentClassName' => 'yii\\di\\ServiceLocator',
        'aliasName' => NULL,
      ),
      'get' => 
      array (
        'name' => 'get',
        'parameters' => 
        array (
          'id' => 
          array (
            'name' => 'id',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 125,
            'endLine' => 125,
            'startColumn' => 25,
            'endColumn' => 27,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'throwException' => 
          array (
            'name' => 'throwException',
            'default' => 
            array (
              'code' => 'true',
              'attributes' => 
              array (
                'startLine' => 125,
                'endLine' => 125,
                'startTokenPos' => 225,
                'startFilePos' => 4589,
                'endTokenPos' => 225,
                'endFilePos' => 4592,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 125,
            'endLine' => 125,
            'startColumn' => 30,
            'endColumn' => 51,
            'parameterIndex' => 1,
            'isOptional' => true,
          ),
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the component instance with the specified ID.
 *
 * @param string $id component ID (e.g. `db`).
 * @param bool $throwException whether to throw an exception if `$id` is not registered with the locator before.
 * @return ($throwException is true ? object : object|null) the component of the specified ID. If `$throwException` is false and `$id`
 * is not registered before, null will be returned.
 * @throws InvalidConfigException if `$id` refers to a nonexistent component ID
 * @see has()
 * @see set()
 */',
        'startLine' => 125,
        'endLine' => 143,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\di',
        'declaringClassName' => 'yii\\di\\ServiceLocator',
        'implementingClassName' => 'yii\\di\\ServiceLocator',
        'currentClassName' => 'yii\\di\\ServiceLocator',
        'aliasName' => NULL,
      ),
      'set' => 
      array (
        'name' => 'set',
        'parameters' => 
        array (
          'id' => 
          array (
            'name' => 'id',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 188,
            'endLine' => 188,
            'startColumn' => 25,
            'endColumn' => 27,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'definition' => 
          array (
            'name' => 'definition',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 188,
            'endLine' => 188,
            'startColumn' => 30,
            'endColumn' => 40,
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
 * Registers a component definition with this locator.
 *
 * For example,
 *
 * ```
 * // a class name
 * $locator->set(\'cache\', \'yii\\caching\\FileCache\');
 *
 * // a configuration array
 * $locator->set(\'db\', [
 *     \'class\' => \'yii\\db\\Connection\',
 *     \'dsn\' => \'mysql:host=127.0.0.1;dbname=demo\',
 *     \'username\' => \'root\',
 *     \'password\' => \'\',
 *     \'charset\' => \'utf8\',
 * ]);
 *
 * // an anonymous function
 * $locator->set(\'cache\', function ($params) {
 *     return new \\yii\\caching\\FileCache;
 * });
 *
 * // an instance
 * $locator->set(\'cache\', new \\yii\\caching\\FileCache);
 * ```
 *
 * If a component definition with the same ID already exists, it will be overwritten.
 *
 * @param string $id component ID (e.g. `db`).
 * @param mixed $definition the component definition to be registered with this locator.
 * It can be one of the following:
 *
 * - a class name
 * - a configuration array: the array contains name-value pairs that will be used to
 *   initialize the property values of the newly created object when [[get()]] is called.
 *   The `class` element is required and stands for the the class of the object to be created.
 * - a PHP callable: either an anonymous function or an array representing a class method (e.g. `[\'Foo\', \'bar\']`).
 *   The callable will be called by [[get()]] to return an object associated with the specified component ID.
 * - an object: When [[get()]] is called, this object will be returned.
 *
 * @throws InvalidConfigException if the definition is an invalid configuration array
 */',
        'startLine' => 188,
        'endLine' => 214,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\di',
        'declaringClassName' => 'yii\\di\\ServiceLocator',
        'implementingClassName' => 'yii\\di\\ServiceLocator',
        'currentClassName' => 'yii\\di\\ServiceLocator',
        'aliasName' => NULL,
      ),
      'clear' => 
      array (
        'name' => 'clear',
        'parameters' => 
        array (
          'id' => 
          array (
            'name' => 'id',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 220,
            'endLine' => 220,
            'startColumn' => 27,
            'endColumn' => 29,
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
 * Removes the component from the locator.
 * @param string $id the component ID
 */',
        'startLine' => 220,
        'endLine' => 223,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\di',
        'declaringClassName' => 'yii\\di\\ServiceLocator',
        'implementingClassName' => 'yii\\di\\ServiceLocator',
        'currentClassName' => 'yii\\di\\ServiceLocator',
        'aliasName' => NULL,
      ),
      'getComponents' => 
      array (
        'name' => 'getComponents',
        'parameters' => 
        array (
          'returnDefinitions' => 
          array (
            'name' => 'returnDefinitions',
            'default' => 
            array (
              'code' => 'true',
              'attributes' => 
              array (
                'startLine' => 230,
                'endLine' => 230,
                'startTokenPos' => 663,
                'startFilePos' => 8772,
                'endTokenPos' => 663,
                'endFilePos' => 8775,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 230,
            'endLine' => 230,
            'startColumn' => 35,
            'endColumn' => 59,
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
 * Returns the list of the component definitions or the loaded component instances.
 * @param bool $returnDefinitions whether to return component definitions instead of the loaded component instances.
 * @return array the list of the component definitions or the loaded component instances (ID => definition or instance).
 */',
        'startLine' => 230,
        'endLine' => 233,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\di',
        'declaringClassName' => 'yii\\di\\ServiceLocator',
        'implementingClassName' => 'yii\\di\\ServiceLocator',
        'currentClassName' => 'yii\\di\\ServiceLocator',
        'aliasName' => NULL,
      ),
      'setComponents' => 
      array (
        'name' => 'setComponents',
        'parameters' => 
        array (
          'components' => 
          array (
            'name' => 'components',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 262,
            'endLine' => 262,
            'startColumn' => 35,
            'endColumn' => 45,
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
 * Registers a set of component definitions in this locator.
 *
 * This is the bulk version of [[set()]]. The parameter should be an array
 * whose keys are component IDs and values the corresponding component definitions.
 *
 * For more details on how to specify component IDs and definitions, please refer to [[set()]].
 *
 * If a component definition with the same ID already exists, it will be overwritten.
 *
 * The following is an example for registering two component definitions:
 *
 * ```
 * [
 *     \'db\' => [
 *         \'class\' => \'yii\\db\\Connection\',
 *         \'dsn\' => \'sqlite:path/to/file.db\',
 *     ],
 *     \'cache\' => [
 *         \'class\' => \'yii\\caching\\DbCache\',
 *         \'db\' => \'db\',
 *     ],
 * ]
 * ```
 *
 * @param array $components component definitions or instances
 */',
        'startLine' => 262,
        'endLine' => 267,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\di',
        'declaringClassName' => 'yii\\di\\ServiceLocator',
        'implementingClassName' => 'yii\\di\\ServiceLocator',
        'currentClassName' => 'yii\\di\\ServiceLocator',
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