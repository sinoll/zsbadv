<?php declare(strict_types = 1);

// osfsl-D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2-bootstrap5/src/BootstrapWidgetTrait.php-PHPStan\BetterReflection\Reflection\ReflectionClass-yii\bootstrap5\BootstrapWidgetTrait
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-56250d686ab3b15c6ef58afe73f2addc11b07727eb21ea0d1e2aee4c401533fc-8.3.29-6.70.0.0',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'yii\\bootstrap5\\BootstrapWidgetTrait',
        'filename' => 'D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2-bootstrap5/src/BootstrapWidgetTrait.php',
      ),
    ),
    'namespace' => 'yii\\bootstrap5',
    'name' => 'yii\\bootstrap5\\BootstrapWidgetTrait',
    'shortName' => 'BootstrapWidgetTrait',
    'isInterface' => false,
    'isTrait' => true,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => '/**
 * BootstrapWidgetTrait is the trait, which provides basic for all Bootstrap widgets features.
 *
 * Note: class, which uses this trait must declare public field named `options` with the array default value:
 *
 * ```php
 * class MyWidget extends \\yii\\base\\Widget
 * {
 *     use BootstrapWidgetTrait;
 *
 *     public $options = [];
 * }
 * ```
 *
 * This field is not present in the trait in order to avoid possible PHP Fatal error on definition conflict.
 *
 * @author Antonio Ramirez <amigo.cobos@gmail.com>
 * @author Qiang Xue <qiang.xue@gmail.com>
 * @author Paul Klimov <klimov.paul@gmail.com>
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 36,
    'endLine' => 122,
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
      'clientOptions' => 
      array (
        'declaringClassName' => 'yii\\bootstrap5\\BootstrapWidgetTrait',
        'implementingClassName' => 'yii\\bootstrap5\\BootstrapWidgetTrait',
        'name' => 'clientOptions',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[]',
          'attributes' => 
          array (
            'startLine' => 45,
            'endLine' => 45,
            'startTokenPos' => 43,
            'startFilePos' => 1470,
            'endTokenPos' => 44,
            'endFilePos' => 1471,
          ),
        ),
        'docComment' => '/**
 * @var array|false the options for the underlying Bootstrap JS plugin/component.
 * Please refer to the corresponding Bootstrap plugin/component Web page for possible options.
 * For example, [this page](https://getbootstrap.com/docs/5.1/components/modal/#options) shows
 * how to use the "Modal" component and the supported options (e.g. "backdrop").
 * If this property is false, `registerJs()` will not be called on the view to initialize the module.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 45,
        'endLine' => 45,
        'startColumn' => 5,
        'endColumn' => 31,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'clientEvents' => 
      array (
        'declaringClassName' => 'yii\\bootstrap5\\BootstrapWidgetTrait',
        'implementingClassName' => 'yii\\bootstrap5\\BootstrapWidgetTrait',
        'name' => 'clientEvents',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[]',
          'attributes' => 
          array (
            'startLine' => 52,
            'endLine' => 52,
            'startTokenPos' => 55,
            'startFilePos' => 1874,
            'endTokenPos' => 56,
            'endFilePos' => 1875,
          ),
        ),
        'docComment' => '/**
 * @var array the event handlers for the underlying Bootstrap JS plugin.
 * Please refer to the corresponding Bootstrap plugin Web page for possible events.
 * For example, [this page](https://getbootstrap.com/docs/5.1/components/modal/#events) shows
 * how to use the "Modal" plugin and the supported events (e.g. "shown.bs.modal").
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 52,
        'endLine' => 52,
        'startColumn' => 5,
        'endColumn' => 30,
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
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'void',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Initializes the widget.
 * This method will register the bootstrap asset bundle. If you override this method,
 * make sure you call the parent implementation first.
 * @throws InvalidConfigException
 */',
        'startLine' => 60,
        'endLine' => 66,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\bootstrap5',
        'declaringClassName' => 'yii\\bootstrap5\\BootstrapWidgetTrait',
        'implementingClassName' => 'yii\\bootstrap5\\BootstrapWidgetTrait',
        'currentClassName' => 'yii\\bootstrap5\\BootstrapWidgetTrait',
        'aliasName' => NULL,
      ),
      'registerPlugin' => 
      array (
        'name' => 'registerPlugin',
        'parameters' => 
        array (
          'name' => 
          array (
            'name' => 'name',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'string',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 73,
            'endLine' => 73,
            'startColumn' => 39,
            'endColumn' => 50,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'void',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Registers a specific Bootstrap plugin/component and the related events.
 *
 * @param string $name the name of the Bootstrap plugin
 */',
        'startLine' => 73,
        'endLine' => 105,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'yii\\bootstrap5',
        'declaringClassName' => 'yii\\bootstrap5\\BootstrapWidgetTrait',
        'implementingClassName' => 'yii\\bootstrap5\\BootstrapWidgetTrait',
        'currentClassName' => 'yii\\bootstrap5\\BootstrapWidgetTrait',
        'aliasName' => NULL,
      ),
      'registerClientEvents' => 
      array (
        'name' => 'registerClientEvents',
        'parameters' => 
        array (
          'name' => 
          array (
            'name' => 'name',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 110,
                'endLine' => 110,
                'startTokenPos' => 350,
                'startFilePos' => 3811,
                'endTokenPos' => 350,
                'endFilePos' => 3814,
              ),
            ),
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionUnionType',
              'data' => 
              array (
                'types' => 
                array (
                  0 => 
                  array (
                    'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                    'data' => 
                    array (
                      'name' => 'string',
                      'isIdentifier' => true,
                    ),
                  ),
                  1 => 
                  array (
                    'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
                    'data' => 
                    array (
                      'name' => 'null',
                      'isIdentifier' => true,
                    ),
                  ),
                ),
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 110,
            'endLine' => 110,
            'startColumn' => 45,
            'endColumn' => 64,
            'parameterIndex' => 0,
            'isOptional' => true,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'void',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Registers JS event handlers that are listed in [[clientEvents]].
 */',
        'startLine' => 110,
        'endLine' => 121,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'yii\\bootstrap5',
        'declaringClassName' => 'yii\\bootstrap5\\BootstrapWidgetTrait',
        'implementingClassName' => 'yii\\bootstrap5\\BootstrapWidgetTrait',
        'currentClassName' => 'yii\\bootstrap5\\BootstrapWidgetTrait',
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