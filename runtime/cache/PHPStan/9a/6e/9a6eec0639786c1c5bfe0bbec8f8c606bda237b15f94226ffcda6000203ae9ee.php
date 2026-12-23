<?php declare(strict_types = 1);

// osfsl-D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2/base/Controller.php-PHPStan\BetterReflection\Reflection\ReflectionClass-yii\base\Controller
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-2f3a794f697c748f934a6da69728b165b4cdd15d89c3fc3314ac626adcb5cd72-8.3.29-6.70.0.0',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'yii\\base\\Controller',
        'filename' => 'D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2/base/Controller.php',
      ),
    ),
    'namespace' => 'yii\\base',
    'name' => 'yii\\base\\Controller',
    'shortName' => 'Controller',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => '/**
 * Controller is the base class for classes containing controller logic.
 *
 * For more details and usage information on Controller, see the [guide article on controllers](guide:structure-controllers).
 *
 * @property-read Module[] $modules All ancestor modules that this controller is located within.
 * @property-read string $route The route (module ID, controller ID and action ID) of the current request.
 * @property-read string $uniqueId The controller ID that is prefixed with the module ID (if any).
 * @property View|\\yii\\web\\View $view The view object that can be used to render views or view files.
 * @property string $viewPath The directory containing the view files for this controller.
 *
 * @author Qiang Xue <qiang.xue@gmail.com>
 * @since 2.0
 *
 * @template T of Module = Module
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 30,
    'endLine' => 597,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => 'yii\\base\\Component',
    'implementsClassNames' => 
    array (
      0 => 'yii\\base\\ViewContextInterface',
    ),
    'traitClassNames' => 
    array (
    ),
    'immediateConstants' => 
    array (
      'EVENT_BEFORE_ACTION' => 
      array (
        'declaringClassName' => 'yii\\base\\Controller',
        'implementingClassName' => 'yii\\base\\Controller',
        'name' => 'EVENT_BEFORE_ACTION',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '\'beforeAction\'',
          'attributes' => 
          array (
            'startLine' => 36,
            'endLine' => 36,
            'startTokenPos' => 49,
            'startFilePos' => 1382,
            'endTokenPos' => 49,
            'endFilePos' => 1395,
          ),
        ),
        'docComment' => '/**
 * @event ActionEvent an event raised right before executing a controller action.
 * You may set [[ActionEvent::isValid]] to be false to cancel the action execution.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 36,
        'endLine' => 36,
        'startColumn' => 5,
        'endColumn' => 54,
      ),
      'EVENT_AFTER_ACTION' => 
      array (
        'declaringClassName' => 'yii\\base\\Controller',
        'implementingClassName' => 'yii\\base\\Controller',
        'name' => 'EVENT_AFTER_ACTION',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '\'afterAction\'',
          'attributes' => 
          array (
            'startLine' => 40,
            'endLine' => 40,
            'startTokenPos' => 62,
            'startFilePos' => 1541,
            'endTokenPos' => 62,
            'endFilePos' => 1553,
          ),
        ),
        'docComment' => '/**
 * @event ActionEvent an event raised right after executing a controller action.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 40,
        'endLine' => 40,
        'startColumn' => 5,
        'endColumn' => 52,
      ),
    ),
    'immediateProperties' => 
    array (
      'id' => 
      array (
        'declaringClassName' => 'yii\\base\\Controller',
        'implementingClassName' => 'yii\\base\\Controller',
        'name' => 'id',
        'modifiers' => 1,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var string the ID of this controller.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 44,
        'endLine' => 44,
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
        'declaringClassName' => 'yii\\base\\Controller',
        'implementingClassName' => 'yii\\base\\Controller',
        'name' => 'module',
        'modifiers' => 1,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var T the module that this controller belongs to.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 48,
        'endLine' => 48,
        'startColumn' => 5,
        'endColumn' => 19,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'defaultAction' => 
      array (
        'declaringClassName' => 'yii\\base\\Controller',
        'implementingClassName' => 'yii\\base\\Controller',
        'name' => 'defaultAction',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\'index\'',
          'attributes' => 
          array (
            'startLine' => 53,
            'endLine' => 53,
            'startTokenPos' => 87,
            'startFilePos' => 1918,
            'endTokenPos' => 87,
            'endFilePos' => 1924,
          ),
        ),
        'docComment' => '/**
 * @var string the ID of the action that is used when the action ID is not specified
 * in the request. Defaults to \'index\'.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 53,
        'endLine' => 53,
        'startColumn' => 5,
        'endColumn' => 36,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'layout' => 
      array (
        'declaringClassName' => 'yii\\base\\Controller',
        'implementingClassName' => 'yii\\base\\Controller',
        'name' => 'layout',
        'modifiers' => 1,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var string|null|false the name of the layout to be applied to this controller\'s views.
 * This property mainly affects the behavior of [[render()]].
 * Defaults to null, meaning the actual layout value should inherit that from [[module]]\'s layout value.
 * If false, no layout will be applied.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 60,
        'endLine' => 60,
        'startColumn' => 5,
        'endColumn' => 19,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'action' => 
      array (
        'declaringClassName' => 'yii\\base\\Controller',
        'implementingClassName' => 'yii\\base\\Controller',
        'name' => 'action',
        'modifiers' => 1,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var Action<covariant static>|null the action that is currently being executed. This property will be set
 * by [[run()]] when it is called by [[Application]] to run an action.
 *
 * @phpstan-var Action<covariant static>|null
 * @psalm-var Action<self>|null
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 68,
        'endLine' => 68,
        'startColumn' => 5,
        'endColumn' => 19,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'request' => 
      array (
        'declaringClassName' => 'yii\\base\\Controller',
        'implementingClassName' => 'yii\\base\\Controller',
        'name' => 'request',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\'request\'',
          'attributes' => 
          array (
            'startLine' => 73,
            'endLine' => 73,
            'startTokenPos' => 112,
            'startFilePos' => 2719,
            'endTokenPos' => 112,
            'endFilePos' => 2727,
          ),
        ),
        'docComment' => '/**
 * @var Request|array|string The request.
 * @since 2.0.36
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 73,
        'endLine' => 73,
        'startColumn' => 5,
        'endColumn' => 32,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'response' => 
      array (
        'declaringClassName' => 'yii\\base\\Controller',
        'implementingClassName' => 'yii\\base\\Controller',
        'name' => 'response',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\'response\'',
          'attributes' => 
          array (
            'startLine' => 78,
            'endLine' => 78,
            'startTokenPos' => 123,
            'startFilePos' => 2843,
            'endTokenPos' => 123,
            'endFilePos' => 2852,
          ),
        ),
        'docComment' => '/**
 * @var Response|array|string The response.
 * @since 2.0.36
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 78,
        'endLine' => 78,
        'startColumn' => 5,
        'endColumn' => 34,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      '_view' => 
      array (
        'declaringClassName' => 'yii\\base\\Controller',
        'implementingClassName' => 'yii\\base\\Controller',
        'name' => '_view',
        'modifiers' => 4,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var View|null the view object that can be used to render views or view files.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 83,
        'endLine' => 83,
        'startColumn' => 5,
        'endColumn' => 19,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      '_viewPath' => 
      array (
        'declaringClassName' => 'yii\\base\\Controller',
        'implementingClassName' => 'yii\\base\\Controller',
        'name' => '_viewPath',
        'modifiers' => 4,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var string|null the root directory that contains view files for this controller.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 87,
        'endLine' => 87,
        'startColumn' => 5,
        'endColumn' => 23,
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
            'startLine' => 95,
            'endLine' => 95,
            'startColumn' => 33,
            'endColumn' => 35,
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
            'startLine' => 95,
            'endLine' => 95,
            'startColumn' => 38,
            'endColumn' => 44,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
          'config' => 
          array (
            'name' => 'config',
            'default' => 
            array (
              'code' => '[]',
              'attributes' => 
              array (
                'startLine' => 95,
                'endLine' => 95,
                'startTokenPos' => 158,
                'startFilePos' => 3433,
                'endTokenPos' => 159,
                'endFilePos' => 3434,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 95,
            'endLine' => 95,
            'startColumn' => 47,
            'endColumn' => 58,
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
 * @param string $id the ID of this controller.
 * @param T $module the module that this controller belongs to.
 * @param array<string, mixed> $config name-value pairs that will be used to initialize the object properties.
 */',
        'startLine' => 95,
        'endLine' => 100,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Controller',
        'implementingClassName' => 'yii\\base\\Controller',
        'currentClassName' => 'yii\\base\\Controller',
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
 * @since 2.0.36
 */',
        'startLine' => 106,
        'endLine' => 111,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Controller',
        'implementingClassName' => 'yii\\base\\Controller',
        'currentClassName' => 'yii\\base\\Controller',
        'aliasName' => NULL,
      ),
      'actions' => 
      array (
        'name' => 'actions',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Declares external actions for the controller.
 *
 * This method is meant to be overwritten to declare external actions for the controller.
 * It should return an array, with array keys being action IDs, and array values the corresponding
 * action class names or action configuration arrays. For example,
 *
 * ```
 * return [
 *     \'action1\' => \'app\\components\\Action1\',
 *     \'action2\' => [
 *         \'class\' => \'app\\components\\Action2\',
 *         \'property1\' => \'value1\',
 *         \'property2\' => \'value2\',
 *     ],
 * ];
 * ```
 *
 * [[\\Yii::createObject()]] will be used later to create the requested action
 * using the configuration provided here.
 * @return array<array-key, class-string|array{class: class-string, ...}>
 */',
        'startLine' => 135,
        'endLine' => 138,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Controller',
        'implementingClassName' => 'yii\\base\\Controller',
        'currentClassName' => 'yii\\base\\Controller',
        'aliasName' => NULL,
      ),
      'runAction' => 
      array (
        'name' => 'runAction',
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
            'startLine' => 149,
            'endLine' => 149,
            'startColumn' => 31,
            'endColumn' => 33,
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
                'startLine' => 149,
                'endLine' => 149,
                'startTokenPos' => 294,
                'startFilePos' => 5363,
                'endTokenPos' => 295,
                'endFilePos' => 5364,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 149,
            'endLine' => 149,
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
 * Runs an action within this controller with the specified action ID and parameters.
 * If the action ID is empty, the method will use [[defaultAction]].
 * @param string $id the ID of the action to be executed.
 * @param array<array-key, mixed> $params the parameters (name-value pairs) to be passed to the action.
 * @return mixed the result of the action.
 * @throws InvalidRouteException if the requested action ID cannot be resolved into an action successfully.
 * @see createAction()
 */',
        'startLine' => 149,
        'endLine' => 198,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Controller',
        'implementingClassName' => 'yii\\base\\Controller',
        'currentClassName' => 'yii\\base\\Controller',
        'aliasName' => NULL,
      ),
      'run' => 
      array (
        'name' => 'run',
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
            'startLine' => 210,
            'endLine' => 210,
            'startColumn' => 25,
            'endColumn' => 30,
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
                'startLine' => 210,
                'endLine' => 210,
                'startTokenPos' => 626,
                'startFilePos' => 7512,
                'endTokenPos' => 627,
                'endFilePos' => 7513,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 210,
            'endLine' => 210,
            'startColumn' => 33,
            'endColumn' => 44,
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
 * Runs a request specified in terms of a route.
 * The route can be either an ID of an action within this controller or a complete route consisting
 * of module IDs, controller ID and action ID. If the route starts with a slash \'/\', the parsing of
 * the route will start from the application; otherwise, it will start from the parent module of this controller.
 * @param string $route the route to be handled, e.g., \'view\', \'comment/view\', \'/admin/comment/view\'.
 * @param array<array-key, mixed> $params the parameters to be passed to the action.
 * @return mixed the result of the action.
 * @see runAction()
 */',
        'startLine' => 210,
        'endLine' => 220,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Controller',
        'implementingClassName' => 'yii\\base\\Controller',
        'currentClassName' => 'yii\\base\\Controller',
        'aliasName' => NULL,
      ),
      'bindActionParams' => 
      array (
        'name' => 'bindActionParams',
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
            'startLine' => 232,
            'endLine' => 232,
            'startColumn' => 38,
            'endColumn' => 44,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'params' => 
          array (
            'name' => 'params',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 232,
            'endLine' => 232,
            'startColumn' => 47,
            'endColumn' => 53,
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
 * Binds the parameters to the action.
 * This method is invoked by [[Action]] when it begins to run with the given parameters.
 * @param Action<static> $action the action to be bound with parameters.
 * @param array<array-key, mixed> $params the parameters to be bound to the action.
 * @return mixed[] the valid parameters that the action can run with.
 *
 * @phpstan-param Action<static> $action
 * @psalm-param Action<self> $action
 */',
        'startLine' => 232,
        'endLine' => 235,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Controller',
        'implementingClassName' => 'yii\\base\\Controller',
        'currentClassName' => 'yii\\base\\Controller',
        'aliasName' => NULL,
      ),
      'createAction' => 
      array (
        'name' => 'createAction',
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
            'startLine' => 250,
            'endLine' => 250,
            'startColumn' => 34,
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
 * Creates an action based on the given action ID.
 * The method first checks if the action ID has been declared in [[actions()]]. If so,
 * it will use the configuration declared there to create the action object.
 * If not, it will look for a controller method whose name is in the format of `actionXyz`
 * where `xyz` is the action ID. If found, an [[InlineAction]] representing that
 * method will be created and returned.
 * @param string $id the action ID.
 * @return Action<covariant static>|null the newly created action instance. Null if the ID doesn\'t resolve into any action.
 *
 * @phpstan-return Action<covariant static>|null
 * @psalm-return Action<self>|null
 */',
        'startLine' => 250,
        'endLine' => 272,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Controller',
        'implementingClassName' => 'yii\\base\\Controller',
        'currentClassName' => 'yii\\base\\Controller',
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
            'startLine' => 307,
            'endLine' => 307,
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
 * This method is invoked right before an action is executed.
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
 *     // your custom code here, if you want the code to run before action filters,
 *     // which are triggered on the [[EVENT_BEFORE_ACTION]] event, e.g. PageCache or AccessControl
 *
 *     if (!parent::beforeAction($action)) {
 *         return false;
 *     }
 *
 *     // other custom code here
 *
 *     return true; // or false to not run the action
 * }
 * ```
 *
 * @param Action<static> $action the action to be executed.
 * @return bool whether the action should continue to run.
 *
 * @phpstan-param Action<static> $action
 * @psalm-param Action<self> $action
 */',
        'startLine' => 307,
        'endLine' => 312,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Controller',
        'implementingClassName' => 'yii\\base\\Controller',
        'currentClassName' => 'yii\\base\\Controller',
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
            'startLine' => 338,
            'endLine' => 338,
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
            'startLine' => 338,
            'endLine' => 338,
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
 * This method is invoked right after an action is executed.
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
 * @param Action<static> $action the action just executed.
 * @param mixed $result the action return result.
 * @return mixed the processed action result.
 *
 * @phpstan-param Action<static> $action
 * @psalm-param Action<self> $action
 */',
        'startLine' => 338,
        'endLine' => 344,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Controller',
        'implementingClassName' => 'yii\\base\\Controller',
        'currentClassName' => 'yii\\base\\Controller',
        'aliasName' => NULL,
      ),
      'getModules' => 
      array (
        'name' => 'getModules',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns all ancestor modules of this controller.
 * The first module in the array is the outermost one (i.e., the application instance),
 * while the last is the innermost one.
 * @return Module[] all ancestor modules that this controller is located within.
 */',
        'startLine' => 352,
        'endLine' => 362,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Controller',
        'implementingClassName' => 'yii\\base\\Controller',
        'currentClassName' => 'yii\\base\\Controller',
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
 * Returns the unique ID of the controller.
 * @return string the controller ID that is prefixed with the module ID (if any).
 */',
        'startLine' => 368,
        'endLine' => 371,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Controller',
        'implementingClassName' => 'yii\\base\\Controller',
        'currentClassName' => 'yii\\base\\Controller',
        'aliasName' => NULL,
      ),
      'getRoute' => 
      array (
        'name' => 'getRoute',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the route of the current request.
 * @return string the route (module ID, controller ID and action ID) of the current request.
 */',
        'startLine' => 377,
        'endLine' => 380,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Controller',
        'implementingClassName' => 'yii\\base\\Controller',
        'currentClassName' => 'yii\\base\\Controller',
        'aliasName' => NULL,
      ),
      'render' => 
      array (
        'name' => 'render',
        'parameters' => 
        array (
          'view' => 
          array (
            'name' => 'view',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 421,
            'endLine' => 421,
            'startColumn' => 28,
            'endColumn' => 32,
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
                'startLine' => 421,
                'endLine' => 421,
                'startTokenPos' => 1250,
                'startFilePos' => 16444,
                'endTokenPos' => 1251,
                'endFilePos' => 16445,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 421,
            'endLine' => 421,
            'startColumn' => 35,
            'endColumn' => 46,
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
 * Renders a view and applies layout if available.
 *
 * The view to be rendered can be specified in one of the following formats:
 *
 * - [path alias](guide:concept-aliases) (e.g. "@app/views/site/index");
 * - absolute path within application (e.g. "//site/index"): the view name starts with double slashes.
 *   The actual view file will be looked for under the [[Application::viewPath|view path]] of the application.
 * - absolute path within module (e.g. "/site/index"): the view name starts with a single slash.
 *   The actual view file will be looked for under the [[Module::viewPath|view path]] of [[module]].
 * - relative path (e.g. "index"): the actual view file will be looked for under [[viewPath]].
 *
 * To determine which layout should be applied, the following two steps are conducted:
 *
 * 1. In the first step, it determines the layout name and the context module:
 *
 * - If [[layout]] is specified as a string, use it as the layout name and [[module]] as the context module;
 * - If [[layout]] is null, search through all ancestor modules of this controller and find the first
 *   module whose [[Module::layout|layout]] is not null. The layout and the corresponding module
 *   are used as the layout name and the context module, respectively. If such a module is not found
 *   or the corresponding layout is not a string, it will return false, meaning no applicable layout.
 *
 * 2. In the second step, it determines the actual layout file according to the previously found layout name
 *    and context module. The layout name can be:
 *
 * - a [path alias](guide:concept-aliases) (e.g. "@app/views/layouts/main");
 * - an absolute path (e.g. "/main"): the layout name starts with a slash. The actual layout file will be
 *   looked for under the [[Application::layoutPath|layout path]] of the application;
 * - a relative path (e.g. "main"): the actual layout file will be looked for under the
 *   [[Module::layoutPath|layout path]] of the context module.
 *
 * If the layout name does not contain a file extension, it will use the default one `.php`.
 *
 * @param string $view the view name.
 * @param array<string, mixed> $params the parameters (name-value pairs) that should be made available in the view.
 * These parameters will not be available in the layout.
 * @return string the rendering result.
 * @throws InvalidArgumentException if the view file or the layout file does not exist.
 */',
        'startLine' => 421,
        'endLine' => 425,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Controller',
        'implementingClassName' => 'yii\\base\\Controller',
        'currentClassName' => 'yii\\base\\Controller',
        'aliasName' => NULL,
      ),
      'renderContent' => 
      array (
        'name' => 'renderContent',
        'parameters' => 
        array (
          'content' => 
          array (
            'name' => 'content',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 434,
            'endLine' => 434,
            'startColumn' => 35,
            'endColumn' => 42,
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
 * Renders a static string by applying a layout.
 * @param string $content the static string being rendered
 * @return string the rendering result of the layout with the given static string as the `$content` variable.
 * If the layout is disabled, the string will be returned back.
 * @since 2.0.1
 */',
        'startLine' => 434,
        'endLine' => 442,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Controller',
        'implementingClassName' => 'yii\\base\\Controller',
        'currentClassName' => 'yii\\base\\Controller',
        'aliasName' => NULL,
      ),
      'renderPartial' => 
      array (
        'name' => 'renderPartial',
        'parameters' => 
        array (
          'view' => 
          array (
            'name' => 'view',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 452,
            'endLine' => 452,
            'startColumn' => 35,
            'endColumn' => 39,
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
                'startLine' => 452,
                'endLine' => 452,
                'startTokenPos' => 1381,
                'startFilePos' => 17764,
                'endTokenPos' => 1382,
                'endFilePos' => 17765,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 452,
            'endLine' => 452,
            'startColumn' => 42,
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
 * Renders a view without applying layout.
 * This method differs from [[render()]] in that it does not apply any layout.
 * @param string $view the view name. Please refer to [[render()]] on how to specify a view name.
 * @param array<string, mixed> $params the parameters (name-value pairs) that should be made available in the view.
 * @return string the rendering result.
 * @throws InvalidArgumentException if the view file does not exist.
 */',
        'startLine' => 452,
        'endLine' => 455,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Controller',
        'implementingClassName' => 'yii\\base\\Controller',
        'currentClassName' => 'yii\\base\\Controller',
        'aliasName' => NULL,
      ),
      'renderFile' => 
      array (
        'name' => 'renderFile',
        'parameters' => 
        array (
          'file' => 
          array (
            'name' => 'file',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 464,
            'endLine' => 464,
            'startColumn' => 32,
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
                'startLine' => 464,
                'endLine' => 464,
                'startTokenPos' => 1424,
                'startFilePos' => 18316,
                'endTokenPos' => 1425,
                'endFilePos' => 18317,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 464,
            'endLine' => 464,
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
 * Renders a view file.
 * @param string $file the view file to be rendered. This can be either a file path or a [path alias](guide:concept-aliases).
 * @param array<string, mixed> $params the parameters (name-value pairs) that should be made available in the view.
 * @return string the rendering result.
 * @throws InvalidArgumentException if the view file does not exist.
 */',
        'startLine' => 464,
        'endLine' => 467,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Controller',
        'implementingClassName' => 'yii\\base\\Controller',
        'currentClassName' => 'yii\\base\\Controller',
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
 * Returns the view object that can be used to render views or view files.
 * The [[render()]], [[renderPartial()]] and [[renderFile()]] methods will use
 * this view object to implement the actual view rendering.
 * If not set, it will default to the "view" application component.
 * @return View|\\yii\\web\\View the view object that can be used to render views or view files.
 */',
        'startLine' => 476,
        'endLine' => 483,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Controller',
        'implementingClassName' => 'yii\\base\\Controller',
        'currentClassName' => 'yii\\base\\Controller',
        'aliasName' => NULL,
      ),
      'setView' => 
      array (
        'name' => 'setView',
        'parameters' => 
        array (
          'view' => 
          array (
            'name' => 'view',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 489,
            'endLine' => 489,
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
 * Sets the view object to be used by this controller.
 * @param View|\\yii\\web\\View $view the view object that can be used to render views or view files.
 */',
        'startLine' => 489,
        'endLine' => 492,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Controller',
        'implementingClassName' => 'yii\\base\\Controller',
        'currentClassName' => 'yii\\base\\Controller',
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
 * Returns the directory containing view files for this controller.
 * The default implementation returns the directory named as controller [[id]] under the [[module]]\'s
 * [[viewPath]] directory.
 * @return string the directory containing the view files for this controller.
 */',
        'startLine' => 500,
        'endLine' => 507,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Controller',
        'implementingClassName' => 'yii\\base\\Controller',
        'currentClassName' => 'yii\\base\\Controller',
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
            'startLine' => 515,
            'endLine' => 515,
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
 * @throws InvalidArgumentException if the directory is invalid
 * @since 2.0.7
 */',
        'startLine' => 515,
        'endLine' => 518,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Controller',
        'implementingClassName' => 'yii\\base\\Controller',
        'currentClassName' => 'yii\\base\\Controller',
        'aliasName' => NULL,
      ),
      'findLayoutFile' => 
      array (
        'name' => 'findLayoutFile',
        'parameters' => 
        array (
          'view' => 
          array (
            'name' => 'view',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 527,
            'endLine' => 527,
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
 * Finds the applicable layout file.
 * @param View $view the view object to render the layout file.
 * @return string|bool the layout file path, or false if layout is not needed.
 * Please refer to [[render()]] on how to specify this parameter.
 * @throws InvalidArgumentException if an invalid path alias is used to specify the layout.
 */',
        'startLine' => 527,
        'endLine' => 563,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Controller',
        'implementingClassName' => 'yii\\base\\Controller',
        'currentClassName' => 'yii\\base\\Controller',
        'aliasName' => NULL,
      ),
      'bindInjectedParams' => 
      array (
        'name' => 'bindInjectedParams',
        'parameters' => 
        array (
          'type' => 
          array (
            'name' => 'type',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'ReflectionNamedType',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 577,
            'endLine' => 577,
            'startColumn' => 49,
            'endColumn' => 74,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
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
            'startLine' => 577,
            'endLine' => 577,
            'startColumn' => 77,
            'endColumn' => 81,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
          'args' => 
          array (
            'name' => 'args',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => true,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 577,
            'endLine' => 577,
            'startColumn' => 84,
            'endColumn' => 89,
            'parameterIndex' => 2,
            'isOptional' => false,
          ),
          'requestedParams' => 
          array (
            'name' => 'requestedParams',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => true,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 577,
            'endLine' => 577,
            'startColumn' => 92,
            'endColumn' => 108,
            'parameterIndex' => 3,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Fills parameters based on types and names in action method signature.
 * @param \\ReflectionNamedType $type The reflected type of the action parameter.
 * @param string $name The name of the parameter.
 * @param array &$args The array of arguments for the action, this function may append items to it.
 * @param array &$requestedParams The array with requested params, this function may write specific keys to it.
 * @throws ErrorException when we cannot load a required service.
 * @throws InvalidConfigException Thrown when there is an error in the DI configuration.
 * @throws NotInstantiableException Thrown when a definition cannot be resolved to a concrete class
 * (for example an interface type hint) without a proper definition in the container.
 * @since 2.0.36
 */',
        'startLine' => 577,
        'endLine' => 596,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 34,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Controller',
        'implementingClassName' => 'yii\\base\\Controller',
        'currentClassName' => 'yii\\base\\Controller',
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