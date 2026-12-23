<?php declare(strict_types = 1);

// osfsl-D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2/base/Module.php-PHPStan\BetterReflection\Reflection\ReflectionClass-yii\base\Module
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-e3284bdf23c73305d3a26be77c67ab1344d4facb596eaba62ce82329c64e0cda-8.3.29-6.70.0.0',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'yii\\base\\Module',
        'filename' => 'D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2/base/Module.php',
      ),
    ),
    'namespace' => 'yii\\base',
    'name' => 'yii\\base\\Module',
    'shortName' => 'Module',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => '/**
 * Module is the base class for module and application classes.
 *
 * A module represents a sub-application which contains MVC elements by itself, such as
 * models, views, controllers, etc.
 *
 * A module may consist of [[modules|sub-modules]].
 *
 * [[components|Components]] may be registered with the module so that they are globally
 * accessible within the module.
 *
 * For more details and usage information on Module, see the [guide article on modules](guide:structure-modules).
 *
 * @property-write array $aliases List of path aliases to be defined. The array keys are alias names (must
 * start with `@`) and the array values are the corresponding paths or aliases. See [[setAliases()]] for an
 * example.
 * @property string $basePath The root directory of the module.
 * @property string $controllerPath The directory that contains the controller classes.
 * @property string $layoutPath The root directory of layout files. Defaults to "[[viewPath]]/layouts".
 * @property array $modules The modules (indexed by their IDs).
 * @property-read string $uniqueId The unique ID of the module.
 * @property string $version The version of this module. Note that the type of this property differs in getter
 * and setter. See [[getVersion()]] and [[setVersion()]] for details.
 * @property string $viewPath The root directory of view files. Defaults to "[[basePath]]/views".
 *
 * @author Qiang Xue <qiang.xue@gmail.com>
 * @since 2.0
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 41,
    'endLine' => 793,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => 'yii\\di\\ServiceLocator',
    'implementsClassNames' => 
    array (
    ),
    'traitClassNames' => 
    array (
    ),
    'immediateConstants' => 
    array (
      'EVENT_BEFORE_ACTION' => 
      array (
        'declaringClassName' => 'yii\\base\\Module',
        'implementingClassName' => 'yii\\base\\Module',
        'name' => 'EVENT_BEFORE_ACTION',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '\'beforeAction\'',
          'attributes' => 
          array (
            'startLine' => 47,
            'endLine' => 47,
            'startTokenPos' => 40,
            'startFilePos' => 1970,
            'endTokenPos' => 40,
            'endFilePos' => 1983,
          ),
        ),
        'docComment' => '/**
 * @event ActionEvent an event raised before executing a controller action.
 * You may set [[ActionEvent::isValid]] to be `false` to cancel the action execution.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 47,
        'endLine' => 47,
        'startColumn' => 5,
        'endColumn' => 54,
      ),
      'EVENT_AFTER_ACTION' => 
      array (
        'declaringClassName' => 'yii\\base\\Module',
        'implementingClassName' => 'yii\\base\\Module',
        'name' => 'EVENT_AFTER_ACTION',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '\'afterAction\'',
          'attributes' => 
          array (
            'startLine' => 51,
            'endLine' => 51,
            'startTokenPos' => 53,
            'startFilePos' => 2123,
            'endTokenPos' => 53,
            'endFilePos' => 2135,
          ),
        ),
        'docComment' => '/**
 * @event ActionEvent an event raised after executing a controller action.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 51,
        'endLine' => 51,
        'startColumn' => 5,
        'endColumn' => 52,
      ),
    ),
    'immediateProperties' => 
    array (
      'params' => 
      array (
        'declaringClassName' => 'yii\\base\\Module',
        'implementingClassName' => 'yii\\base\\Module',
        'name' => 'params',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[]',
          'attributes' => 
          array (
            'startLine' => 55,
            'endLine' => 55,
            'startTokenPos' => 64,
            'startFilePos' => 2239,
            'endTokenPos' => 65,
            'endFilePos' => 2240,
          ),
        ),
        'docComment' => '/**
 * @var array custom module parameters (name => value).
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 55,
        'endLine' => 55,
        'startColumn' => 5,
        'endColumn' => 24,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'id' => 
      array (
        'declaringClassName' => 'yii\\base\\Module',
        'implementingClassName' => 'yii\\base\\Module',
        'name' => 'id',
        'modifiers' => 1,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var string an ID that uniquely identifies this module among other modules which have the same [[module|parent]].
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 59,
        'endLine' => 59,
        'startColumn' => 5,
        'endColumn' => 15,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'module' => 
      array (
        'declaringClassName' => 'yii\\base\\Module',
        'implementingClassName' => 'yii\\base\\Module',
        'name' => 'module',
        'modifiers' => 1,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var Module|null the parent module of this module. `null` if this module does not have a parent.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 63,
        'endLine' => 63,
        'startColumn' => 5,
        'endColumn' => 19,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'layout' => 
      array (
        'declaringClassName' => 'yii\\base\\Module',
        'implementingClassName' => 'yii\\base\\Module',
        'name' => 'layout',
        'modifiers' => 1,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var string|bool|null the layout that should be applied for views within this module. This refers to a view name
 * relative to [[layoutPath]]. If this is not set, it means the layout value of the [[module|parent module]]
 * will be taken. If this is `false`, layout will be disabled within this module.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 69,
        'endLine' => 69,
        'startColumn' => 5,
        'endColumn' => 19,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'controllerMap' => 
      array (
        'declaringClassName' => 'yii\\base\\Module',
        'implementingClassName' => 'yii\\base\\Module',
        'name' => 'controllerMap',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[]',
          'attributes' => 
          array (
            'startLine' => 89,
            'endLine' => 89,
            'startTokenPos' => 97,
            'startFilePos' => 3792,
            'endTokenPos' => 98,
            'endFilePos' => 3793,
          ),
        ),
        'docComment' => '/**
 * @var array mapping from controller ID to controller configurations.
 * Each name-value pair specifies the configuration of a single controller.
 * A controller configuration can be either a string or an array.
 * If the former, the string should be the fully qualified class name of the controller.
 * If the latter, the array must contain a `class` element which specifies
 * the controller\'s fully qualified class name, and the rest of the name-value pairs
 * in the array are used to initialize the corresponding controller properties. For example,
 *
 * ```
 * [
 *   \'account\' => \'app\\controllers\\UserController\',
 *   \'article\' => [
 *      \'class\' => \'app\\controllers\\PostController\',
 *      \'pageTitle\' => \'something new\',
 *   ],
 * ]
 * ```
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 89,
        'endLine' => 89,
        'startColumn' => 5,
        'endColumn' => 31,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'controllerNamespace' => 
      array (
        'declaringClassName' => 'yii\\base\\Module',
        'implementingClassName' => 'yii\\base\\Module',
        'name' => 'controllerNamespace',
        'modifiers' => 1,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var string|null the namespace that controller classes are in.
 * This namespace will be used to load controller classes by prepending it to the controller
 * class name.
 *
 * If not set, it will use the `controllers` sub-namespace under the namespace of this module.
 * For example, if the namespace of this module is `foo\\bar`, then the default
 * controller namespace would be `foo\\bar\\controllers`.
 *
 * See also the [guide section on autoloading](guide:concept-autoloading) to learn more about
 * defining namespaces and how classes are loaded.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 102,
        'endLine' => 102,
        'startColumn' => 5,
        'endColumn' => 32,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'defaultRoute' => 
      array (
        'declaringClassName' => 'yii\\base\\Module',
        'implementingClassName' => 'yii\\base\\Module',
        'name' => 'defaultRoute',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\'default\'',
          'attributes' => 
          array (
            'startLine' => 110,
            'endLine' => 110,
            'startTokenPos' => 116,
            'startFilePos' => 4845,
            'endTokenPos' => 116,
            'endFilePos' => 4853,
          ),
        ),
        'docComment' => '/**
 * @var string the default route of this module. Defaults to `default`.
 * The route may consist of child module ID, controller ID, and/or action ID.
 * For example, `help`, `post/create`, `admin/post/create`.
 * If action ID is not given, it will take the default value as specified in
 * [[Controller::defaultAction]].
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 110,
        'endLine' => 110,
        'startColumn' => 5,
        'endColumn' => 37,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      '_basePath' => 
      array (
        'declaringClassName' => 'yii\\base\\Module',
        'implementingClassName' => 'yii\\base\\Module',
        'name' => '_basePath',
        'modifiers' => 4,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var string the root directory of the module.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 115,
        'endLine' => 115,
        'startColumn' => 5,
        'endColumn' => 23,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      '_controllerPath' => 
      array (
        'declaringClassName' => 'yii\\base\\Module',
        'implementingClassName' => 'yii\\base\\Module',
        'name' => '_controllerPath',
        'modifiers' => 4,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var string The root directory that contains the controller classes for this module.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 119,
        'endLine' => 119,
        'startColumn' => 5,
        'endColumn' => 29,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      '_viewPath' => 
      array (
        'declaringClassName' => 'yii\\base\\Module',
        'implementingClassName' => 'yii\\base\\Module',
        'name' => '_viewPath',
        'modifiers' => 4,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var string the root directory that contains view files for this module
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 123,
        'endLine' => 123,
        'startColumn' => 5,
        'endColumn' => 23,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      '_layoutPath' => 
      array (
        'declaringClassName' => 'yii\\base\\Module',
        'implementingClassName' => 'yii\\base\\Module',
        'name' => '_layoutPath',
        'modifiers' => 4,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var string the root directory that contains layout view files for this module.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 127,
        'endLine' => 127,
        'startColumn' => 5,
        'endColumn' => 25,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      '_modules' => 
      array (
        'declaringClassName' => 'yii\\base\\Module',
        'implementingClassName' => 'yii\\base\\Module',
        'name' => '_modules',
        'modifiers' => 4,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[]',
          'attributes' => 
          array (
            'startLine' => 131,
            'endLine' => 131,
            'startTokenPos' => 155,
            'startFilePos' => 5444,
            'endTokenPos' => 156,
            'endFilePos' => 5445,
          ),
        ),
        'docComment' => '/**
 * @var array child modules of this module
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 131,
        'endLine' => 131,
        'startColumn' => 5,
        'endColumn' => 27,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      '_version' => 
      array (
        'declaringClassName' => 'yii\\base\\Module',
        'implementingClassName' => 'yii\\base\\Module',
        'name' => '_version',
        'modifiers' => 4,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var string|callable|null the version of this module.
 * Version can be specified as a PHP callback, which can accept module instance as an argument and should
 * return the actual version. For example:
 *
 * ```
 * function (Module $module) {
 *     //return string|int
 * }
 * ```
 *
 * If not set, [[defaultVersion()]] will be used to determine actual value.
 *
 * @since 2.0.11
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 147,
        'endLine' => 147,
        'startColumn' => 5,
        'endColumn' => 22,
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
      '__construct' => 
      array (
        'name' => '__construct',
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
            'startLine' => 156,
            'endLine' => 156,
            'startColumn' => 33,
            'endColumn' => 35,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'parent' => 
          array (
            'name' => 'parent',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 156,
                'endLine' => 156,
                'startTokenPos' => 181,
                'startFilePos' => 6259,
                'endTokenPos' => 181,
                'endFilePos' => 6262,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 156,
            'endLine' => 156,
            'startColumn' => 38,
            'endColumn' => 51,
            'parameterIndex' => 1,
            'isOptional' => true,
          ),
          'config' => 
          array (
            'name' => 'config',
            'default' => 
            array (
              'code' => '[]',
              'attributes' => 
              array (
                'startLine' => 156,
                'endLine' => 156,
                'startTokenPos' => 188,
                'startFilePos' => 6275,
                'endTokenPos' => 189,
                'endFilePos' => 6276,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 156,
            'endLine' => 156,
            'startColumn' => 54,
            'endColumn' => 65,
            'parameterIndex' => 2,
            'isOptional' => true,
          ),
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Constructor.
 * @param string $id the ID of this module.
 * @param Module|null $parent the parent module (if any).
 * @param array<string, mixed> $config name-value pairs that will be used to initialize the object properties.
 */',
        'startLine' => 156,
        'endLine' => 161,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Module',
        'implementingClassName' => 'yii\\base\\Module',
        'currentClassName' => 'yii\\base\\Module',
        'aliasName' => NULL,
      ),
      'getInstance' => 
      array (
        'name' => 'getInstance',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the currently requested instance of this module class.
 * If the module class is not currently requested, `null` will be returned.
 * This method is provided so that you access the module instance from anywhere within the module.
 * @return static|null the currently requested instance of this module class, or `null` if the module class is not requested.
 */',
        'startLine' => 169,
        'endLine' => 173,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Module',
        'implementingClassName' => 'yii\\base\\Module',
        'currentClassName' => 'yii\\base\\Module',
        'aliasName' => NULL,
      ),
      'setInstance' => 
      array (
        'name' => 'setInstance',
        'parameters' => 
        array (
          'instance' => 
          array (
            'name' => 'instance',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 180,
            'endLine' => 180,
            'startColumn' => 40,
            'endColumn' => 48,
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
 * Sets the currently requested instance of this module class.
 * @param Module|null $instance the currently requested instance of this module class.
 * If it is `null`, the instance of the calling class will be removed, if any.
 */',
        'startLine' => 180,
        'endLine' => 187,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Module',
        'implementingClassName' => 'yii\\base\\Module',
        'currentClassName' => 'yii\\base\\Module',
        'aliasName' => NULL,
      ),
      'init' => 
      array (
        'name' => 'init',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Initializes the module.
 *
 * This method is called after the module is created and initialized with property values
 * given in configuration. The default implementation will initialize [[controllerNamespace]]
 * if it is not set.
 *
 * If you override this method, please make sure you call the parent implementation.
 */',
        'startLine' => 198,
        'endLine' => 206,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Module',
        'implementingClassName' => 'yii\\base\\Module',
        'currentClassName' => 'yii\\base\\Module',
        'aliasName' => NULL,
      ),
      'getUniqueId' => 
      array (
        'name' => 'getUniqueId',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns an ID that uniquely identifies this module among all modules within the current application.
 * Note that if the module is an application, an empty string will be returned.
 * @return string the unique ID of the module.
 */',
        'startLine' => 213,
        'endLine' => 216,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Module',
        'implementingClassName' => 'yii\\base\\Module',
        'currentClassName' => 'yii\\base\\Module',
        'aliasName' => NULL,
      ),
      'getBasePath' => 
      array (
        'name' => 'getBasePath',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the root directory of the module.
 * It defaults to the directory containing the module class file.
 * @return string the root directory of the module.
 */',
        'startLine' => 223,
        'endLine' => 231,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Module',
        'implementingClassName' => 'yii\\base\\Module',
        'currentClassName' => 'yii\\base\\Module',
        'aliasName' => NULL,
      ),
      'setBasePath' => 
      array (
        'name' => 'setBasePath',
        'parameters' => 
        array (
          'path' => 
          array (
            'name' => 'path',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 239,
            'endLine' => 239,
            'startColumn' => 33,
            'endColumn' => 37,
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
 * Sets the root directory of the module.
 * This method can only be invoked at the beginning of the constructor.
 * @param string $path the root directory of the module. This can be either a directory name or a [path alias](guide:concept-aliases).
 * @throws InvalidArgumentException if the directory does not exist.
 */',
        'startLine' => 239,
        'endLine' => 248,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Module',
        'implementingClassName' => 'yii\\base\\Module',
        'currentClassName' => 'yii\\base\\Module',
        'aliasName' => NULL,
      ),
      'getControllerPath' => 
      array (
        'name' => 'getControllerPath',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the directory that contains the controller classes according to [[controllerNamespace]].
 * Note that in order for this method to return a value, you must define
 * an alias for the root namespace of [[controllerNamespace]].
 * @return string the directory that contains the controller classes.
 * @throws InvalidArgumentException if there is no alias defined for the root namespace of [[controllerNamespace]].
 */',
        'startLine' => 257,
        'endLine' => 264,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Module',
        'implementingClassName' => 'yii\\base\\Module',
        'currentClassName' => 'yii\\base\\Module',
        'aliasName' => NULL,
      ),
      'setControllerPath' => 
      array (
        'name' => 'setControllerPath',
        'parameters' => 
        array (
          'path' => 
          array (
            'name' => 'path',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 272,
            'endLine' => 272,
            'startColumn' => 39,
            'endColumn' => 43,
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
 * Sets the directory that contains the controller classes.
 * @param string $path the root directory that contains the controller classes.
 * @throws InvalidArgumentException if the directory is invalid.
 * @since 2.0.44
 */',
        'startLine' => 272,
        'endLine' => 275,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Module',
        'implementingClassName' => 'yii\\base\\Module',
        'currentClassName' => 'yii\\base\\Module',
        'aliasName' => NULL,
      ),
      'getViewPath' => 
      array (
        'name' => 'getViewPath',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the directory that contains the view files for this module.
 * @return string the root directory of view files. Defaults to "[[basePath]]/views".
 */',
        'startLine' => 281,
        'endLine' => 288,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Module',
        'implementingClassName' => 'yii\\base\\Module',
        'currentClassName' => 'yii\\base\\Module',
        'aliasName' => NULL,
      ),
      'setViewPath' => 
      array (
        'name' => 'setViewPath',
        'parameters' => 
        array (
          'path' => 
          array (
            'name' => 'path',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 295,
            'endLine' => 295,
            'startColumn' => 33,
            'endColumn' => 37,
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
 * Sets the directory that contains the view files.
 * @param string $path the root directory of view files.
 * @throws InvalidArgumentException if the directory is invalid.
 */',
        'startLine' => 295,
        'endLine' => 298,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Module',
        'implementingClassName' => 'yii\\base\\Module',
        'currentClassName' => 'yii\\base\\Module',
        'aliasName' => NULL,
      ),
      'getLayoutPath' => 
      array (
        'name' => 'getLayoutPath',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the directory that contains layout view files for this module.
 * @return string the root directory of layout files. Defaults to "[[viewPath]]/layouts".
 */',
        'startLine' => 304,
        'endLine' => 311,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Module',
        'implementingClassName' => 'yii\\base\\Module',
        'currentClassName' => 'yii\\base\\Module',
        'aliasName' => NULL,
      ),
      'setLayoutPath' => 
      array (
        'name' => 'setLayoutPath',
        'parameters' => 
        array (
          'path' => 
          array (
            'name' => 'path',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 318,
            'endLine' => 318,
            'startColumn' => 35,
            'endColumn' => 39,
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
 * Sets the directory that contains the layout files.
 * @param string $path the root directory or [path alias](guide:concept-aliases) of layout files.
 * @throws InvalidArgumentException if the directory is invalid
 */',
        'startLine' => 318,
        'endLine' => 321,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Module',
        'implementingClassName' => 'yii\\base\\Module',
        'currentClassName' => 'yii\\base\\Module',
        'aliasName' => NULL,
      ),
      'getVersion' => 
      array (
        'name' => 'getVersion',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns current module version.
 * If version is not explicitly set, [[defaultVersion()]] method will be used to determine its value.
 * @return string the version of this module.
 * @since 2.0.11
 */',
        'startLine' => 329,
        'endLine' => 340,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Module',
        'implementingClassName' => 'yii\\base\\Module',
        'currentClassName' => 'yii\\base\\Module',
        'aliasName' => NULL,
      ),
      'setVersion' => 
      array (
        'name' => 'setVersion',
        'parameters' => 
        array (
          'version' => 
          array (
            'name' => 'version',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 356,
            'endLine' => 356,
            'startColumn' => 32,
            'endColumn' => 39,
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
 * Sets current module version.
 * @param string|callable|null $version the version of this module.
 * Version can be specified as a PHP callback, which can accept module instance as an argument and should
 * return the actual version. For example:
 *
 * ```
 * function (Module $module) {
 *     //return string
 * }
 * ```
 *
 * @since 2.0.11
 */',
        'startLine' => 356,
        'endLine' => 359,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Module',
        'implementingClassName' => 'yii\\base\\Module',
        'currentClassName' => 'yii\\base\\Module',
        'aliasName' => NULL,
      ),
      'defaultVersion' => 
      array (
        'name' => 'defaultVersion',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns default module version.
 * Child class may override this method to provide more specific version detection.
 * @return string the version of this module.
 * @since 2.0.11
 */',
        'startLine' => 367,
        'endLine' => 374,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Module',
        'implementingClassName' => 'yii\\base\\Module',
        'currentClassName' => 'yii\\base\\Module',
        'aliasName' => NULL,
      ),
      'setAliases' => 
      array (
        'name' => 'setAliases',
        'parameters' => 
        array (
          'aliases' => 
          array (
            'name' => 'aliases',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 391,
            'endLine' => 391,
            'startColumn' => 32,
            'endColumn' => 39,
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
 * Defines path aliases.
 * This method calls [[Yii::setAlias()]] to register the path aliases.
 * This method is provided so that you can define path aliases when configuring a module.
 * @param array $aliases list of path aliases to be defined. The array keys are alias names
 * (must start with `@`) and the array values are the corresponding paths or aliases.
 * For example,
 *
 * ```
 * [
 *     \'@models\' => \'@app/models\', // an existing alias
 *     \'@backend\' => __DIR__ . \'/../backend\',  // a directory
 * ]
 * ```
 */',
        'startLine' => 391,
        'endLine' => 396,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Module',
        'implementingClassName' => 'yii\\base\\Module',
        'currentClassName' => 'yii\\base\\Module',
        'aliasName' => NULL,
      ),
      'hasModule' => 
      array (
        'name' => 'hasModule',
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
            'startLine' => 405,
            'endLine' => 405,
            'startColumn' => 31,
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
 * Checks whether the child module of the specified ID exists.
 * This method supports checking the existence of both child and grand child modules.
 * @param string $id module ID. For grand child modules, use ID path relative to this module (e.g. `admin/content`).
 * @return bool whether the named module exists. Both loaded and unloaded modules
 * are considered.
 */',
        'startLine' => 405,
        'endLine' => 415,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Module',
        'implementingClassName' => 'yii\\base\\Module',
        'currentClassName' => 'yii\\base\\Module',
        'aliasName' => NULL,
      ),
      'getModule' => 
      array (
        'name' => 'getModule',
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
            'startLine' => 426,
            'endLine' => 426,
            'startColumn' => 31,
            'endColumn' => 33,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'load' => 
          array (
            'name' => 'load',
            'default' => 
            array (
              'code' => 'true',
              'attributes' => 
              array (
                'startLine' => 426,
                'endLine' => 426,
                'startTokenPos' => 1254,
                'startFilePos' => 16006,
                'endTokenPos' => 1254,
                'endFilePos' => 16009,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 426,
            'endLine' => 426,
            'startColumn' => 36,
            'endColumn' => 47,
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
 * Retrieves the child module of the specified ID.
 * This method supports retrieving both child modules and grand child modules.
 * @param string $id module ID (case-sensitive). To retrieve grand child modules,
 * use ID path relative to this module (e.g. `admin/content`).
 * @param bool $load whether to load the module if it is not yet loaded.
 * @return Module|null the module instance, `null` if the module does not exist.
 * @see hasModule()
 */',
        'startLine' => 426,
        'endLine' => 448,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Module',
        'implementingClassName' => 'yii\\base\\Module',
        'currentClassName' => 'yii\\base\\Module',
        'aliasName' => NULL,
      ),
      'setModule' => 
      array (
        'name' => 'setModule',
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
            'startLine' => 461,
            'endLine' => 461,
            'startColumn' => 31,
            'endColumn' => 33,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'module' => 
          array (
            'name' => 'module',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 461,
            'endLine' => 461,
            'startColumn' => 36,
            'endColumn' => 42,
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
 * Adds a sub-module to this module.
 * @param string $id module ID.
 * @param Module|array|null $module the sub-module to be added to this module. This can
 * be one of the following:
 *
 * - a [[Module]] object
 * - a configuration array: when [[getModule()]] is called initially, the array
 *   will be used to instantiate the sub-module
 * - `null`: the named sub-module will be removed from this module
 */',
        'startLine' => 461,
        'endLine' => 471,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Module',
        'implementingClassName' => 'yii\\base\\Module',
        'currentClassName' => 'yii\\base\\Module',
        'aliasName' => NULL,
      ),
      'getModules' => 
      array (
        'name' => 'getModules',
        'parameters' => 
        array (
          'loadedOnly' => 
          array (
            'name' => 'loadedOnly',
            'default' => 
            array (
              'code' => 'false',
              'attributes' => 
              array (
                'startLine' => 480,
                'endLine' => 480,
                'startTokenPos' => 1566,
                'startFilePos' => 18062,
                'endTokenPos' => 1566,
                'endFilePos' => 18066,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 480,
            'endLine' => 480,
            'startColumn' => 32,
            'endColumn' => 50,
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
 * Returns the sub-modules in this module.
 * @param bool $loadedOnly whether to return the loaded sub-modules only. If this is set `false`,
 * then all sub-modules registered in this module will be returned, whether they are loaded or not.
 * Loaded modules will be returned as objects, while unloaded modules as configuration arrays.
 * @return array the modules (indexed by their IDs).
 */',
        'startLine' => 480,
        'endLine' => 494,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Module',
        'implementingClassName' => 'yii\\base\\Module',
        'currentClassName' => 'yii\\base\\Module',
        'aliasName' => NULL,
      ),
      'setModules' => 
      array (
        'name' => 'setModules',
        'parameters' => 
        array (
          'modules' => 
          array (
            'name' => 'modules',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 520,
            'endLine' => 520,
            'startColumn' => 32,
            'endColumn' => 39,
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
 * Registers sub-modules in the current module.
 *
 * Each sub-module should be specified as a name-value pair, where
 * name refers to the ID of the module and value the module or a configuration
 * array that can be used to create the module. In the latter case, [[Yii::createObject()]]
 * will be used to create the module.
 *
 * If a new sub-module has the same ID as an existing one, the existing one will be overwritten silently.
 *
 * The following is an example for registering two sub-modules:
 *
 * ```
 * [
 *     \'comment\' => [
 *         \'class\' => \'app\\modules\\comment\\CommentModule\',
 *         \'db\' => \'db\',
 *     ],
 *     \'booking\' => [\'class\' => \'app\\modules\\booking\\BookingModule\'],
 * ]
 * ```
 *
 * @param array $modules modules (id => module configuration or instances).
 */',
        'startLine' => 520,
        'endLine' => 528,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Module',
        'implementingClassName' => 'yii\\base\\Module',
        'currentClassName' => 'yii\\base\\Module',
        'aliasName' => NULL,
      ),
      'runAction' => 
      array (
        'name' => 'runAction',
        'parameters' => 
        array (
          'route' => 
          array (
            'name' => 'route',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 540,
            'endLine' => 540,
            'startColumn' => 31,
            'endColumn' => 36,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'params' => 
          array (
            'name' => 'params',
            'default' => 
            array (
              'code' => '[]',
              'attributes' => 
              array (
                'startLine' => 540,
                'endLine' => 540,
                'startTokenPos' => 1725,
                'startFilePos' => 20289,
                'endTokenPos' => 1726,
                'endFilePos' => 20290,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 540,
            'endLine' => 540,
            'startColumn' => 39,
            'endColumn' => 50,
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
 * Runs a controller action specified by a route.
 * This method parses the specified route and creates the corresponding child module(s), controller and action
 * instances. It then calls [[Controller::runAction()]] to run the action with the given parameters.
 * If the route is empty, the method will use [[defaultRoute]].
 * @param string $route the route that specifies the action.
 * @param array $params the parameters to be passed to the action
 * @return mixed the result of the action.
 * @throws InvalidRouteException if the requested route cannot be resolved into an action successfully.
 */',
        'startLine' => 540,
        'endLine' => 557,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Module',
        'implementingClassName' => 'yii\\base\\Module',
        'currentClassName' => 'yii\\base\\Module',
        'aliasName' => NULL,
      ),
      'createController' => 
      array (
        'name' => 'createController',
        'parameters' => 
        array (
          'route' => 
          array (
            'name' => 'route',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 584,
            'endLine' => 584,
            'startColumn' => 38,
            'endColumn' => 43,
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
 * Creates a controller instance based on the given route.
 *
 * The route should be relative to this module. The method implements the following algorithm
 * to resolve the given route:
 *
 * 1. If the route is empty, use [[defaultRoute]];
 * 2. If the first segment of the route is found in [[controllerMap]], create a controller
 *    based on the corresponding configuration found in [[controllerMap]];
 * 3. If the first segment of the route is a valid module ID as declared in [[modules]],
 *    call the module\'s `createController()` with the rest part of the route;
 * 4. The given route is in the format of `abc/def/xyz`. Try either `abc\\DefController`
 *    or `abc\\def\\XyzController` class within the [[controllerNamespace|controller namespace]].
 *
 * If any of the above steps resolves into a controller, it is returned together with the rest
 * part of the route which will be treated as the action ID. Otherwise, `false` will be returned.
 *
 * @param string $route the route consisting of module, controller and action IDs.
 * @return array{Controller<static>, string}|false If the controller is created successfully, it will be returned together
 * with the requested action ID. Otherwise `false` will be returned.
 * @throws InvalidConfigException if the controller class and its file do not match.
 *
 * @phpstan-return array{Controller<static>, string}|false
 * @psalm-return array{Controller<self>, string}|false
 */',
        'startLine' => 584,
        'endLine' => 625,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Module',
        'implementingClassName' => 'yii\\base\\Module',
        'currentClassName' => 'yii\\base\\Module',
        'aliasName' => NULL,
      ),
      'createControllerByID' => 
      array (
        'name' => 'createControllerByID',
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
            'startLine' => 643,
            'endLine' => 643,
            'startColumn' => 42,
            'endColumn' => 44,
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
 * Creates a controller based on the given controller ID.
 *
 * The controller ID is relative to this module. The controller class
 * should be namespaced under [[controllerNamespace]].
 *
 * Note that this method does not check [[modules]] or [[controllerMap]].
 *
 * @param string $id the controller ID.
 * @return Controller<static>|null the newly created controller instance, or `null` if the controller ID is invalid.
 * @throws InvalidConfigException if the controller class and its file name do not match.
 * This exception is only thrown when in debug mode.
 *
 * @phpstan-return Controller<static>|null
 * @psalm-return Controller<self>|null
 */',
        'startLine' => 643,
        'endLine' => 674,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Module',
        'implementingClassName' => 'yii\\base\\Module',
        'currentClassName' => 'yii\\base\\Module',
        'aliasName' => NULL,
      ),
      'isIncorrectClassNameOrPrefix' => 
      array (
        'name' => 'isIncorrectClassNameOrPrefix',
        'parameters' => 
        array (
          'className' => 
          array (
            'name' => 'className',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 683,
            'endLine' => 683,
            'startColumn' => 51,
            'endColumn' => 60,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'prefix' => 
          array (
            'name' => 'prefix',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 683,
            'endLine' => 683,
            'startColumn' => 63,
            'endColumn' => 69,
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
 * Checks if class name or prefix is incorrect
 *
 * @param string $className
 * @param string $prefix
 * @return bool
 */',
        'startLine' => 683,
        'endLine' => 693,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Module',
        'implementingClassName' => 'yii\\base\\Module',
        'currentClassName' => 'yii\\base\\Module',
        'aliasName' => NULL,
      ),
      'beforeAction' => 
      array (
        'name' => 'beforeAction',
        'parameters' => 
        array (
          'action' => 
          array (
            'name' => 'action',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 725,
            'endLine' => 725,
            'startColumn' => 34,
            'endColumn' => 40,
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
 * This method is invoked right before an action within this module is executed.
 *
 * The method will trigger the [[EVENT_BEFORE_ACTION]] event. The return value of the method
 * will determine whether the action should continue to run.
 *
 * In case the action should not run, the request should be handled inside of the `beforeAction` code
 * by either providing the necessary output or redirecting the request. Otherwise the response will be empty.
 *
 * If you override this method, your code should look like the following:
 *
 * ```
 * public function beforeAction($action)
 * {
 *     if (!parent::beforeAction($action)) {
 *         return false;
 *     }
 *
 *     // your custom code here
 *
 *     return true; // or false to not run the action
 * }
 * ```
 *
 * @param Action<Controller<static>> $action the action to be executed.
 * @return bool whether the action should continue to be executed.
 *
 * @phpstan-param Action<Controller<static>> $action
 * @psalm-param Action<Controller<self>> $action
 */',
        'startLine' => 725,
        'endLine' => 730,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Module',
        'implementingClassName' => 'yii\\base\\Module',
        'currentClassName' => 'yii\\base\\Module',
        'aliasName' => NULL,
      ),
      'afterAction' => 
      array (
        'name' => 'afterAction',
        'parameters' => 
        array (
          'action' => 
          array (
            'name' => 'action',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 756,
            'endLine' => 756,
            'startColumn' => 33,
            'endColumn' => 39,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'result' => 
          array (
            'name' => 'result',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 756,
            'endLine' => 756,
            'startColumn' => 42,
            'endColumn' => 48,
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
 * This method is invoked right after an action within this module is executed.
 *
 * The method will trigger the [[EVENT_AFTER_ACTION]] event. The return value of the method
 * will be used as the action return value.
 *
 * If you override this method, your code should look like the following:
 *
 * ```
 * public function afterAction($action, $result)
 * {
 *     $result = parent::afterAction($action, $result);
 *     // your custom code here
 *     return $result;
 * }
 * ```
 *
 * @param Action<Controller<static>> $action the action just executed.
 * @param mixed $result the action return result.
 * @return mixed the processed action result.
 *
 * @phpstan-param Action<Controller<static>> $action
 * @psalm-param Action<Controller<self>> $action
 */',
        'startLine' => 756,
        'endLine' => 762,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Module',
        'implementingClassName' => 'yii\\base\\Module',
        'currentClassName' => 'yii\\base\\Module',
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
            'startLine' => 770,
            'endLine' => 770,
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
                'startLine' => 770,
                'endLine' => 770,
                'startTokenPos' => 2776,
                'startFilePos' => 29119,
                'endTokenPos' => 2776,
                'endFilePos' => 29122,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 770,
            'endLine' => 770,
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
 * {@inheritdoc}
 *
 * Since version 2.0.13, if a component isn\'t defined in the module, it will be looked up in the parent module.
 * The parent module may be the application.
 */',
        'startLine' => 770,
        'endLine' => 781,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Module',
        'implementingClassName' => 'yii\\base\\Module',
        'currentClassName' => 'yii\\base\\Module',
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
            'startLine' => 789,
            'endLine' => 789,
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
                'startLine' => 789,
                'endLine' => 789,
                'startTokenPos' => 2878,
                'startFilePos' => 29699,
                'endTokenPos' => 2878,
                'endFilePos' => 29703,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 789,
            'endLine' => 789,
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
 * {@inheritdoc}
 *
 * Since version 2.0.13, if a component isn\'t defined in the module, it will be looked up in the parent module.
 * The parent module may be the application.
 */',
        'startLine' => 789,
        'endLine' => 792,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Module',
        'implementingClassName' => 'yii\\base\\Module',
        'currentClassName' => 'yii\\base\\Module',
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