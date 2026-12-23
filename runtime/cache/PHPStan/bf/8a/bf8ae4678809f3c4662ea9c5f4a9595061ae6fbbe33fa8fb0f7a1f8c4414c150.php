<?php declare(strict_types = 1);

// osfsl-D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2/BaseYii.php-PHPStan\BetterReflection\Reflection\ReflectionClass-yii\BaseYii
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-85df11655e23a9a5cf79d215c3beb0ef2f336c45aeccd723b5b8512cf5937079-8.3.29-6.70.0.0',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'yii\\BaseYii',
        'filename' => 'D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2/BaseYii.php',
      ),
    ),
    'namespace' => 'yii',
    'name' => 'yii\\BaseYii',
    'shortName' => 'BaseYii',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => '/**
 * BaseYii is the core helper class for the Yii framework.
 *
 * Do not use BaseYii directly. Instead, use its child class [[\\Yii]] which you can replace to
 * customize methods of BaseYii.
 *
 * @author Qiang Xue <qiang.xue@gmail.com>
 * @since 2.0
 *
 * @template TUserIdentity of IdentityInterface
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 63,
    'endLine' => 580,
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
      'classMap' => 
      array (
        'declaringClassName' => 'yii\\BaseYii',
        'implementingClassName' => 'yii\\BaseYii',
        'name' => 'classMap',
        'modifiers' => 17,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[]',
          'attributes' => 
          array (
            'startLine' => 72,
            'endLine' => 72,
            'startTokenPos' => 215,
            'startFilePos' => 2480,
            'endTokenPos' => 216,
            'endFilePos' => 2481,
          ),
        ),
        'docComment' => '/**
 * @var array class map used by the Yii autoloading mechanism.
 * The array keys are the class names (without leading backslashes), and the array values
 * are the corresponding class file paths (or [path aliases](guide:concept-aliases)). This property mainly affects
 * how [[autoload()]] works.
 * @see autoload()
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 72,
        'endLine' => 72,
        'startColumn' => 5,
        'endColumn' => 33,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'app' => 
      array (
        'declaringClassName' => 'yii\\BaseYii',
        'implementingClassName' => 'yii\\BaseYii',
        'name' => 'app',
        'modifiers' => 17,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var \\yii\\console\\Application|\\yii\\web\\Application<TUserIdentity>|null the application instance
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 76,
        'endLine' => 76,
        'startColumn' => 5,
        'endColumn' => 23,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'aliases' => 
      array (
        'declaringClassName' => 'yii\\BaseYii',
        'implementingClassName' => 'yii\\BaseYii',
        'name' => 'aliases',
        'modifiers' => 17,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[\'@yii\' => __DIR__]',
          'attributes' => 
          array (
            'startLine' => 82,
            'endLine' => 82,
            'startTokenPos' => 238,
            'startFilePos' => 2770,
            'endTokenPos' => 244,
            'endFilePos' => 2788,
          ),
        ),
        'docComment' => '/**
 * @var array registered path aliases
 * @see getAlias()
 * @see setAlias()
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 82,
        'endLine' => 82,
        'startColumn' => 5,
        'endColumn' => 49,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'container' => 
      array (
        'declaringClassName' => 'yii\\BaseYii',
        'implementingClassName' => 'yii\\BaseYii',
        'name' => 'container',
        'modifiers' => 17,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var Container the dependency injection (DI) container used by [[createObject()]].
 * You may use [[Container::set()]] to set up the needed dependencies of classes and
 * their initial property values.
 * @see createObject()
 * @see Container
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 90,
        'endLine' => 90,
        'startColumn' => 5,
        'endColumn' => 29,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      '_logger' => 
      array (
        'declaringClassName' => 'yii\\BaseYii',
        'implementingClassName' => 'yii\\BaseYii',
        'name' => '_logger',
        'modifiers' => 20,
        'type' => NULL,
        'default' => NULL,
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 376,
        'endLine' => 376,
        'startColumn' => 5,
        'endColumn' => 28,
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
 * Returns a string representing the current version of the Yii framework.
 * @return string the version of Yii framework
 */',
        'startLine' => 97,
        'endLine' => 100,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'yii',
        'declaringClassName' => 'yii\\BaseYii',
        'implementingClassName' => 'yii\\BaseYii',
        'currentClassName' => 'yii\\BaseYii',
        'aliasName' => NULL,
      ),
      'getAlias' => 
      array (
        'name' => 'getAlias',
        'parameters' => 
        array (
          'alias' => 
          array (
            'name' => 'alias',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 134,
            'endLine' => 134,
            'startColumn' => 37,
            'endColumn' => 42,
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
                'startLine' => 134,
                'endLine' => 134,
                'startTokenPos' => 294,
                'startFilePos' => 5362,
                'endTokenPos' => 294,
                'endFilePos' => 5365,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 134,
            'endLine' => 134,
            'startColumn' => 45,
            'endColumn' => 66,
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
 * Translates a path alias into an actual path.
 *
 * The translation is done according to the following procedure:
 *
 * 1. If the given alias does not start with \'@\', it is returned back without change;
 * 2. Otherwise, look for the longest registered alias that matches the beginning part
 *    of the given alias. If it exists, replace the matching part of the given alias with
 *    the corresponding registered path.
 * 3. Throw an exception or return false, depending on the `$throwException` parameter.
 *
 * For example, by default \'@yii\' is registered as the alias to the Yii framework directory,
 * say \'/path/to/yii\'. The alias \'@yii/web\' would then be translated into \'/path/to/yii/web\'.
 *
 * If you have registered two aliases \'@foo\' and \'@foo/bar\'. Then translating \'@foo/bar/config\'
 * would replace the part \'@foo/bar\' (instead of \'@foo\') with the corresponding registered path.
 * This is because the longest alias takes precedence.
 *
 * However, if the alias to be translated is \'@foo/barbar/config\', then \'@foo\' will be replaced
 * instead of \'@foo/bar\', because \'/\' serves as the boundary character.
 *
 * Note, this method does not check if the returned path exists or not.
 *
 * See the [guide article on aliases](guide:concept-aliases) for more information.
 *
 * @param string $alias the alias to be translated.
 * @param bool $throwException whether to throw an exception if the given alias is invalid.
 * If this is false and an invalid alias is given, false will be returned by this method.
 * @return ($throwException is true ? string : string|false) the path corresponding to the alias, false if the root alias is not previously registered.
 * @throws InvalidArgumentException if the alias is invalid while $throwException is true.
 * @see setAlias()
 */',
        'startLine' => 134,
        'endLine' => 161,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'yii',
        'declaringClassName' => 'yii\\BaseYii',
        'implementingClassName' => 'yii\\BaseYii',
        'currentClassName' => 'yii\\BaseYii',
        'aliasName' => NULL,
      ),
      'getRootAlias' => 
      array (
        'name' => 'getRootAlias',
        'parameters' => 
        array (
          'alias' => 
          array (
            'name' => 'alias',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 170,
            'endLine' => 170,
            'startColumn' => 41,
            'endColumn' => 46,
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
 * Returns the root alias part of a given alias.
 * A root alias is an alias that has been registered via [[setAlias()]] previously.
 * If a given alias matches multiple root aliases, the longest one will be returned.
 * @param string $alias the alias
 * @return string|false the root alias, or false if no root alias is found
 */',
        'startLine' => 170,
        'endLine' => 188,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'yii',
        'declaringClassName' => 'yii\\BaseYii',
        'implementingClassName' => 'yii\\BaseYii',
        'currentClassName' => 'yii\\BaseYii',
        'aliasName' => NULL,
      ),
      'setAlias' => 
      array (
        'name' => 'setAlias',
        'parameters' => 
        array (
          'alias' => 
          array (
            'name' => 'alias',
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
            'startColumn' => 37,
            'endColumn' => 42,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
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
            'startLine' => 220,
            'endLine' => 220,
            'startColumn' => 45,
            'endColumn' => 49,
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
 * Registers a path alias.
 *
 * A path alias is a short name representing a long path (a file path, a URL, etc.)
 * For example, we use \'@yii\' as the alias of the path to the Yii framework directory.
 *
 * A path alias must start with the character \'@\' so that it can be easily differentiated
 * from non-alias paths.
 *
 * Note that this method does not check if the given path exists or not. All it does is
 * to associate the alias with the path.
 *
 * Any trailing \'/\' and \'\\\' characters in the given path will be trimmed.
 *
 * See the [guide article on aliases](guide:concept-aliases) for more information.
 *
 * @param string $alias the alias name (e.g. "@yii"). It must start with a \'@\' character.
 * It may contain the forward-slash \'/\' which serves as a boundary character when performing
 * alias translation by [[getAlias()]].
 * @param string|null $path the path corresponding to the alias. If this is null, the alias will
 * be removed. Trailing \'/\' and \'\\\' characters will be trimmed. This can be
 *
 * - a directory or a file path (e.g. `/tmp`, `/tmp/main.txt`)
 * - a URL (e.g. `https://www.yiiframework.com`)
 * - a path alias (e.g. `@yii/base`). In this case, the path alias will be converted into the
 *   actual path first by calling [[getAlias()]].
 *
 * @throws InvalidArgumentException if $path is an invalid alias.
 * @see getAlias()
 */',
        'startLine' => 220,
        'endLine' => 255,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'yii',
        'declaringClassName' => 'yii\\BaseYii',
        'implementingClassName' => 'yii\\BaseYii',
        'currentClassName' => 'yii\\BaseYii',
        'aliasName' => NULL,
      ),
      'autoload' => 
      array (
        'name' => 'autoload',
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
            'startLine' => 280,
            'endLine' => 280,
            'startColumn' => 37,
            'endColumn' => 46,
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
 * Class autoload loader.
 *
 * This method is invoked automatically when PHP sees an unknown class.
 * The method will attempt to include the class file according to the following procedure:
 *
 * 1. Search in [[classMap]];
 * 2. If the class is namespaced (e.g. `yii\\base\\Component`), it will attempt
 *    to include the file associated with the corresponding path alias
 *    (e.g. `@yii/base/Component.php`);
 *
 * This autoloader allows loading classes that follow the [PSR-4 standard](https://www.php-fig.org/psr/psr-4/)
 * and have its top-level namespace or sub-namespaces defined as path aliases.
 *
 * Example: When aliases `@yii` and `@yii/bootstrap` are defined, classes in the `yii\\bootstrap` namespace
 * will be loaded using the `@yii/bootstrap` alias which points to the directory where the bootstrap extension
 * files are installed and all classes from other `yii` namespaces will be loaded from the yii framework directory.
 *
 * Also the [guide section on autoloading](guide:concept-autoloading).
 *
 * @param string $className the fully qualified class name without a leading backslash "\\"
 * @throws UnknownClassException if the class does not exist in the class file
 */',
        'startLine' => 280,
        'endLine' => 301,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'yii',
        'declaringClassName' => 'yii\\BaseYii',
        'implementingClassName' => 'yii\\BaseYii',
        'currentClassName' => 'yii\\BaseYii',
        'aliasName' => NULL,
      ),
      'createObject' => 
      array (
        'name' => 'createObject',
        'parameters' => 
        array (
          'type' => 
          array (
            'name' => 'type',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 347,
            'endLine' => 347,
            'startColumn' => 41,
            'endColumn' => 45,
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
                'startLine' => 347,
                'endLine' => 347,
                'startTokenPos' => 1353,
                'startFilePos' => 14481,
                'endTokenPos' => 1354,
                'endFilePos' => 14482,
              ),
            ),
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'array',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 347,
            'endLine' => 347,
            'startColumn' => 48,
            'endColumn' => 65,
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
 * Creates a new object using the given configuration.
 *
 * You may view this method as an enhanced version of the `new` operator.
 * The method supports creating an object based on a class name, a configuration array or
 * an anonymous function.
 *
 * Below are some usage examples:
 *
 * ```
 * // create an object using a class name
 * $object = Yii::createObject(\'yii\\db\\Connection\');
 *
 * // create an object using a configuration array
 * $object = Yii::createObject([
 *     \'class\' => \'yii\\db\\Connection\',
 *     \'dsn\' => \'mysql:host=127.0.0.1;dbname=demo\',
 *     \'username\' => \'root\',
 *     \'password\' => \'\',
 *     \'charset\' => \'utf8\',
 * ]);
 *
 * // create an object with two constructor parameters
 * $object = \\Yii::createObject(\'MyClass\', [$param1, $param2]);
 * ```
 *
 * Using [[\\yii\\di\\Container|dependency injection container]], this method can also identify
 * dependent objects, instantiate them and inject them into the newly created object.
 *
 * @template T
 *
 * @param class-string<T>|array{class?: class-string<T>, __class?: class-string<T>, ...}|callable(): T $type the object type. This can be specified in one of the following forms:
 *
 * - a string: representing the class name of the object to be created
 * - a configuration array: the array must contain a `class` element which is treated as the object class,
 *   and the rest of the name-value pairs will be used to initialize the corresponding object properties
 * - a PHP callable: either an anonymous function or an array representing a class method (`[$class or $object, $method]`).
 *   The callable should return a new instance of the object being created.
 *
 * @param array $params the constructor parameters
 * @return T the created object
 * @throws InvalidConfigException if the configuration is invalid.
 * @see \\yii\\di\\Container
 */',
        'startLine' => 347,
        'endLine' => 374,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'yii',
        'declaringClassName' => 'yii\\BaseYii',
        'implementingClassName' => 'yii\\BaseYii',
        'currentClassName' => 'yii\\BaseYii',
        'aliasName' => NULL,
      ),
      'getLogger' => 
      array (
        'name' => 'getLogger',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @return Logger message logger
 */',
        'startLine' => 381,
        'endLine' => 388,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'yii',
        'declaringClassName' => 'yii\\BaseYii',
        'implementingClassName' => 'yii\\BaseYii',
        'currentClassName' => 'yii\\BaseYii',
        'aliasName' => NULL,
      ),
      'setLogger' => 
      array (
        'name' => 'setLogger',
        'parameters' => 
        array (
          'logger' => 
          array (
            'name' => 'logger',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 394,
            'endLine' => 394,
            'startColumn' => 38,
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
 * Sets the logger object.
 * @param Logger|null $logger the logger object.
 */',
        'startLine' => 394,
        'endLine' => 397,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'yii',
        'declaringClassName' => 'yii\\BaseYii',
        'implementingClassName' => 'yii\\BaseYii',
        'currentClassName' => 'yii\\BaseYii',
        'aliasName' => NULL,
      ),
      'debug' => 
      array (
        'name' => 'debug',
        'parameters' => 
        array (
          'message' => 
          array (
            'name' => 'message',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 409,
            'endLine' => 409,
            'startColumn' => 34,
            'endColumn' => 41,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'category' => 
          array (
            'name' => 'category',
            'default' => 
            array (
              'code' => '\'application\'',
              'attributes' => 
              array (
                'startLine' => 409,
                'endLine' => 409,
                'startTokenPos' => 1678,
                'startFilePos' => 16456,
                'endTokenPos' => 1678,
                'endFilePos' => 16468,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 409,
            'endLine' => 409,
            'startColumn' => 44,
            'endColumn' => 68,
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
 * Logs a debug message.
 * Trace messages are logged mainly for development purposes to see
 * the execution workflow of some code. This method will only log
 * a message when the application is in debug mode.
 * @param string|array $message the message to be logged. This can be a simple string or a more
 * complex data structure, such as an array.
 * @param string $category the category of the message.
 * @since 2.0.14
 */',
        'startLine' => 409,
        'endLine' => 414,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'yii',
        'declaringClassName' => 'yii\\BaseYii',
        'implementingClassName' => 'yii\\BaseYii',
        'currentClassName' => 'yii\\BaseYii',
        'aliasName' => NULL,
      ),
      'trace' => 
      array (
        'name' => 'trace',
        'parameters' => 
        array (
          'message' => 
          array (
            'name' => 'message',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 423,
            'endLine' => 423,
            'startColumn' => 34,
            'endColumn' => 41,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'category' => 
          array (
            'name' => 'category',
            'default' => 
            array (
              'code' => '\'application\'',
              'attributes' => 
              array (
                'startLine' => 423,
                'endLine' => 423,
                'startTokenPos' => 1732,
                'startFilePos' => 16980,
                'endTokenPos' => 1732,
                'endFilePos' => 16992,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 423,
            'endLine' => 423,
            'startColumn' => 44,
            'endColumn' => 68,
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
 * Alias of [[debug()]].
 * @param string|array $message the message to be logged. This can be a simple string or a more
 * complex data structure, such as an array.
 * @param string $category the category of the message.
 * @deprecated since 2.0.14. Use [[debug()]] instead.
 */',
        'startLine' => 423,
        'endLine' => 426,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'yii',
        'declaringClassName' => 'yii\\BaseYii',
        'implementingClassName' => 'yii\\BaseYii',
        'currentClassName' => 'yii\\BaseYii',
        'aliasName' => NULL,
      ),
      'error' => 
      array (
        'name' => 'error',
        'parameters' => 
        array (
          'message' => 
          array (
            'name' => 'message',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 436,
            'endLine' => 436,
            'startColumn' => 34,
            'endColumn' => 41,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'category' => 
          array (
            'name' => 'category',
            'default' => 
            array (
              'code' => '\'application\'',
              'attributes' => 
              array (
                'startLine' => 436,
                'endLine' => 436,
                'startTokenPos' => 1767,
                'startFilePos' => 17512,
                'endTokenPos' => 1767,
                'endFilePos' => 17524,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 436,
            'endLine' => 436,
            'startColumn' => 44,
            'endColumn' => 68,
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
 * Logs an error message.
 * An error message is typically logged when an unrecoverable error occurs
 * during the execution of an application.
 * @param string|array|\\Throwable $message the message to be logged. This can be a simple string or a more
 * complex data structure, such as an array.
 * @param string $category the category of the message.
 */',
        'startLine' => 436,
        'endLine' => 439,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'yii',
        'declaringClassName' => 'yii\\BaseYii',
        'implementingClassName' => 'yii\\BaseYii',
        'currentClassName' => 'yii\\BaseYii',
        'aliasName' => NULL,
      ),
      'warning' => 
      array (
        'name' => 'warning',
        'parameters' => 
        array (
          'message' => 
          array (
            'name' => 'message',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 449,
            'endLine' => 449,
            'startColumn' => 36,
            'endColumn' => 43,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'category' => 
          array (
            'name' => 'category',
            'default' => 
            array (
              'code' => '\'application\'',
              'attributes' => 
              array (
                'startLine' => 449,
                'endLine' => 449,
                'startTokenPos' => 1811,
                'startFilePos' => 18066,
                'endTokenPos' => 1811,
                'endFilePos' => 18078,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 449,
            'endLine' => 449,
            'startColumn' => 46,
            'endColumn' => 70,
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
 * Logs a warning message.
 * A warning message is typically logged when an error occurs while the execution
 * can still continue.
 * @param string|array|\\Throwable $message the message to be logged. This can be a simple string or a more
 * complex data structure, such as an array.
 * @param string $category the category of the message.
 */',
        'startLine' => 449,
        'endLine' => 452,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'yii',
        'declaringClassName' => 'yii\\BaseYii',
        'implementingClassName' => 'yii\\BaseYii',
        'currentClassName' => 'yii\\BaseYii',
        'aliasName' => NULL,
      ),
      'info' => 
      array (
        'name' => 'info',
        'parameters' => 
        array (
          'message' => 
          array (
            'name' => 'message',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 462,
            'endLine' => 462,
            'startColumn' => 33,
            'endColumn' => 40,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'category' => 
          array (
            'name' => 'category',
            'default' => 
            array (
              'code' => '\'application\'',
              'attributes' => 
              array (
                'startLine' => 462,
                'endLine' => 462,
                'startTokenPos' => 1855,
                'startFilePos' => 18657,
                'endTokenPos' => 1855,
                'endFilePos' => 18669,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 462,
            'endLine' => 462,
            'startColumn' => 43,
            'endColumn' => 67,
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
 * Logs an informative message.
 * An informative message is typically logged by an application to keep record of
 * something important (e.g. an administrator logs in).
 * @param string|array|\\Throwable $message the message to be logged. This can be a simple string or a more
 * complex data structure, such as an array.
 * @param string $category the category of the message.
 */',
        'startLine' => 462,
        'endLine' => 465,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'yii',
        'declaringClassName' => 'yii\\BaseYii',
        'implementingClassName' => 'yii\\BaseYii',
        'currentClassName' => 'yii\\BaseYii',
        'aliasName' => NULL,
      ),
      'beginProfile' => 
      array (
        'name' => 'beginProfile',
        'parameters' => 
        array (
          'token' => 
          array (
            'name' => 'token',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 485,
            'endLine' => 485,
            'startColumn' => 41,
            'endColumn' => 46,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'category' => 
          array (
            'name' => 'category',
            'default' => 
            array (
              'code' => '\'application\'',
              'attributes' => 
              array (
                'startLine' => 485,
                'endLine' => 485,
                'startTokenPos' => 1899,
                'startFilePos' => 19492,
                'endTokenPos' => 1899,
                'endFilePos' => 19504,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 485,
            'endLine' => 485,
            'startColumn' => 49,
            'endColumn' => 73,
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
 * Marks the beginning of a code block for profiling.
 *
 * This has to be matched with a call to [[endProfile]] with the same category name.
 * The begin- and end- calls must also be properly nested. For example,
 *
 * ```
 * \\Yii::beginProfile(\'block1\');
 * // some code to be profiled
 *     \\Yii::beginProfile(\'block2\');
 *     // some other code to be profiled
 *     \\Yii::endProfile(\'block2\');
 * \\Yii::endProfile(\'block1\');
 * ```
 * @param string $token token for the code block
 * @param string $category the category of this log message
 * @see endProfile()
 */',
        'startLine' => 485,
        'endLine' => 488,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'yii',
        'declaringClassName' => 'yii\\BaseYii',
        'implementingClassName' => 'yii\\BaseYii',
        'currentClassName' => 'yii\\BaseYii',
        'aliasName' => NULL,
      ),
      'endProfile' => 
      array (
        'name' => 'endProfile',
        'parameters' => 
        array (
          'token' => 
          array (
            'name' => 'token',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 497,
            'endLine' => 497,
            'startColumn' => 39,
            'endColumn' => 44,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'category' => 
          array (
            'name' => 'category',
            'default' => 
            array (
              'code' => '\'application\'',
              'attributes' => 
              array (
                'startLine' => 497,
                'endLine' => 497,
                'startTokenPos' => 1943,
                'startFilePos' => 19984,
                'endTokenPos' => 1943,
                'endFilePos' => 19996,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 497,
            'endLine' => 497,
            'startColumn' => 47,
            'endColumn' => 71,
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
 * Marks the end of a code block for profiling.
 * This has to be matched with a previous call to [[beginProfile]] with the same category name.
 * @param string $token token for the code block
 * @param string $category the category of this log message
 * @see beginProfile()
 */',
        'startLine' => 497,
        'endLine' => 500,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'yii',
        'declaringClassName' => 'yii\\BaseYii',
        'implementingClassName' => 'yii\\BaseYii',
        'currentClassName' => 'yii\\BaseYii',
        'aliasName' => NULL,
      ),
      'powered' => 
      array (
        'name' => 'powered',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns an HTML hyperlink that can be displayed on your Web page showing "Powered by Yii Framework" information.
 * @return string an HTML hyperlink that can be displayed on your Web page showing "Powered by Yii Framework" information
 * @deprecated since 2.0.14, this method will be removed in 2.1.0.
 */',
        'startLine' => 507,
        'endLine' => 512,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'yii',
        'declaringClassName' => 'yii\\BaseYii',
        'implementingClassName' => 'yii\\BaseYii',
        'currentClassName' => 'yii\\BaseYii',
        'aliasName' => NULL,
      ),
      't' => 
      array (
        'name' => 't',
        'parameters' => 
        array (
          'category' => 
          array (
            'name' => 'category',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 539,
            'endLine' => 539,
            'startColumn' => 30,
            'endColumn' => 38,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'message' => 
          array (
            'name' => 'message',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 539,
            'endLine' => 539,
            'startColumn' => 41,
            'endColumn' => 48,
            'parameterIndex' => 1,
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
                'startLine' => 539,
                'endLine' => 539,
                'startTokenPos' => 2047,
                'startFilePos' => 22117,
                'endTokenPos' => 2048,
                'endFilePos' => 22118,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 539,
            'endLine' => 539,
            'startColumn' => 51,
            'endColumn' => 62,
            'parameterIndex' => 2,
            'isOptional' => true,
          ),
          'language' => 
          array (
            'name' => 'language',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 539,
                'endLine' => 539,
                'startTokenPos' => 2055,
                'startFilePos' => 22133,
                'endTokenPos' => 2055,
                'endFilePos' => 22136,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 539,
            'endLine' => 539,
            'startColumn' => 65,
            'endColumn' => 80,
            'parameterIndex' => 3,
            'isOptional' => true,
          ),
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Translates a message to the specified language.
 *
 * This is a shortcut method of [[\\yii\\i18n\\I18N::translate()]].
 *
 * The translation will be conducted according to the message category and the target language will be used.
 *
 * You can add parameters to a translation message that will be substituted with the corresponding value after
 * translation. The format for this is to use curly brackets around the parameter name as you can see in the following example:
 *
 * ```
 * $username = \'Alexander\';
 * echo \\Yii::t(\'app\', \'Hello, {username}!\', [\'username\' => $username]);
 * ```
 *
 * Further formatting of message parameters is supported using the [PHP intl extensions](https://www.php.net/manual/en/intro.intl.php)
 * message formatter. See [[\\yii\\i18n\\I18N::translate()]] for more details.
 *
 * @param string $category the message category.
 * @param string $message the message to be translated.
 * @param array $params the parameters that will be used to replace the corresponding placeholders in the message.
 * @param string|null $language the language code (e.g. `en-US`, `en`). If this is null, the current
 * [[\\yii\\base\\Application::language|application language]] will be used.
 * @return string the translated message.
 */',
        'startLine' => 539,
        'endLine' => 551,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'yii',
        'declaringClassName' => 'yii\\BaseYii',
        'implementingClassName' => 'yii\\BaseYii',
        'currentClassName' => 'yii\\BaseYii',
        'aliasName' => NULL,
      ),
      'configure' => 
      array (
        'name' => 'configure',
        'parameters' => 
        array (
          'object' => 
          array (
            'name' => 'object',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 559,
            'endLine' => 559,
            'startColumn' => 38,
            'endColumn' => 44,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'properties' => 
          array (
            'name' => 'properties',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 559,
            'endLine' => 559,
            'startColumn' => 47,
            'endColumn' => 57,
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
 * Configures an object with the initial property values.
 * @param object $object the object to be configured
 * @param array $properties the property initial values given in terms of name-value pairs.
 * @return object the object itself
 */',
        'startLine' => 559,
        'endLine' => 566,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'yii',
        'declaringClassName' => 'yii\\BaseYii',
        'implementingClassName' => 'yii\\BaseYii',
        'currentClassName' => 'yii\\BaseYii',
        'aliasName' => NULL,
      ),
      'getObjectVars' => 
      array (
        'name' => 'getObjectVars',
        'parameters' => 
        array (
          'object' => 
          array (
            'name' => 'object',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 576,
            'endLine' => 576,
            'startColumn' => 42,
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
 * Returns the public member variables of an object.
 * This method is provided such that we can get the public member variables of an object.
 * It is different from "get_object_vars()" because the latter will return private
 * and protected variables if it is called within the object itself.
 * @param object $object the object to be handled
 * @return array the public member variables of the object
 */',
        'startLine' => 576,
        'endLine' => 579,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'yii',
        'declaringClassName' => 'yii\\BaseYii',
        'implementingClassName' => 'yii\\BaseYii',
        'currentClassName' => 'yii\\BaseYii',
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