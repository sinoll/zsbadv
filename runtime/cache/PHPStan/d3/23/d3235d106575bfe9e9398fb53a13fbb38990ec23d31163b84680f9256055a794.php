<?php declare(strict_types = 1);

// osfsl-D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2/base/ErrorHandler.php-PHPStan\BetterReflection\Reflection\ReflectionClass-yii\base\ErrorHandler
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6f1b9db16790f762f80efcbb6ade25d473fb3893711710c0b221caf51360fe16-8.3.29-6.70.0.0',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'yii\\base\\ErrorHandler',
        'filename' => 'D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2/base/ErrorHandler.php',
      ),
    ),
    'namespace' => 'yii\\base',
    'name' => 'yii\\base\\ErrorHandler',
    'shortName' => 'ErrorHandler',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 64,
    'docComment' => '/**
 * ErrorHandler handles uncaught PHP errors and exceptions.
 *
 * ErrorHandler is configured as an application component in [[\\yii\\base\\Application]] by default.
 * You can access that instance via `Yii::$app->errorHandler`.
 *
 * For more details and usage information on ErrorHandler, see the [guide article on handling errors](guide:runtime-handling-errors).
 *
 * @author Qiang Xue <qiang.xue@gmail.com>
 * @author Alexander Makarov <sam@rmcreative.ru>
 * @author Carsten Brandt <mail@cebe.cc>
 * @since 2.0
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 27,
    'endLine' => 437,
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
      'EVENT_SHUTDOWN' => 
      array (
        'declaringClassName' => 'yii\\base\\ErrorHandler',
        'implementingClassName' => 'yii\\base\\ErrorHandler',
        'name' => 'EVENT_SHUTDOWN',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '\'shutdown\'',
          'attributes' => 
          array (
            'startLine' => 33,
            'endLine' => 33,
            'startTokenPos' => 47,
            'startFilePos' => 1033,
            'endTokenPos' => 47,
            'endFilePos' => 1042,
          ),
        ),
        'docComment' => '/**
 * @event Event an event that is triggered when the handler is called by shutdown function via [[handleFatalError()]].
 * @since 2.0.46
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 33,
        'endLine' => 33,
        'startColumn' => 5,
        'endColumn' => 45,
      ),
    ),
    'immediateProperties' => 
    array (
      'discardExistingOutput' => 
      array (
        'declaringClassName' => 'yii\\base\\ErrorHandler',
        'implementingClassName' => 'yii\\base\\ErrorHandler',
        'name' => 'discardExistingOutput',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => 'true',
          'attributes' => 
          array (
            'startLine' => 37,
            'endLine' => 37,
            'startTokenPos' => 58,
            'startFilePos' => 1202,
            'endTokenPos' => 58,
            'endFilePos' => 1205,
          ),
        ),
        'docComment' => '/**
 * @var bool whether to discard any existing page output before error display. Defaults to true.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 37,
        'endLine' => 37,
        'startColumn' => 5,
        'endColumn' => 41,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'memoryReserveSize' => 
      array (
        'declaringClassName' => 'yii\\base\\ErrorHandler',
        'implementingClassName' => 'yii\\base\\ErrorHandler',
        'name' => 'memoryReserveSize',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '262144',
          'attributes' => 
          array (
            'startLine' => 44,
            'endLine' => 44,
            'startTokenPos' => 69,
            'startFilePos' => 1577,
            'endTokenPos' => 69,
            'endFilePos' => 1582,
          ),
        ),
        'docComment' => '/**
 * @var int the size of the reserved memory. A portion of memory is pre-allocated so that
 * when an out-of-memory issue occurs, the error handler is able to handle the error with
 * the help of this reserved memory. If you set this value to be 0, no memory will be reserved.
 * Defaults to 256KB.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 44,
        'endLine' => 44,
        'startColumn' => 5,
        'endColumn' => 39,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'exception' => 
      array (
        'declaringClassName' => 'yii\\base\\ErrorHandler',
        'implementingClassName' => 'yii\\base\\ErrorHandler',
        'name' => 'exception',
        'modifiers' => 1,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var \\Throwable|null the exception that is being handled currently.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 48,
        'endLine' => 48,
        'startColumn' => 5,
        'endColumn' => 22,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'silentExitOnException' => 
      array (
        'declaringClassName' => 'yii\\base\\ErrorHandler',
        'implementingClassName' => 'yii\\base\\ErrorHandler',
        'name' => 'silentExitOnException',
        'modifiers' => 1,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var bool if true - `handleException()` will finish script with `ExitCode::OK`.
 * false - `ExitCode::UNSPECIFIED_ERROR`.
 * @since 2.0.36
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 54,
        'endLine' => 54,
        'startColumn' => 5,
        'endColumn' => 34,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      '_memoryReserve' => 
      array (
        'declaringClassName' => 'yii\\base\\ErrorHandler',
        'implementingClassName' => 'yii\\base\\ErrorHandler',
        'name' => '_memoryReserve',
        'modifiers' => 4,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var string|null Used to reserve memory for fatal error handler.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 59,
        'endLine' => 59,
        'startColumn' => 5,
        'endColumn' => 28,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      '_hhvmException' => 
      array (
        'declaringClassName' => 'yii\\base\\ErrorHandler',
        'implementingClassName' => 'yii\\base\\ErrorHandler',
        'name' => '_hhvmException',
        'modifiers' => 4,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var \\Throwable from HHVM error that stores backtrace
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 63,
        'endLine' => 63,
        'startColumn' => 5,
        'endColumn' => 28,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      '_registered' => 
      array (
        'declaringClassName' => 'yii\\base\\ErrorHandler',
        'implementingClassName' => 'yii\\base\\ErrorHandler',
        'name' => '_registered',
        'modifiers' => 4,
        'type' => NULL,
        'default' => 
        array (
          'code' => 'false',
          'attributes' => 
          array (
            'startLine' => 67,
            'endLine' => 67,
            'startTokenPos' => 108,
            'startFilePos' => 2272,
            'endTokenPos' => 108,
            'endFilePos' => 2276,
          ),
        ),
        'docComment' => '/**
 * @var bool whether this instance has been registered using `register()`
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 67,
        'endLine' => 67,
        'startColumn' => 5,
        'endColumn' => 33,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      '_workingDirectory' => 
      array (
        'declaringClassName' => 'yii\\base\\ErrorHandler',
        'implementingClassName' => 'yii\\base\\ErrorHandler',
        'name' => '_workingDirectory',
        'modifiers' => 4,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var string|null the current working directory
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 71,
        'endLine' => 71,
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
        'docComment' => NULL,
        'startLine' => 74,
        'endLine' => 78,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\ErrorHandler',
        'implementingClassName' => 'yii\\base\\ErrorHandler',
        'currentClassName' => 'yii\\base\\ErrorHandler',
        'aliasName' => NULL,
      ),
      'register' => 
      array (
        'name' => 'register',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Register this error handler.
 *
 * @since 2.0.32 this will not do anything if the error handler was already registered
 */',
        'startLine' => 85,
        'endLine' => 105,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\ErrorHandler',
        'implementingClassName' => 'yii\\base\\ErrorHandler',
        'currentClassName' => 'yii\\base\\ErrorHandler',
        'aliasName' => NULL,
      ),
      'unregister' => 
      array (
        'name' => 'unregister',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Unregisters this error handler by restoring the PHP error and exception handlers.
 * @since 2.0.32 this will not do anything if the error handler was not registered
 */',
        'startLine' => 111,
        'endLine' => 120,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\ErrorHandler',
        'implementingClassName' => 'yii\\base\\ErrorHandler',
        'currentClassName' => 'yii\\base\\ErrorHandler',
        'aliasName' => NULL,
      ),
      'handleException' => 
      array (
        'name' => 'handleException',
        'parameters' => 
        array (
          'exception' => 
          array (
            'name' => 'exception',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 129,
            'endLine' => 129,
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
 * Handles uncaught PHP exceptions.
 *
 * This method is implemented as a PHP exception handler.
 *
 * @param \\Throwable $exception the exception that is not caught
 */',
        'startLine' => 129,
        'endLine' => 168,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\ErrorHandler',
        'implementingClassName' => 'yii\\base\\ErrorHandler',
        'currentClassName' => 'yii\\base\\ErrorHandler',
        'aliasName' => NULL,
      ),
      'handleFallbackExceptionMessage' => 
      array (
        'name' => 'handleFallbackExceptionMessage',
        'parameters' => 
        array (
          'exception' => 
          array (
            'name' => 'exception',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 176,
            'endLine' => 176,
            'startColumn' => 55,
            'endColumn' => 64,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'previousException' => 
          array (
            'name' => 'previousException',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 176,
            'endLine' => 176,
            'startColumn' => 67,
            'endColumn' => 84,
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
 * Handles exception thrown during exception processing in [[handleException()]].
 * @param \\Throwable $exception Exception that was thrown during main exception processing.
 * @param \\Throwable $previousException Main exception processed in [[handleException()]].
 * @since 2.0.11
 */',
        'startLine' => 176,
        'endLine' => 197,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\ErrorHandler',
        'implementingClassName' => 'yii\\base\\ErrorHandler',
        'currentClassName' => 'yii\\base\\ErrorHandler',
        'aliasName' => NULL,
      ),
      'handleHhvmError' => 
      array (
        'name' => 'handleHhvmError',
        'parameters' => 
        array (
          'code' => 
          array (
            'name' => 'code',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 216,
            'endLine' => 216,
            'startColumn' => 37,
            'endColumn' => 41,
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
            'startLine' => 216,
            'endLine' => 216,
            'startColumn' => 44,
            'endColumn' => 51,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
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
            'startLine' => 216,
            'endLine' => 216,
            'startColumn' => 54,
            'endColumn' => 58,
            'parameterIndex' => 2,
            'isOptional' => false,
          ),
          'line' => 
          array (
            'name' => 'line',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 216,
            'endLine' => 216,
            'startColumn' => 61,
            'endColumn' => 65,
            'parameterIndex' => 3,
            'isOptional' => false,
          ),
          'context' => 
          array (
            'name' => 'context',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 216,
            'endLine' => 216,
            'startColumn' => 68,
            'endColumn' => 75,
            'parameterIndex' => 4,
            'isOptional' => false,
          ),
          'backtrace' => 
          array (
            'name' => 'backtrace',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 216,
            'endLine' => 216,
            'startColumn' => 78,
            'endColumn' => 87,
            'parameterIndex' => 5,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Handles HHVM execution errors such as warnings and notices.
 *
 * This method is used as a HHVM error handler. It will store exception that will
 * be used in fatal error handler
 *
 * @param int $code the level of the error raised.
 * @param string $message the error message.
 * @param string $file the filename that the error was raised in.
 * @param int $line the line number the error was raised at.
 * @param mixed $context
 * @param mixed $backtrace trace of error
 * @return bool whether the normal error handler continues.
 *
 * @throws ErrorException
 * @since 2.0.6
 */',
        'startLine' => 216,
        'endLine' => 236,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\ErrorHandler',
        'implementingClassName' => 'yii\\base\\ErrorHandler',
        'currentClassName' => 'yii\\base\\ErrorHandler',
        'aliasName' => NULL,
      ),
      'handleError' => 
      array (
        'name' => 'handleError',
        'parameters' => 
        array (
          'code' => 
          array (
            'name' => 'code',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 251,
            'endLine' => 251,
            'startColumn' => 33,
            'endColumn' => 37,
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
            'startLine' => 251,
            'endLine' => 251,
            'startColumn' => 40,
            'endColumn' => 47,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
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
            'startLine' => 251,
            'endLine' => 251,
            'startColumn' => 50,
            'endColumn' => 54,
            'parameterIndex' => 2,
            'isOptional' => false,
          ),
          'line' => 
          array (
            'name' => 'line',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 251,
            'endLine' => 251,
            'startColumn' => 57,
            'endColumn' => 61,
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
 * Handles PHP execution errors such as warnings and notices.
 *
 * This method is used as a PHP error handler. It will simply raise an [[ErrorException]].
 *
 * @param int $code the level of the error raised.
 * @param string $message the error message.
 * @param string $file the filename that the error was raised in.
 * @param int $line the line number the error was raised at.
 * @return bool whether the normal error handler continues.
 *
 * @throws ErrorException
 */',
        'startLine' => 251,
        'endLine' => 280,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\ErrorHandler',
        'implementingClassName' => 'yii\\base\\ErrorHandler',
        'currentClassName' => 'yii\\base\\ErrorHandler',
        'aliasName' => NULL,
      ),
      'handleFatalError' => 
      array (
        'name' => 'handleFatalError',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Handles fatal PHP errors.
 */',
        'startLine' => 285,
        'endLine' => 342,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\ErrorHandler',
        'implementingClassName' => 'yii\\base\\ErrorHandler',
        'currentClassName' => 'yii\\base\\ErrorHandler',
        'aliasName' => NULL,
      ),
      'renderException' => 
      array (
        'name' => 'renderException',
        'parameters' => 
        array (
          'exception' => 
          array (
            'name' => 'exception',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 348,
            'endLine' => 348,
            'startColumn' => 49,
            'endColumn' => 58,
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
 * Renders the exception.
 * @param \\Throwable $exception the exception to be rendered.
 */',
        'startLine' => 348,
        'endLine' => 348,
        'startColumn' => 5,
        'endColumn' => 60,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 66,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\ErrorHandler',
        'implementingClassName' => 'yii\\base\\ErrorHandler',
        'currentClassName' => 'yii\\base\\ErrorHandler',
        'aliasName' => NULL,
      ),
      'logException' => 
      array (
        'name' => 'logException',
        'parameters' => 
        array (
          'exception' => 
          array (
            'name' => 'exception',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 355,
            'endLine' => 355,
            'startColumn' => 34,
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
 * Logs the given exception.
 * @param \\Throwable $exception the exception to be logged
 * @since 2.0.3 this method is now public.
 */',
        'startLine' => 355,
        'endLine' => 364,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\ErrorHandler',
        'implementingClassName' => 'yii\\base\\ErrorHandler',
        'currentClassName' => 'yii\\base\\ErrorHandler',
        'aliasName' => NULL,
      ),
      'clearOutput' => 
      array (
        'name' => 'clearOutput',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Removes all output echoed before calling this method.
 */',
        'startLine' => 369,
        'endLine' => 377,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\ErrorHandler',
        'implementingClassName' => 'yii\\base\\ErrorHandler',
        'currentClassName' => 'yii\\base\\ErrorHandler',
        'aliasName' => NULL,
      ),
      'convertExceptionToError' => 
      array (
        'name' => 'convertExceptionToError',
        'parameters' => 
        array (
          'exception' => 
          array (
            'name' => 'exception',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 392,
            'endLine' => 392,
            'startColumn' => 52,
            'endColumn' => 61,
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
 * Converts an exception into a PHP error.
 *
 * This method can be used to convert exceptions inside of methods like `__toString()`
 * to PHP errors because exceptions cannot be thrown inside of them.
 * @param \\Throwable $exception the exception to convert to a PHP error.
 * @return never
 *
 * @deprecated since 2.0.53. Use conditional exception throwing in `__toString()` methods instead.
 * For PHP < 7.4: use `trigger_error()` directly with `convertExceptionToString()` method.
 * For PHP >= 7.4: throw the exception directly as `__toString()` supports exceptions.
 * This method will be removed in 2.2.0.
 */',
        'startLine' => 392,
        'endLine' => 395,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\ErrorHandler',
        'implementingClassName' => 'yii\\base\\ErrorHandler',
        'currentClassName' => 'yii\\base\\ErrorHandler',
        'aliasName' => NULL,
      ),
      'convertExceptionToString' => 
      array (
        'name' => 'convertExceptionToString',
        'parameters' => 
        array (
          'exception' => 
          array (
            'name' => 'exception',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 402,
            'endLine' => 402,
            'startColumn' => 53,
            'endColumn' => 62,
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
 * Converts an exception into a simple string.
 * @param \\Throwable $exception the exception being converted
 * @return string the string representation of the exception.
 */',
        'startLine' => 402,
        'endLine' => 413,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\ErrorHandler',
        'implementingClassName' => 'yii\\base\\ErrorHandler',
        'currentClassName' => 'yii\\base\\ErrorHandler',
        'aliasName' => NULL,
      ),
      'convertExceptionToVerboseString' => 
      array (
        'name' => 'convertExceptionToVerboseString',
        'parameters' => 
        array (
          'exception' => 
          array (
            'name' => 'exception',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 422,
            'endLine' => 422,
            'startColumn' => 60,
            'endColumn' => 69,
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
 * Converts an exception into a string that has verbose information about the exception and its trace.
 * @param \\Throwable $exception the exception being converted
 * @return string the string representation of the exception.
 *
 * @since 2.0.14
 */',
        'startLine' => 422,
        'endLine' => 436,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\ErrorHandler',
        'implementingClassName' => 'yii\\base\\ErrorHandler',
        'currentClassName' => 'yii\\base\\ErrorHandler',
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