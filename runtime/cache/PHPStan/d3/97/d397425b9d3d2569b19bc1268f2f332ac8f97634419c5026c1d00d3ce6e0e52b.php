<?php declare(strict_types = 1);

// osfsl-D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2/base/Behavior.php-PHPStan\BetterReflection\Reflection\ReflectionClass-yii\base\Behavior
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-80a0884e836ec3e9a8b3edf09acc735e928a4bc55f196ad5932389a77b4ba2da-8.3.29-6.70.0.0',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'yii\\base\\Behavior',
        'filename' => 'D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2/base/Behavior.php',
      ),
    ),
    'namespace' => 'yii\\base',
    'name' => 'yii\\base\\Behavior',
    'shortName' => 'Behavior',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => '/**
 * Behavior is the base class for all behavior classes.
 *
 * A behavior can be used to enhance the functionality of an existing component without modifying its code.
 * In particular, it can "inject" its own methods and properties into the component
 * and make them directly accessible via the component. It can also respond to the events triggered in the component
 * and thus intercept the normal code execution.
 *
 * For more details and usage information on Behavior, see the [guide article on behaviors](guide:concept-behaviors).
 *
 * @author Qiang Xue <qiang.xue@gmail.com>
 * @since 2.0
 *
 * @template T of Component = Component
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 25,
    'endLine' => 103,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => 'yii\\base\\BaseObject',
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
      'owner' => 
      array (
        'declaringClassName' => 'yii\\base\\Behavior',
        'implementingClassName' => 'yii\\base\\Behavior',
        'name' => 'owner',
        'modifiers' => 1,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var T|null the owner of this behavior
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 30,
        'endLine' => 30,
        'startColumn' => 5,
        'endColumn' => 18,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      '_attachedEvents' => 
      array (
        'declaringClassName' => 'yii\\base\\Behavior',
        'implementingClassName' => 'yii\\base\\Behavior',
        'name' => '_attachedEvents',
        'modifiers' => 4,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[]',
          'attributes' => 
          array (
            'startLine' => 35,
            'endLine' => 35,
            'startTokenPos' => 35,
            'startFilePos' => 1066,
            'endTokenPos' => 36,
            'endFilePos' => 1067,
          ),
        ),
        'docComment' => '/**
 * @var array Attached events handlers
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 35,
        'endLine' => 35,
        'startColumn' => 5,
        'endColumn' => 34,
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
      'events' => 
      array (
        'name' => 'events',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Declares event handlers for the [[owner]]\'s events.
 *
 * Child classes may override this method to declare what PHP callbacks should
 * be attached to the events of the [[owner]] component.
 *
 * The callbacks will be attached to the [[owner]]\'s events when the behavior is
 * attached to the owner; and they will be detached from the events when
 * the behavior is detached from the component.
 *
 * The callbacks can be any of the following:
 *
 * - method in this behavior: `\'handleClick\'`, equivalent to `[$this, \'handleClick\']`
 * - object method: `[$object, \'handleClick\']`
 * - static method: `[\'Page\', \'handleClick\']`
 * - anonymous function: `function ($event) { ... }`
 *
 * The following is an example:
 *
 * ```
 * [
 *     Model::EVENT_BEFORE_VALIDATE => \'myBeforeValidate\',
 *     Model::EVENT_AFTER_VALIDATE => \'myAfterValidate\',
 * ]
 * ```
 *
 * @return array events (array keys) and the corresponding event handler methods (array values).
 */',
        'startLine' => 66,
        'endLine' => 69,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Behavior',
        'implementingClassName' => 'yii\\base\\Behavior',
        'currentClassName' => 'yii\\base\\Behavior',
        'aliasName' => NULL,
      ),
      'attach' => 
      array (
        'name' => 'attach',
        'parameters' => 
        array (
          'owner' => 
          array (
            'name' => 'owner',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 78,
            'endLine' => 78,
            'startColumn' => 28,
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
 * Attaches the behavior object to the component.
 * The default implementation will set the [[owner]] property
 * and attach event handlers as declared in [[events]].
 * Make sure you call the parent implementation if you override this method.
 * @param T $owner the component that this behavior is to be attached to.
 */',
        'startLine' => 78,
        'endLine' => 85,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Behavior',
        'implementingClassName' => 'yii\\base\\Behavior',
        'currentClassName' => 'yii\\base\\Behavior',
        'aliasName' => NULL,
      ),
      'detach' => 
      array (
        'name' => 'detach',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Detaches the behavior object from the component.
 * The default implementation will unset the [[owner]] property
 * and detach event handlers declared in [[events]].
 * Make sure you call the parent implementation if you override this method.
 */',
        'startLine' => 93,
        'endLine' => 102,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Behavior',
        'implementingClassName' => 'yii\\base\\Behavior',
        'currentClassName' => 'yii\\base\\Behavior',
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