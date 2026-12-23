<?php declare(strict_types = 1);

// osfsl-D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2/base/Application.php-PHPStan\BetterReflection\Reflection\ReflectionClass-yii\base\Application
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-2394301f485709b39dc7486615bdb0aab32e0e38c6ab56d62f3e91b6aa89ba1b-8.3.29-6.70.0.0',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'yii\\base\\Application',
        'filename' => 'D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2/base/Application.php',
      ),
    ),
    'namespace' => 'yii\\base',
    'name' => 'yii\\base\\Application',
    'shortName' => 'Application',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 64,
    'docComment' => '/**
 * Application is the base class for all application classes.
 *
 * For more details and usage information on Application, see the [guide article on applications](guide:structure-applications).
 *
 * @property-read \\yii\\web\\AssetManager $assetManager The asset manager application component.
 * @property-read \\yii\\rbac\\ManagerInterface|null $authManager The auth manager application component or null
 * if it\'s not configured.
 * @property string $basePath The root directory of the application.
 * @property-read \\yii\\caching\\CacheInterface|null $cache The cache application component. Null if the
 * component is not enabled.
 * @property-write array $container Values given in terms of name-value pairs.
 * @property-read \\yii\\db\\Connection $db The database connection.
 * @property-read \\yii\\web\\ErrorHandler|\\yii\\console\\ErrorHandler $errorHandler The error handler application
 * component.
 * @property-read \\yii\\i18n\\Formatter $formatter The formatter application component.
 * @property-read \\yii\\i18n\\I18N $i18n The internationalization application component.
 * @property-read \\yii\\log\\Dispatcher $log The log dispatcher application component.
 * @property-read \\yii\\mail\\MailerInterface $mailer The mailer application component.
 * @property-read \\yii\\web\\Request|\\yii\\console\\Request $request The request component.
 * @property-read \\yii\\web\\Response|\\yii\\console\\Response $response The response component.
 * @property string $runtimePath The directory that stores runtime files. Defaults to the "runtime"
 * subdirectory under [[basePath]].
 * @property-read \\yii\\base\\Security $security The security application component.
 * @property string $timeZone The time zone used by this application.
 * @property-read string $uniqueId The unique ID of the module.
 * @property-read \\yii\\web\\UrlManager $urlManager The URL manager for this application.
 * @property string $vendorPath The directory that stores vendor files. Defaults to "vendor" directory under
 * [[basePath]].
 * @property-read View|\\yii\\web\\View $view The view application component that is used to render various view
 * files.
 *
 * @author Qiang Xue <qiang.xue@gmail.com>
 * @since 2.0
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 47,
    'endLine' => 677,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => 'yii\\base\\Module',
    'implementsClassNames' => 
    array (
    ),
    'traitClassNames' => 
    array (
    ),
    'immediateConstants' => 
    array (
      'EVENT_BEFORE_REQUEST' => 
      array (
        'declaringClassName' => 'yii\\base\\Application',
        'implementingClassName' => 'yii\\base\\Application',
        'name' => 'EVENT_BEFORE_REQUEST',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '\'beforeRequest\'',
          'attributes' => 
          array (
            'startLine' => 52,
            'endLine' => 52,
            'startTokenPos' => 37,
            'startFilePos' => 2601,
            'endTokenPos' => 37,
            'endFilePos' => 2615,
          ),
        ),
        'docComment' => '/**
 * @event Event an event raised before the application starts to handle a request.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 52,
        'endLine' => 52,
        'startColumn' => 5,
        'endColumn' => 56,
      ),
      'EVENT_AFTER_REQUEST' => 
      array (
        'declaringClassName' => 'yii\\base\\Application',
        'implementingClassName' => 'yii\\base\\Application',
        'name' => 'EVENT_AFTER_REQUEST',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '\'afterRequest\'',
          'attributes' => 
          array (
            'startLine' => 56,
            'endLine' => 56,
            'startTokenPos' => 50,
            'startFilePos' => 2801,
            'endTokenPos' => 50,
            'endFilePos' => 2814,
          ),
        ),
        'docComment' => '/**
 * @event Event an event raised after the application successfully handles a request (before the response is sent out).
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 56,
        'endLine' => 56,
        'startColumn' => 5,
        'endColumn' => 54,
      ),
      'STATE_BEGIN' => 
      array (
        'declaringClassName' => 'yii\\base\\Application',
        'implementingClassName' => 'yii\\base\\Application',
        'name' => 'STATE_BEGIN',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '0',
          'attributes' => 
          array (
            'startLine' => 60,
            'endLine' => 60,
            'startTokenPos' => 63,
            'startFilePos' => 2938,
            'endTokenPos' => 63,
            'endFilePos' => 2938,
          ),
        ),
        'docComment' => '/**
 * Application state used by [[state]]: application just started.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 60,
        'endLine' => 60,
        'startColumn' => 5,
        'endColumn' => 33,
      ),
      'STATE_INIT' => 
      array (
        'declaringClassName' => 'yii\\base\\Application',
        'implementingClassName' => 'yii\\base\\Application',
        'name' => 'STATE_INIT',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '1',
          'attributes' => 
          array (
            'startLine' => 64,
            'endLine' => 64,
            'startTokenPos' => 76,
            'startFilePos' => 3064,
            'endTokenPos' => 76,
            'endFilePos' => 3064,
          ),
        ),
        'docComment' => '/**
 * Application state used by [[state]]: application is initializing.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 64,
        'endLine' => 64,
        'startColumn' => 5,
        'endColumn' => 32,
      ),
      'STATE_BEFORE_REQUEST' => 
      array (
        'declaringClassName' => 'yii\\base\\Application',
        'implementingClassName' => 'yii\\base\\Application',
        'name' => 'STATE_BEFORE_REQUEST',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '2',
          'attributes' => 
          array (
            'startLine' => 68,
            'endLine' => 68,
            'startTokenPos' => 89,
            'startFilePos' => 3223,
            'endTokenPos' => 89,
            'endFilePos' => 3223,
          ),
        ),
        'docComment' => '/**
 * Application state used by [[state]]: application is triggering [[EVENT_BEFORE_REQUEST]].
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 68,
        'endLine' => 68,
        'startColumn' => 5,
        'endColumn' => 42,
      ),
      'STATE_HANDLING_REQUEST' => 
      array (
        'declaringClassName' => 'yii\\base\\Application',
        'implementingClassName' => 'yii\\base\\Application',
        'name' => 'STATE_HANDLING_REQUEST',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '3',
          'attributes' => 
          array (
            'startLine' => 72,
            'endLine' => 72,
            'startTokenPos' => 102,
            'startFilePos' => 3369,
            'endTokenPos' => 102,
            'endFilePos' => 3369,
          ),
        ),
        'docComment' => '/**
 * Application state used by [[state]]: application is handling the request.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 72,
        'endLine' => 72,
        'startColumn' => 5,
        'endColumn' => 44,
      ),
      'STATE_AFTER_REQUEST' => 
      array (
        'declaringClassName' => 'yii\\base\\Application',
        'implementingClassName' => 'yii\\base\\Application',
        'name' => 'STATE_AFTER_REQUEST',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '4',
          'attributes' => 
          array (
            'startLine' => 76,
            'endLine' => 76,
            'startTokenPos' => 115,
            'startFilePos' => 3527,
            'endTokenPos' => 115,
            'endFilePos' => 3527,
          ),
        ),
        'docComment' => '/**
 * Application state used by [[state]]: application is triggering [[EVENT_AFTER_REQUEST]]..
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 76,
        'endLine' => 76,
        'startColumn' => 5,
        'endColumn' => 41,
      ),
      'STATE_SENDING_RESPONSE' => 
      array (
        'declaringClassName' => 'yii\\base\\Application',
        'implementingClassName' => 'yii\\base\\Application',
        'name' => 'STATE_SENDING_RESPONSE',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '5',
          'attributes' => 
          array (
            'startLine' => 80,
            'endLine' => 80,
            'startTokenPos' => 128,
            'startFilePos' => 3675,
            'endTokenPos' => 128,
            'endFilePos' => 3675,
          ),
        ),
        'docComment' => '/**
 * Application state used by [[state]]: application is about to send response.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 80,
        'endLine' => 80,
        'startColumn' => 5,
        'endColumn' => 44,
      ),
      'STATE_END' => 
      array (
        'declaringClassName' => 'yii\\base\\Application',
        'implementingClassName' => 'yii\\base\\Application',
        'name' => 'STATE_END',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '6',
          'attributes' => 
          array (
            'startLine' => 84,
            'endLine' => 84,
            'startTokenPos' => 141,
            'startFilePos' => 3794,
            'endTokenPos' => 141,
            'endFilePos' => 3794,
          ),
        ),
        'docComment' => '/**
 * Application state used by [[state]]: application has ended.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 84,
        'endLine' => 84,
        'startColumn' => 5,
        'endColumn' => 31,
      ),
    ),
    'immediateProperties' => 
    array (
      'controllerNamespace' => 
      array (
        'declaringClassName' => 'yii\\base\\Application',
        'implementingClassName' => 'yii\\base\\Application',
        'name' => 'controllerNamespace',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\'app\\controllers\'',
          'attributes' => 
          array (
            'startLine' => 92,
            'endLine' => 92,
            'startTokenPos' => 152,
            'startFilePos' => 4202,
            'endTokenPos' => 152,
            'endFilePos' => 4219,
          ),
        ),
        'docComment' => '/**
 * @var string the namespace that controller classes are located in.
 * This namespace will be used to load controller classes by prepending it to the controller class name.
 * The default namespace is `app\\controllers`.
 *
 * Please refer to the [guide about class autoloading](guide:concept-autoloading.md) for more details.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 92,
        'endLine' => 92,
        'startColumn' => 5,
        'endColumn' => 53,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'name' => 
      array (
        'declaringClassName' => 'yii\\base\\Application',
        'implementingClassName' => 'yii\\base\\Application',
        'name' => 'name',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\'My Application\'',
          'attributes' => 
          array (
            'startLine' => 96,
            'endLine' => 96,
            'startTokenPos' => 163,
            'startFilePos' => 4302,
            'endTokenPos' => 163,
            'endFilePos' => 4317,
          ),
        ),
        'docComment' => '/**
 * @var string the application name.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 96,
        'endLine' => 96,
        'startColumn' => 5,
        'endColumn' => 36,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'charset' => 
      array (
        'declaringClassName' => 'yii\\base\\Application',
        'implementingClassName' => 'yii\\base\\Application',
        'name' => 'charset',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\'UTF-8\'',
          'attributes' => 
          array (
            'startLine' => 100,
            'endLine' => 100,
            'startTokenPos' => 174,
            'startFilePos' => 4429,
            'endTokenPos' => 174,
            'endFilePos' => 4435,
          ),
        ),
        'docComment' => '/**
 * @var string the charset currently used for the application.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 100,
        'endLine' => 100,
        'startColumn' => 5,
        'endColumn' => 30,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'language' => 
      array (
        'declaringClassName' => 'yii\\base\\Application',
        'implementingClassName' => 'yii\\base\\Application',
        'name' => 'language',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\'en-US\'',
          'attributes' => 
          array (
            'startLine' => 107,
            'endLine' => 107,
            'startTokenPos' => 185,
            'startFilePos' => 4787,
            'endTokenPos' => 185,
            'endFilePos' => 4793,
          ),
        ),
        'docComment' => '/**
 * @var string the language that is meant to be used for end users. It is recommended that you
 * use [IETF language tags](https://en.wikipedia.org/wiki/IETF_language_tag). For example, `en` stands
 * for English, while `en-US` stands for English (United States).
 * @see sourceLanguage
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 107,
        'endLine' => 107,
        'startColumn' => 5,
        'endColumn' => 31,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'sourceLanguage' => 
      array (
        'declaringClassName' => 'yii\\base\\Application',
        'implementingClassName' => 'yii\\base\\Application',
        'name' => 'sourceLanguage',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\'en-US\'',
          'attributes' => 
          array (
            'startLine' => 113,
            'endLine' => 113,
            'startTokenPos' => 196,
            'startFilePos' => 5027,
            'endTokenPos' => 196,
            'endFilePos' => 5033,
          ),
        ),
        'docComment' => '/**
 * @var string the language that the application is written in. This mainly refers to
 * the language that the messages and view files are written in.
 * @see language
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 113,
        'endLine' => 113,
        'startColumn' => 5,
        'endColumn' => 37,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'controller' => 
      array (
        'declaringClassName' => 'yii\\base\\Application',
        'implementingClassName' => 'yii\\base\\Application',
        'name' => 'controller',
        'modifiers' => 1,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var Controller|null the currently active controller instance
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 117,
        'endLine' => 117,
        'startColumn' => 5,
        'endColumn' => 23,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'layout' => 
      array (
        'declaringClassName' => 'yii\\base\\Application',
        'implementingClassName' => 'yii\\base\\Application',
        'name' => 'layout',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\'main\'',
          'attributes' => 
          array (
            'startLine' => 122,
            'endLine' => 122,
            'startTokenPos' => 214,
            'startFilePos' => 5350,
            'endTokenPos' => 214,
            'endFilePos' => 5355,
          ),
        ),
        'docComment' => '/**
 * @var string|bool the layout that should be applied for views in this application. Defaults to \'main\'.
 * If this is false, layout will be disabled.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 122,
        'endLine' => 122,
        'startColumn' => 5,
        'endColumn' => 28,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'requestedRoute' => 
      array (
        'declaringClassName' => 'yii\\base\\Application',
        'implementingClassName' => 'yii\\base\\Application',
        'name' => 'requestedRoute',
        'modifiers' => 1,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var string the requested route
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 126,
        'endLine' => 126,
        'startColumn' => 5,
        'endColumn' => 27,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'requestedAction' => 
      array (
        'declaringClassName' => 'yii\\base\\Application',
        'implementingClassName' => 'yii\\base\\Application',
        'name' => 'requestedAction',
        'modifiers' => 1,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var Action<covariant Controller>|null the requested Action. If null, it means the request cannot be resolved into an action.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 130,
        'endLine' => 130,
        'startColumn' => 5,
        'endColumn' => 28,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'requestedParams' => 
      array (
        'declaringClassName' => 'yii\\base\\Application',
        'implementingClassName' => 'yii\\base\\Application',
        'name' => 'requestedParams',
        'modifiers' => 1,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var array|null the parameters supplied to the requested action.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 134,
        'endLine' => 134,
        'startColumn' => 5,
        'endColumn' => 28,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'extensions' => 
      array (
        'declaringClassName' => 'yii\\base\\Application',
        'implementingClassName' => 'yii\\base\\Application',
        'name' => 'extensions',
        'modifiers' => 1,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var array|null list of installed Yii extensions. Each array element represents a single extension
 * with the following structure:
 *
 * ```
 * [
 *     \'name\' => \'extension name\',
 *     \'version\' => \'version number\',
 *     \'bootstrap\' => \'BootstrapClassName\',  // optional, may also be a configuration array
 *     \'alias\' => [
 *         \'@alias1\' => \'to/path1\',
 *         \'@alias2\' => \'to/path2\',
 *     ],
 * ]
 * ```
 *
 * The "bootstrap" class listed above will be instantiated during the application
 * [[bootstrap()|bootstrapping process]]. If the class implements [[BootstrapInterface]],
 * its [[BootstrapInterface::bootstrap()|bootstrap()]] method will be also be called.
 *
 * If not set explicitly in the application config, this property will be populated with the contents of
 * `@vendor/yiisoft/extensions.php`.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 158,
        'endLine' => 158,
        'startColumn' => 5,
        'endColumn' => 23,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'bootstrap' => 
      array (
        'declaringClassName' => 'yii\\base\\Application',
        'implementingClassName' => 'yii\\base\\Application',
        'name' => 'bootstrap',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[]',
          'attributes' => 
          array (
            'startLine' => 174,
            'endLine' => 174,
            'startTokenPos' => 253,
            'startFilePos' => 7426,
            'endTokenPos' => 254,
            'endFilePos' => 7427,
          ),
        ),
        'docComment' => '/**
 * @var array list of components that should be run during the application [[bootstrap()|bootstrapping process]].
 *
 * Each component may be specified in one of the following formats:
 *
 * - an application component ID as specified via [[components]].
 * - a module ID as specified via [[modules]].
 * - a class name.
 * - a configuration array.
 * - a Closure
 *
 * During the bootstrapping process, each component will be instantiated. If the component class
 * implements [[BootstrapInterface]], its [[BootstrapInterface::bootstrap()|bootstrap()]] method
 * will be also be called.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 174,
        'endLine' => 174,
        'startColumn' => 5,
        'endColumn' => 27,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'state' => 
      array (
        'declaringClassName' => 'yii\\base\\Application',
        'implementingClassName' => 'yii\\base\\Application',
        'name' => 'state',
        'modifiers' => 1,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var int the current application state during a request handling life cycle.
 * This property is managed by the application. Do not modify this property.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 179,
        'endLine' => 179,
        'startColumn' => 5,
        'endColumn' => 18,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'loadedModules' => 
      array (
        'declaringClassName' => 'yii\\base\\Application',
        'implementingClassName' => 'yii\\base\\Application',
        'name' => 'loadedModules',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[]',
          'attributes' => 
          array (
            'startLine' => 183,
            'endLine' => 183,
            'startTokenPos' => 272,
            'startFilePos' => 7754,
            'endTokenPos' => 273,
            'endFilePos' => 7755,
          ),
        ),
        'docComment' => '/**
 * @var array list of loaded modules indexed by their class names.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 183,
        'endLine' => 183,
        'startColumn' => 5,
        'endColumn' => 31,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      '_runtimePath' => 
      array (
        'declaringClassName' => 'yii\\base\\Application',
        'implementingClassName' => 'yii\\base\\Application',
        'name' => '_runtimePath',
        'modifiers' => 4,
        'type' => NULL,
        'default' => NULL,
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 410,
        'endLine' => 410,
        'startColumn' => 5,
        'endColumn' => 26,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      '_vendorPath' => 
      array (
        'declaringClassName' => 'yii\\base\\Application',
        'implementingClassName' => 'yii\\base\\Application',
        'name' => '_vendorPath',
        'modifiers' => 4,
        'type' => NULL,
        'default' => NULL,
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 436,
        'endLine' => 436,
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
      '__construct' => 
      array (
        'name' => '__construct',
        'parameters' => 
        array (
          'config' => 
          array (
            'name' => 'config',
            'default' => 
            array (
              'code' => '[]',
              'attributes' => 
              array (
                'startLine' => 192,
                'endLine' => 192,
                'startTokenPos' => 288,
                'startFilePos' => 8140,
                'endTokenPos' => 289,
                'endFilePos' => 8141,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 192,
            'endLine' => 192,
            'startColumn' => 33,
            'endColumn' => 44,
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
 * Constructor.
 * @param array<array-key, mixed> $config name-value pairs that will be used to initialize the object properties.
 * Note that the configuration must contain both [[id]] and [[basePath]].
 * @throws InvalidConfigException if either [[id]] or [[basePath]] configuration is missing.
 */',
        'startLine' => 192,
        'endLine' => 204,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Application',
        'implementingClassName' => 'yii\\base\\Application',
        'currentClassName' => 'yii\\base\\Application',
        'aliasName' => NULL,
      ),
      'preInit' => 
      array (
        'name' => 'preInit',
        'parameters' => 
        array (
          'config' => 
          array (
            'name' => 'config',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => true,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 214,
            'endLine' => 214,
            'startColumn' => 29,
            'endColumn' => 36,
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
 * Pre-initializes the application.
 * This method is called at the beginning of the application constructor.
 * It initializes several important application properties.
 * If you override this method, please make sure you call the parent implementation.
 * @param array $config the application configuration
 * @throws InvalidConfigException if either [[id]] or [[basePath]] configuration is missing.
 */',
        'startLine' => 214,
        'endLine' => 262,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Application',
        'implementingClassName' => 'yii\\base\\Application',
        'currentClassName' => 'yii\\base\\Application',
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
 * {@inheritdoc}
 */',
        'startLine' => 267,
        'endLine' => 271,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Application',
        'implementingClassName' => 'yii\\base\\Application',
        'currentClassName' => 'yii\\base\\Application',
        'aliasName' => NULL,
      ),
      'bootstrap' => 
      array (
        'name' => 'bootstrap',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Initializes extensions and executes bootstrap components.
 * This method is called by [[init()]] after the application has been fully configured.
 * If you override this method, make sure you also call the parent implementation.
 */',
        'startLine' => 278,
        'endLine' => 329,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Application',
        'implementingClassName' => 'yii\\base\\Application',
        'currentClassName' => 'yii\\base\\Application',
        'aliasName' => NULL,
      ),
      'registerErrorHandler' => 
      array (
        'name' => 'registerErrorHandler',
        'parameters' => 
        array (
          'config' => 
          array (
            'name' => 'config',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => true,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 335,
            'endLine' => 335,
            'startColumn' => 45,
            'endColumn' => 52,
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
 * Registers the errorHandler component as a PHP error handler.
 * @param array $config application config
 */',
        'startLine' => 335,
        'endLine' => 346,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Application',
        'implementingClassName' => 'yii\\base\\Application',
        'currentClassName' => 'yii\\base\\Application',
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
 * Since this is an application instance, it will always return an empty string.
 * @return string the unique ID of the module.
 */',
        'startLine' => 353,
        'endLine' => 356,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Application',
        'implementingClassName' => 'yii\\base\\Application',
        'currentClassName' => 'yii\\base\\Application',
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
            'startLine' => 364,
            'endLine' => 364,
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
 * Sets the root directory of the application and the @app alias.
 * This method can only be invoked at the beginning of the constructor.
 * @param string $path the root directory of the application.
 * @throws InvalidArgumentException if the directory does not exist.
 */',
        'startLine' => 364,
        'endLine' => 368,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Application',
        'implementingClassName' => 'yii\\base\\Application',
        'currentClassName' => 'yii\\base\\Application',
        'aliasName' => NULL,
      ),
      'run' => 
      array (
        'name' => 'run',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Runs the application.
 * This is the main entrance of an application.
 * @return int the exit status (0 means normal, non-zero values mean abnormal)
 */',
        'startLine' => 375,
        'endLine' => 397,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Application',
        'implementingClassName' => 'yii\\base\\Application',
        'currentClassName' => 'yii\\base\\Application',
        'aliasName' => NULL,
      ),
      'handleRequest' => 
      array (
        'name' => 'handleRequest',
        'parameters' => 
        array (
          'request' => 
          array (
            'name' => 'request',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 408,
            'endLine' => 408,
            'startColumn' => 44,
            'endColumn' => 51,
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
 * Handles the specified request.
 *
 * This method should return an instance of [[Response]] or its child class
 * which represents the handling result of the request.
 *
 * @param Request $request the request to be handled
 * @return Response the resulting response
 */',
        'startLine' => 408,
        'endLine' => 408,
        'startColumn' => 5,
        'endColumn' => 53,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 65,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Application',
        'implementingClassName' => 'yii\\base\\Application',
        'currentClassName' => 'yii\\base\\Application',
        'aliasName' => NULL,
      ),
      'getRuntimePath' => 
      array (
        'name' => 'getRuntimePath',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the directory that stores runtime files.
 * @return string the directory that stores runtime files.
 * Defaults to the "runtime" subdirectory under [[basePath]].
 */',
        'startLine' => 417,
        'endLine' => 424,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Application',
        'implementingClassName' => 'yii\\base\\Application',
        'currentClassName' => 'yii\\base\\Application',
        'aliasName' => NULL,
      ),
      'setRuntimePath' => 
      array (
        'name' => 'setRuntimePath',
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
            'startLine' => 430,
            'endLine' => 430,
            'startColumn' => 36,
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
 * Sets the directory that stores runtime files.
 * @param string $path the directory that stores runtime files.
 */',
        'startLine' => 430,
        'endLine' => 434,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Application',
        'implementingClassName' => 'yii\\base\\Application',
        'currentClassName' => 'yii\\base\\Application',
        'aliasName' => NULL,
      ),
      'getVendorPath' => 
      array (
        'name' => 'getVendorPath',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the directory that stores vendor files.
 * @return string the directory that stores vendor files.
 * Defaults to "vendor" directory under [[basePath]].
 */',
        'startLine' => 443,
        'endLine' => 450,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Application',
        'implementingClassName' => 'yii\\base\\Application',
        'currentClassName' => 'yii\\base\\Application',
        'aliasName' => NULL,
      ),
      'setVendorPath' => 
      array (
        'name' => 'setVendorPath',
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
            'startLine' => 456,
            'endLine' => 456,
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
 * Sets the directory that stores vendor files.
 * @param string $path the directory that stores vendor files.
 */',
        'startLine' => 456,
        'endLine' => 462,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Application',
        'implementingClassName' => 'yii\\base\\Application',
        'currentClassName' => 'yii\\base\\Application',
        'aliasName' => NULL,
      ),
      'getTimeZone' => 
      array (
        'name' => 'getTimeZone',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the time zone used by this application.
 * This is a simple wrapper of PHP function date_default_timezone_get().
 * If time zone is not configured in php.ini or application config,
 * it will be set to UTC by default.
 * @return string the time zone used by this application.
 * @see https://www.php.net/manual/en/function.date-default-timezone-get.php
 */',
        'startLine' => 472,
        'endLine' => 475,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Application',
        'implementingClassName' => 'yii\\base\\Application',
        'currentClassName' => 'yii\\base\\Application',
        'aliasName' => NULL,
      ),
      'setTimeZone' => 
      array (
        'name' => 'setTimeZone',
        'parameters' => 
        array (
          'value' => 
          array (
            'name' => 'value',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 484,
            'endLine' => 484,
            'startColumn' => 33,
            'endColumn' => 38,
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
 * Sets the time zone used by this application.
 * This is a simple wrapper of PHP function date_default_timezone_set().
 * Refer to the [php manual](https://www.php.net/manual/en/timezones.php) for available timezones.
 * @param string $value the time zone used by this application.
 * @see https://www.php.net/manual/en/function.date-default-timezone-set.php
 */',
        'startLine' => 484,
        'endLine' => 487,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Application',
        'implementingClassName' => 'yii\\base\\Application',
        'currentClassName' => 'yii\\base\\Application',
        'aliasName' => NULL,
      ),
      'getDb' => 
      array (
        'name' => 'getDb',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the database connection component.
 * @return \\yii\\db\\Connection the database connection.
 */',
        'startLine' => 493,
        'endLine' => 496,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Application',
        'implementingClassName' => 'yii\\base\\Application',
        'currentClassName' => 'yii\\base\\Application',
        'aliasName' => NULL,
      ),
      'getLog' => 
      array (
        'name' => 'getLog',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the log dispatcher component.
 * @return \\yii\\log\\Dispatcher the log dispatcher application component.
 */',
        'startLine' => 502,
        'endLine' => 505,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Application',
        'implementingClassName' => 'yii\\base\\Application',
        'currentClassName' => 'yii\\base\\Application',
        'aliasName' => NULL,
      ),
      'getErrorHandler' => 
      array (
        'name' => 'getErrorHandler',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the error handler component.
 * @return \\yii\\web\\ErrorHandler|\\yii\\console\\ErrorHandler the error handler application component.
 */',
        'startLine' => 511,
        'endLine' => 514,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Application',
        'implementingClassName' => 'yii\\base\\Application',
        'currentClassName' => 'yii\\base\\Application',
        'aliasName' => NULL,
      ),
      'getCache' => 
      array (
        'name' => 'getCache',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the cache component.
 * @return \\yii\\caching\\CacheInterface|null the cache application component. Null if the component is not enabled.
 */',
        'startLine' => 520,
        'endLine' => 523,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Application',
        'implementingClassName' => 'yii\\base\\Application',
        'currentClassName' => 'yii\\base\\Application',
        'aliasName' => NULL,
      ),
      'getFormatter' => 
      array (
        'name' => 'getFormatter',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the formatter component.
 * @return \\yii\\i18n\\Formatter the formatter application component.
 */',
        'startLine' => 529,
        'endLine' => 532,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Application',
        'implementingClassName' => 'yii\\base\\Application',
        'currentClassName' => 'yii\\base\\Application',
        'aliasName' => NULL,
      ),
      'getRequest' => 
      array (
        'name' => 'getRequest',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the request component.
 * @return \\yii\\web\\Request|\\yii\\console\\Request the request component.
 */',
        'startLine' => 538,
        'endLine' => 541,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Application',
        'implementingClassName' => 'yii\\base\\Application',
        'currentClassName' => 'yii\\base\\Application',
        'aliasName' => NULL,
      ),
      'getResponse' => 
      array (
        'name' => 'getResponse',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the response component.
 * @return \\yii\\web\\Response|\\yii\\console\\Response the response component.
 */',
        'startLine' => 547,
        'endLine' => 550,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Application',
        'implementingClassName' => 'yii\\base\\Application',
        'currentClassName' => 'yii\\base\\Application',
        'aliasName' => NULL,
      ),
      'getView' => 
      array (
        'name' => 'getView',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the view object.
 * @return View|\\yii\\web\\View the view application component that is used to render various view files.
 */',
        'startLine' => 556,
        'endLine' => 559,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Application',
        'implementingClassName' => 'yii\\base\\Application',
        'currentClassName' => 'yii\\base\\Application',
        'aliasName' => NULL,
      ),
      'getUrlManager' => 
      array (
        'name' => 'getUrlManager',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the URL manager for this application.
 * @return \\yii\\web\\UrlManager the URL manager for this application.
 */',
        'startLine' => 565,
        'endLine' => 568,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Application',
        'implementingClassName' => 'yii\\base\\Application',
        'currentClassName' => 'yii\\base\\Application',
        'aliasName' => NULL,
      ),
      'getI18n' => 
      array (
        'name' => 'getI18n',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the internationalization (i18n) component.
 * @return \\yii\\i18n\\I18N the internationalization application component.
 */',
        'startLine' => 574,
        'endLine' => 577,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Application',
        'implementingClassName' => 'yii\\base\\Application',
        'currentClassName' => 'yii\\base\\Application',
        'aliasName' => NULL,
      ),
      'getMailer' => 
      array (
        'name' => 'getMailer',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the mailer component.
 * @return \\yii\\mail\\MailerInterface the mailer application component.
 * @throws InvalidConfigException If this component is not configured.
 */',
        'startLine' => 584,
        'endLine' => 587,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Application',
        'implementingClassName' => 'yii\\base\\Application',
        'currentClassName' => 'yii\\base\\Application',
        'aliasName' => NULL,
      ),
      'getAuthManager' => 
      array (
        'name' => 'getAuthManager',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the auth manager for this application.
 * @return \\yii\\rbac\\ManagerInterface|null the auth manager application component or null if it\'s not configured.
 */',
        'startLine' => 593,
        'endLine' => 596,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Application',
        'implementingClassName' => 'yii\\base\\Application',
        'currentClassName' => 'yii\\base\\Application',
        'aliasName' => NULL,
      ),
      'getAssetManager' => 
      array (
        'name' => 'getAssetManager',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the asset manager.
 * @return \\yii\\web\\AssetManager the asset manager application component.
 */',
        'startLine' => 602,
        'endLine' => 605,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Application',
        'implementingClassName' => 'yii\\base\\Application',
        'currentClassName' => 'yii\\base\\Application',
        'aliasName' => NULL,
      ),
      'getSecurity' => 
      array (
        'name' => 'getSecurity',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the security component.
 * @return \\yii\\base\\Security the security application component.
 */',
        'startLine' => 611,
        'endLine' => 614,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Application',
        'implementingClassName' => 'yii\\base\\Application',
        'currentClassName' => 'yii\\base\\Application',
        'aliasName' => NULL,
      ),
      'coreComponents' => 
      array (
        'name' => 'coreComponents',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the configuration of core application components.
 * @return array
 * @see set()
 */',
        'startLine' => 621,
        'endLine' => 637,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Application',
        'implementingClassName' => 'yii\\base\\Application',
        'currentClassName' => 'yii\\base\\Application',
        'aliasName' => NULL,
      ),
      'end' => 
      array (
        'name' => 'end',
        'parameters' => 
        array (
          'status' => 
          array (
            'name' => 'status',
            'default' => 
            array (
              'code' => '0',
              'attributes' => 
              array (
                'startLine' => 647,
                'endLine' => 647,
                'startTokenPos' => 2411,
                'startFilePos' => 23572,
                'endTokenPos' => 2411,
                'endFilePos' => 23572,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 647,
            'endLine' => 647,
            'startColumn' => 25,
            'endColumn' => 35,
            'parameterIndex' => 0,
            'isOptional' => true,
          ),
          'response' => 
          array (
            'name' => 'response',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 647,
                'endLine' => 647,
                'startTokenPos' => 2418,
                'startFilePos' => 23587,
                'endTokenPos' => 2418,
                'endFilePos' => 23590,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 647,
            'endLine' => 647,
            'startColumn' => 38,
            'endColumn' => 53,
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
 * Terminates the application.
 * This method replaces the `exit()` function by ensuring the application life cycle is completed
 * before terminating the application.
 * @param int $status the exit status (value 0 means normal exit while other values mean abnormal exit).
 * @param Response|null $response the response to be sent. If not set, the default application [[response]] component will be used.
 * @throws ExitException if the application is in testing mode
 */',
        'startLine' => 647,
        'endLine' => 665,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Application',
        'implementingClassName' => 'yii\\base\\Application',
        'currentClassName' => 'yii\\base\\Application',
        'aliasName' => NULL,
      ),
      'setContainer' => 
      array (
        'name' => 'setContainer',
        'parameters' => 
        array (
          'config' => 
          array (
            'name' => 'config',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 673,
            'endLine' => 673,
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
 * Configures [[Yii::$container]] with the $config.
 *
 * @param array $config values given in terms of name-value pairs
 * @since 2.0.11
 */',
        'startLine' => 673,
        'endLine' => 676,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Application',
        'implementingClassName' => 'yii\\base\\Application',
        'currentClassName' => 'yii\\base\\Application',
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