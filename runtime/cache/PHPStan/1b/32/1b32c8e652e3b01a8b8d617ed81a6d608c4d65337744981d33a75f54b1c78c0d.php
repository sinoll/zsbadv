<?php declare(strict_types = 1);

// osfsl-D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2/base/Component.php-PHPStan\BetterReflection\Reflection\ReflectionClass-yii\base\Component
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-7a741c65978415c38238435330a4f14dca2af7efd72e85c67864f8ace756c743-8.3.29-6.70.0.0',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'yii\\base\\Component',
        'filename' => 'D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2/base/Component.php',
      ),
    ),
    'namespace' => 'yii\\base',
    'name' => 'yii\\base\\Component',
    'shortName' => 'Component',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => '/**
 * Component is the base class that implements the *property*, *event* and *behavior* features.
 *
 * Component provides the *event* and *behavior* features, in addition to the *property* feature which is implemented in
 * its parent class [[\\yii\\base\\BaseObject|BaseObject]].
 *
 * Event is a way to "inject" custom code into existing code at certain places. For example, a comment object can trigger
 * an "add" event when the user adds a comment. We can write custom code and attach it to this event so that when the event
 * is triggered (i.e. comment will be added), our custom code will be executed.
 *
 * An event is identified by a name that should be unique within the class it is defined at. Event names are *case-sensitive*.
 *
 * One or multiple PHP callbacks, called *event handlers*, can be attached to an event. You can call [[trigger()]] to
 * raise an event. When an event is raised, the event handlers will be invoked automatically in the order they were
 * attached.
 *
 * To attach an event handler to an event, call [[on()]]:
 *
 * ```
 * $post->on(\'update\', function ($event) {
 *     // send email notification
 * });
 * ```
 *
 * In the above, an anonymous function is attached to the "update" event of the post. You may attach
 * the following types of event handlers:
 *
 * - anonymous function: `function ($event) { ... }`
 * - object method: `[$object, \'handleAdd\']`
 * - static class method: `[\'Page\', \'handleAdd\']`
 * - global function: `\'handleAdd\'`
 *
 * The signature of an event handler should be like the following:
 *
 * ```
 * function foo($event)
 * ```
 *
 * where `$event` is an [[Event]] object which includes parameters associated with the event.
 *
 * You can also attach a handler to an event when configuring a component with a configuration array.
 * The syntax is like the following:
 *
 * ```
 * [
 *     \'on add\' => function ($event) { ... }
 * ]
 * ```
 *
 * where `on add` stands for attaching an event to the `add` event.
 *
 * Sometimes, you may want to associate extra data with an event handler when you attach it to an event
 * and then access it when the handler is invoked. You may do so by
 *
 * ```
 * $post->on(\'update\', function ($event) {
 *     // the data can be accessed via $event->data
 * }, $data);
 * ```
 *
 * A behavior is an instance of [[Behavior]] or its child class. A component can be attached with one or multiple
 * behaviors. When a behavior is attached to a component, its public properties and methods can be accessed via the
 * component directly, as if the component owns those properties and methods.
 *
 * To attach a behavior to a component, declare it in [[behaviors()]], or explicitly call [[attachBehavior]]. Behaviors
 * declared in [[behaviors()]] are automatically attached to the corresponding component.
 *
 * One can also attach a behavior to a component when configuring it with a configuration array. The syntax is like the
 * following:
 *
 * ```
 * [
 *     \'as tree\' => [
 *         \'class\' => \'Tree\',
 *     ],
 * ]
 * ```
 *
 * where `as tree` stands for attaching a behavior named `tree`, and the array will be passed to [[\\Yii::createObject()]]
 * to create the behavior object.
 *
 * For more details and usage information on Component, see the [guide article on components](guide:concept-components).
 *
 * @property-read Behavior<static>[] $behaviors List of behaviors attached to this component.
 *
 * @author Qiang Xue <qiang.xue@gmail.com>
 * @since 2.0
 *
 * @phpstan-property-read Behavior<static>[] $behaviors
 * @psalm-property-read Behavior<self>[] $behaviors
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 104,
    'endLine' => 801,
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
      '_events' => 
      array (
        'declaringClassName' => 'yii\\base\\Component',
        'implementingClassName' => 'yii\\base\\Component',
        'name' => '_events',
        'modifiers' => 4,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[]',
          'attributes' => 
          array (
            'startLine' => 109,
            'endLine' => 109,
            'startTokenPos' => 38,
            'startFilePos' => 4054,
            'endTokenPos' => 39,
            'endFilePos' => 4055,
          ),
        ),
        'docComment' => '/**
 * @var array the attached event handlers (event name => handlers)
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 109,
        'endLine' => 109,
        'startColumn' => 5,
        'endColumn' => 26,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      '_eventWildcards' => 
      array (
        'declaringClassName' => 'yii\\base\\Component',
        'implementingClassName' => 'yii\\base\\Component',
        'name' => '_eventWildcards',
        'modifiers' => 4,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[]',
          'attributes' => 
          array (
            'startLine' => 114,
            'endLine' => 114,
            'startTokenPos' => 50,
            'startFilePos' => 4233,
            'endTokenPos' => 51,
            'endFilePos' => 4234,
          ),
        ),
        'docComment' => '/**
 * @var array the event handlers attached for wildcard patterns (event name wildcard => handlers)
 * @since 2.0.14
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 114,
        'endLine' => 114,
        'startColumn' => 5,
        'endColumn' => 34,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      '_behaviors' => 
      array (
        'declaringClassName' => 'yii\\base\\Component',
        'implementingClassName' => 'yii\\base\\Component',
        'name' => '_behaviors',
        'modifiers' => 4,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var Behavior<static>[]|null the attached behaviors (behavior name => behavior). This is `null` when not initialized.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 118,
        'endLine' => 118,
        'startColumn' => 5,
        'endColumn' => 24,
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
            'startLine' => 137,
            'endLine' => 137,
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
 * Returns the value of a component property.
 *
 * This method will check in the following order and act accordingly:
 *
 *  - a property defined by a getter: return the getter result
 *  - a property of a behavior: return the behavior property value
 *
 * Do not call this method directly as it is a PHP magic method that
 * will be implicitly called when executing `$value = $component->property;`.
 * @param string $name the property name
 * @return mixed the property value or the value of a behavior\'s property
 * @throws UnknownPropertyException if the property is not defined
 * @throws InvalidCallException if the property is write-only.
 * @see __set()
 */',
        'startLine' => 137,
        'endLine' => 158,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Component',
        'implementingClassName' => 'yii\\base\\Component',
        'currentClassName' => 'yii\\base\\Component',
        'aliasName' => NULL,
      ),
      '__set' => 
      array (
        'name' => '__set',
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
            'startLine' => 178,
            'endLine' => 178,
            'startColumn' => 27,
            'endColumn' => 31,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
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
            'startLine' => 178,
            'endLine' => 178,
            'startColumn' => 34,
            'endColumn' => 39,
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
 * Sets the value of a component property.
 *
 * This method will check in the following order and act accordingly:
 *
 *  - a property defined by a setter: set the property value
 *  - an event in the format of "on xyz": attach the handler to the event "xyz"
 *  - a behavior in the format of "as xyz": attach the behavior named as "xyz"
 *  - a property of a behavior: set the behavior property value
 *
 * Do not call this method directly as it is a PHP magic method that
 * will be implicitly called when executing `$component->property = $value;`.
 * @param string $name the property name or the event name
 * @param mixed $value the property value
 * @throws UnknownPropertyException if the property is not defined
 * @throws InvalidCallException if the property is read-only.
 * @see __get()
 */',
        'startLine' => 178,
        'endLine' => 225,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Component',
        'implementingClassName' => 'yii\\base\\Component',
        'currentClassName' => 'yii\\base\\Component',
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
            'startLine' => 242,
            'endLine' => 242,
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
 * Checks if a property is set, i.e. defined and not null.
 *
 * This method will check in the following order and act accordingly:
 *
 *  - a property defined by a setter: return whether the property is set
 *  - a property of a behavior: return whether the property is set
 *  - return `false` for non existing properties
 *
 * Do not call this method directly as it is a PHP magic method that
 * will be implicitly called when executing `isset($component->property)`.
 * @param string $name the property name or the event name
 * @return bool whether the named property is set
 * @see https://www.php.net/manual/en/function.isset.php
 */',
        'startLine' => 242,
        'endLine' => 258,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Component',
        'implementingClassName' => 'yii\\base\\Component',
        'currentClassName' => 'yii\\base\\Component',
        'aliasName' => NULL,
      ),
      '__unset' => 
      array (
        'name' => '__unset',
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
            'startLine' => 274,
            'endLine' => 274,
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
 * Sets a component property to be null.
 *
 * This method will check in the following order and act accordingly:
 *
 *  - a property defined by a setter: set the property value to be null
 *  - a property of a behavior: set the property value to be null
 *
 * Do not call this method directly as it is a PHP magic method that
 * will be implicitly called when executing `unset($component->property)`.
 * @param string $name the property name
 * @throws InvalidCallException if the property is read only.
 * @see https://www.php.net/manual/en/function.unset.php
 */',
        'startLine' => 274,
        'endLine' => 292,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Component',
        'implementingClassName' => 'yii\\base\\Component',
        'currentClassName' => 'yii\\base\\Component',
        'aliasName' => NULL,
      ),
      '__call' => 
      array (
        'name' => '__call',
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
            'startLine' => 307,
            'endLine' => 307,
            'startColumn' => 28,
            'endColumn' => 32,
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
            'startLine' => 307,
            'endLine' => 307,
            'startColumn' => 35,
            'endColumn' => 41,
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
 * Calls the named method which is not a class method.
 *
 * This method will check if any attached behavior has
 * the named method and will execute it if available.
 *
 * Do not call this method directly as it is a PHP magic method that
 * will be implicitly called when an unknown method is being invoked.
 * @param string $name the method name
 * @param array $params method parameters
 * @return mixed the method return value
 * @throws UnknownMethodException when calling unknown method
 */',
        'startLine' => 307,
        'endLine' => 316,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Component',
        'implementingClassName' => 'yii\\base\\Component',
        'currentClassName' => 'yii\\base\\Component',
        'aliasName' => NULL,
      ),
      '__clone' => 
      array (
        'name' => '__clone',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * This method is called after the object is created by cloning an existing one.
 * It removes all behaviors because they are attached to the old object.
 */',
        'startLine' => 322,
        'endLine' => 327,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Component',
        'implementingClassName' => 'yii\\base\\Component',
        'currentClassName' => 'yii\\base\\Component',
        'aliasName' => NULL,
      ),
      'hasProperty' => 
      array (
        'name' => 'hasProperty',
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
            'startLine' => 346,
            'endLine' => 346,
            'startColumn' => 33,
            'endColumn' => 37,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'checkVars' => 
          array (
            'name' => 'checkVars',
            'default' => 
            array (
              'code' => 'true',
              'attributes' => 
              array (
                'startLine' => 346,
                'endLine' => 346,
                'startTokenPos' => 1127,
                'startFilePos' => 13482,
                'endTokenPos' => 1127,
                'endFilePos' => 13485,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 346,
            'endLine' => 346,
            'startColumn' => 40,
            'endColumn' => 56,
            'parameterIndex' => 1,
            'isOptional' => true,
          ),
          'checkBehaviors' => 
          array (
            'name' => 'checkBehaviors',
            'default' => 
            array (
              'code' => 'true',
              'attributes' => 
              array (
                'startLine' => 346,
                'endLine' => 346,
                'startTokenPos' => 1134,
                'startFilePos' => 13506,
                'endTokenPos' => 1134,
                'endFilePos' => 13509,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 346,
            'endLine' => 346,
            'startColumn' => 59,
            'endColumn' => 80,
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
 * Returns a value indicating whether a property is defined for this component.
 *
 * A property is defined if:
 *
 * - the class has a getter or setter method associated with the specified name
 *   (in this case, property name is case-insensitive);
 * - the class has a member variable with the specified name (when `$checkVars` is true);
 * - an attached behavior has a property of the given name (when `$checkBehaviors` is true).
 *
 * @param string $name the property name
 * @param bool $checkVars whether to treat member variables as properties
 * @param bool $checkBehaviors whether to treat behaviors\' properties as properties of this component
 * @return bool whether the property is defined
 * @see canGetProperty()
 * @see canSetProperty()
 */',
        'startLine' => 346,
        'endLine' => 349,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Component',
        'implementingClassName' => 'yii\\base\\Component',
        'currentClassName' => 'yii\\base\\Component',
        'aliasName' => NULL,
      ),
      'canGetProperty' => 
      array (
        'name' => 'canGetProperty',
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
            'startLine' => 367,
            'endLine' => 367,
            'startColumn' => 36,
            'endColumn' => 40,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'checkVars' => 
          array (
            'name' => 'checkVars',
            'default' => 
            array (
              'code' => 'true',
              'attributes' => 
              array (
                'startLine' => 367,
                'endLine' => 367,
                'startTokenPos' => 1187,
                'startFilePos' => 14513,
                'endTokenPos' => 1187,
                'endFilePos' => 14516,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 367,
            'endLine' => 367,
            'startColumn' => 43,
            'endColumn' => 59,
            'parameterIndex' => 1,
            'isOptional' => true,
          ),
          'checkBehaviors' => 
          array (
            'name' => 'checkBehaviors',
            'default' => 
            array (
              'code' => 'true',
              'attributes' => 
              array (
                'startLine' => 367,
                'endLine' => 367,
                'startTokenPos' => 1194,
                'startFilePos' => 14537,
                'endTokenPos' => 1194,
                'endFilePos' => 14540,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 367,
            'endLine' => 367,
            'startColumn' => 62,
            'endColumn' => 83,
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
 * Returns a value indicating whether a property can be read.
 *
 * A property can be read if:
 *
 * - the class has a getter method associated with the specified name
 *   (in this case, property name is case-insensitive);
 * - the class has a member variable with the specified name (when `$checkVars` is true);
 * - an attached behavior has a readable property of the given name (when `$checkBehaviors` is true).
 *
 * @param string $name the property name
 * @param bool $checkVars whether to treat member variables as properties
 * @param bool $checkBehaviors whether to treat behaviors\' properties as properties of this component
 * @return bool whether the property can be read
 * @see canSetProperty()
 */',
        'startLine' => 367,
        'endLine' => 381,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Component',
        'implementingClassName' => 'yii\\base\\Component',
        'currentClassName' => 'yii\\base\\Component',
        'aliasName' => NULL,
      ),
      'canSetProperty' => 
      array (
        'name' => 'canSetProperty',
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
            'startLine' => 399,
            'endLine' => 399,
            'startColumn' => 36,
            'endColumn' => 40,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'checkVars' => 
          array (
            'name' => 'checkVars',
            'default' => 
            array (
              'code' => 'true',
              'attributes' => 
              array (
                'startLine' => 399,
                'endLine' => 399,
                'startTokenPos' => 1316,
                'startFilePos' => 15849,
                'endTokenPos' => 1316,
                'endFilePos' => 15852,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 399,
            'endLine' => 399,
            'startColumn' => 43,
            'endColumn' => 59,
            'parameterIndex' => 1,
            'isOptional' => true,
          ),
          'checkBehaviors' => 
          array (
            'name' => 'checkBehaviors',
            'default' => 
            array (
              'code' => 'true',
              'attributes' => 
              array (
                'startLine' => 399,
                'endLine' => 399,
                'startTokenPos' => 1323,
                'startFilePos' => 15873,
                'endTokenPos' => 1323,
                'endFilePos' => 15876,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 399,
            'endLine' => 399,
            'startColumn' => 62,
            'endColumn' => 83,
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
 * Returns a value indicating whether a property can be set.
 *
 * A property can be written if:
 *
 * - the class has a setter method associated with the specified name
 *   (in this case, property name is case-insensitive);
 * - the class has a member variable with the specified name (when `$checkVars` is true);
 * - an attached behavior has a writable property of the given name (when `$checkBehaviors` is true).
 *
 * @param string $name the property name
 * @param bool $checkVars whether to treat member variables as properties
 * @param bool $checkBehaviors whether to treat behaviors\' properties as properties of this component
 * @return bool whether the property can be written
 * @see canGetProperty()
 */',
        'startLine' => 399,
        'endLine' => 413,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Component',
        'implementingClassName' => 'yii\\base\\Component',
        'currentClassName' => 'yii\\base\\Component',
        'aliasName' => NULL,
      ),
      'hasMethod' => 
      array (
        'name' => 'hasMethod',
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
            'startLine' => 427,
            'endLine' => 427,
            'startColumn' => 31,
            'endColumn' => 35,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'checkBehaviors' => 
          array (
            'name' => 'checkBehaviors',
            'default' => 
            array (
              'code' => 'true',
              'attributes' => 
              array (
                'startLine' => 427,
                'endLine' => 427,
                'startTokenPos' => 1445,
                'startFilePos' => 16873,
                'endTokenPos' => 1445,
                'endFilePos' => 16876,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 427,
            'endLine' => 427,
            'startColumn' => 38,
            'endColumn' => 59,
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
 * Returns a value indicating whether a method is defined.
 *
 * A method is defined if:
 *
 * - the class has a method with the specified name
 * - an attached behavior has a method with the given name (when `$checkBehaviors` is true).
 *
 * @param string $name the property name
 * @param bool $checkBehaviors whether to treat behaviors\' methods as methods of this component
 * @return bool whether the method is defined
 */',
        'startLine' => 427,
        'endLine' => 441,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Component',
        'implementingClassName' => 'yii\\base\\Component',
        'currentClassName' => 'yii\\base\\Component',
        'aliasName' => NULL,
      ),
      'behaviors' => 
      array (
        'name' => 'behaviors',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns a list of behaviors that this component should behave as.
 *
 * Child classes may override this method to specify the behaviors they want to behave as.
 *
 * The return value of this method should be an array of behavior objects or configurations
 * indexed by behavior names. A behavior configuration can be either a string specifying
 * the behavior class or an array of the following structure:
 *
 * ```
 * \'behaviorName\' => [
 *     \'class\' => \'BehaviorClass\',
 *     \'property1\' => \'value1\',
 *     \'property2\' => \'value2\',
 * ]
 * ```
 *
 * Note that a behavior class must extend from [[Behavior]]. Behaviors can be attached using a name or anonymously.
 * When a name is used as the array key, using this name, the behavior can later be retrieved using [[getBehavior()]]
 * or be detached using [[detachBehavior()]]. Anonymous behaviors can not be retrieved or detached.
 *
 * Behaviors declared in this method will be attached to the component automatically (on demand).
 *
 * @return array<array-key, class-string|array{class: class-string, ...}> the behavior configurations.
 */',
        'startLine' => 468,
        'endLine' => 471,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Component',
        'implementingClassName' => 'yii\\base\\Component',
        'currentClassName' => 'yii\\base\\Component',
        'aliasName' => NULL,
      ),
      'hasEventHandlers' => 
      array (
        'name' => 'hasEventHandlers',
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
            'startLine' => 478,
            'endLine' => 478,
            'startColumn' => 38,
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
 * Returns a value indicating whether there is any handler attached to the named event.
 * @param string $name the event name
 * @return bool whether there is any handler attached to the event.
 */',
        'startLine' => 478,
        'endLine' => 493,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Component',
        'implementingClassName' => 'yii\\base\\Component',
        'currentClassName' => 'yii\\base\\Component',
        'aliasName' => NULL,
      ),
      'on' => 
      array (
        'name' => 'on',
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
            'startLine' => 533,
            'endLine' => 533,
            'startColumn' => 24,
            'endColumn' => 28,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'handler' => 
          array (
            'name' => 'handler',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 533,
            'endLine' => 533,
            'startColumn' => 31,
            'endColumn' => 38,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
          'data' => 
          array (
            'name' => 'data',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 533,
                'endLine' => 533,
                'startTokenPos' => 1679,
                'startFilePos' => 20757,
                'endTokenPos' => 1679,
                'endFilePos' => 20760,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 533,
            'endLine' => 533,
            'startColumn' => 41,
            'endColumn' => 52,
            'parameterIndex' => 2,
            'isOptional' => true,
          ),
          'append' => 
          array (
            'name' => 'append',
            'default' => 
            array (
              'code' => 'true',
              'attributes' => 
              array (
                'startLine' => 533,
                'endLine' => 533,
                'startTokenPos' => 1686,
                'startFilePos' => 20773,
                'endTokenPos' => 1686,
                'endFilePos' => 20776,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 533,
            'endLine' => 533,
            'startColumn' => 55,
            'endColumn' => 68,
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
 * Attaches an event handler to an event.
 *
 * The event handler must be a valid PHP callback. The following are
 * some examples:
 *
 * ```
 * function ($event) { ... }         // anonymous function
 * [$object, \'handleClick\']          // $object->handleClick()
 * [\'Page\', \'handleClick\']           // Page::handleClick()
 * \'handleClick\'                     // global function handleClick()
 * ```
 *
 * The event handler must be defined with the following signature,
 *
 * ```
 * function ($event)
 * ```
 *
 * where `$event` is an [[Event]] object which includes parameters associated with the event.
 *
 * Since 2.0.14 you can specify event name as a wildcard pattern:
 *
 * ```
 * $component->on(\'event.group.*\', function ($event) {
 *     Yii::trace($event->name . \' is triggered.\');
 * });
 * ```
 *
 * @param string $name the event name
 * @param callable $handler the event handler
 * @param mixed $data the data to be passed to the event handler when the event is triggered.
 * When the event handler is invoked, this data can be accessed via [[Event::data]].
 * @param bool $append whether to append new event handler to the end of the existing
 * handler list. If false, the new handler will be inserted at the beginning of the existing
 * handler list.
 * @see off()
 */',
        'startLine' => 533,
        'endLine' => 551,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Component',
        'implementingClassName' => 'yii\\base\\Component',
        'currentClassName' => 'yii\\base\\Component',
        'aliasName' => NULL,
      ),
      'off' => 
      array (
        'name' => 'off',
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
            'startLine' => 567,
            'endLine' => 567,
            'startColumn' => 25,
            'endColumn' => 29,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'handler' => 
          array (
            'name' => 'handler',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 567,
                'endLine' => 567,
                'startTokenPos' => 1870,
                'startFilePos' => 22061,
                'endTokenPos' => 1870,
                'endFilePos' => 22064,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 567,
            'endLine' => 567,
            'startColumn' => 32,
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
 * Detaches an existing event handler from this component.
 *
 * This method is the opposite of [[on()]].
 *
 * Note: in case wildcard pattern is passed for event name, only the handlers registered with this
 * wildcard will be removed, while handlers registered with plain names matching this wildcard will remain.
 *
 * @param string $name event name
 * @param callable|null $handler the event handler to be removed.
 * If it is null, all handlers attached to the named event will be removed.
 * @return bool if a handler is found and detached
 * @see on()
 */',
        'startLine' => 567,
        'endLine' => 611,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Component',
        'implementingClassName' => 'yii\\base\\Component',
        'currentClassName' => 'yii\\base\\Component',
        'aliasName' => NULL,
      ),
      'trigger' => 
      array (
        'name' => 'trigger',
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
            'startLine' => 622,
            'endLine' => 622,
            'startColumn' => 29,
            'endColumn' => 33,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'event' => 
          array (
            'name' => 'event',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 622,
                'endLine' => 622,
                'startTokenPos' => 2245,
                'startFilePos' => 24039,
                'endTokenPos' => 2245,
                'endFilePos' => 24042,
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
                      'name' => 'yii\\base\\Event',
                      'isIdentifier' => false,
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
            'startLine' => 622,
            'endLine' => 622,
            'startColumn' => 36,
            'endColumn' => 55,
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
 * Triggers an event.
 *
 * This method represents the happening of an event. It invokes all attached handlers for the event
 * including class-level handlers.
 *
 * @param string $name the event name
 * @param Event|null $event the event instance. If not set, a default [[Event]] object will be created.
 */',
        'startLine' => 622,
        'endLine' => 658,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Component',
        'implementingClassName' => 'yii\\base\\Component',
        'currentClassName' => 'yii\\base\\Component',
        'aliasName' => NULL,
      ),
      'getBehavior' => 
      array (
        'name' => 'getBehavior',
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
            'startLine' => 668,
            'endLine' => 668,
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
 * Returns the named behavior object.
 * @param string $name the behavior name
 * @return Behavior<static>|null the behavior object, or null if the behavior does not exist
 *
 * @phpstan-return Behavior<static>|null
 * @psalm-return Behavior<self>|null
 */',
        'startLine' => 668,
        'endLine' => 672,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Component',
        'implementingClassName' => 'yii\\base\\Component',
        'currentClassName' => 'yii\\base\\Component',
        'aliasName' => NULL,
      ),
      'getBehaviors' => 
      array (
        'name' => 'getBehaviors',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns all behaviors attached to this component.
 * @return Behavior<static>[] list of behaviors attached to this component
 *
 * @phpstan-return Behavior<static>[]
 * @psalm-return Behavior<self>[]
 */',
        'startLine' => 681,
        'endLine' => 685,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Component',
        'implementingClassName' => 'yii\\base\\Component',
        'currentClassName' => 'yii\\base\\Component',
        'aliasName' => NULL,
      ),
      'attachBehavior' => 
      array (
        'name' => 'attachBehavior',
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
            'startLine' => 708,
            'endLine' => 708,
            'startColumn' => 36,
            'endColumn' => 40,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'behavior' => 
          array (
            'name' => 'behavior',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 708,
            'endLine' => 708,
            'startColumn' => 43,
            'endColumn' => 51,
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
 * Attaches a behavior to this component.
 * This method will create the behavior object based on the given
 * configuration. After that, the behavior object will be attached to
 * this component by calling the [[Behavior::attach()]] method.
 * @param string $name the name of the behavior.
 * @param string|array|Behavior<static> $behavior the behavior configuration. This can be one of the following:
 *
 *  - a [[Behavior]] object
 *  - a string specifying the behavior class
 *  - an object configuration array that will be passed to [[Yii::createObject()]] to create the behavior object.
 *
 * @return Behavior<static> the behavior object
 * @see detachBehavior()
 *
 * @phpstan-param string|array|Behavior<static> $behavior
 * @psalm-param string|array|Behavior<self> $behavior
 *
 * @phpstan-return Behavior<static>
 * @psalm-return Behavior<self>
 */',
        'startLine' => 708,
        'endLine' => 712,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Component',
        'implementingClassName' => 'yii\\base\\Component',
        'currentClassName' => 'yii\\base\\Component',
        'aliasName' => NULL,
      ),
      'attachBehaviors' => 
      array (
        'name' => 'attachBehaviors',
        'parameters' => 
        array (
          'behaviors' => 
          array (
            'name' => 'behaviors',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 721,
            'endLine' => 721,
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
 * Attaches a list of behaviors to the component.
 * Each behavior is indexed by its name and should be a [[Behavior]] object,
 * a string specifying the behavior class, or an configuration array for creating the behavior.
 * @param array $behaviors list of behaviors to be attached to the component
 * @see attachBehavior()
 */',
        'startLine' => 721,
        'endLine' => 727,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Component',
        'implementingClassName' => 'yii\\base\\Component',
        'currentClassName' => 'yii\\base\\Component',
        'aliasName' => NULL,
      ),
      'detachBehavior' => 
      array (
        'name' => 'detachBehavior',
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
            'startLine' => 738,
            'endLine' => 738,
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
 * Detaches a behavior from the component.
 * The behavior\'s [[Behavior::detach()]] method will be invoked.
 * @param string $name the behavior\'s name.
 * @return Behavior<static>|null the detached behavior. Null if the behavior does not exist.
 *
 * @phpstan-return Behavior<static>|null
 * @psalm-return Behavior<self>|null
 */',
        'startLine' => 738,
        'endLine' => 749,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Component',
        'implementingClassName' => 'yii\\base\\Component',
        'currentClassName' => 'yii\\base\\Component',
        'aliasName' => NULL,
      ),
      'detachBehaviors' => 
      array (
        'name' => 'detachBehaviors',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Detaches all behaviors from the component.
 */',
        'startLine' => 754,
        'endLine' => 760,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Component',
        'implementingClassName' => 'yii\\base\\Component',
        'currentClassName' => 'yii\\base\\Component',
        'aliasName' => NULL,
      ),
      'ensureBehaviors' => 
      array (
        'name' => 'ensureBehaviors',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Makes sure that the behaviors declared in [[behaviors()]] are attached to this component.
 */',
        'startLine' => 765,
        'endLine' => 773,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Component',
        'implementingClassName' => 'yii\\base\\Component',
        'currentClassName' => 'yii\\base\\Component',
        'aliasName' => NULL,
      ),
      'attachBehaviorInternal' => 
      array (
        'name' => 'attachBehaviorInternal',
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
            'startLine' => 783,
            'endLine' => 783,
            'startColumn' => 45,
            'endColumn' => 49,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'behavior' => 
          array (
            'name' => 'behavior',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 783,
            'endLine' => 783,
            'startColumn' => 52,
            'endColumn' => 60,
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
 * Attaches a behavior to this component.
 * @param string|int $name the name of the behavior. If this is an integer, it means the behavior
 * is an anonymous one. Otherwise, the behavior is a named one and any existing behavior with the same name
 * will be detached first.
 * @param string|array|Behavior<static> $behavior the behavior to be attached
 * @return Behavior<static> the attached behavior.
 */',
        'startLine' => 783,
        'endLine' => 800,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Component',
        'implementingClassName' => 'yii\\base\\Component',
        'currentClassName' => 'yii\\base\\Component',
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