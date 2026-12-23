<?php declare(strict_types = 1);

// osfsl-D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2/behaviors/AttributeBehavior.php-PHPStan\BetterReflection\Reflection\ReflectionClass-yii\behaviors\AttributeBehavior
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-65573077f936fa119cd0f747a16a7f05341b8c24491714788723114fa8b3ad4e-8.3.29-6.70.0.0',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'yii\\behaviors\\AttributeBehavior',
        'filename' => 'D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2/behaviors/AttributeBehavior.php',
      ),
    ),
    'namespace' => 'yii\\behaviors',
    'name' => 'yii\\behaviors\\AttributeBehavior',
    'shortName' => 'AttributeBehavior',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => '/**
 * AttributeBehavior automatically assigns a specified value to one or multiple attributes of an ActiveRecord
 * object when certain events happen.
 *
 * To use AttributeBehavior, configure the [[attributes]] property which should specify the list of attributes
 * that need to be updated and the corresponding events that should trigger the update. Then configure the
 * [[value]] property with a PHP callable whose return value will be used to assign to the current attribute(s).
 * For example,
 *
 * ```
 * use yii\\behaviors\\AttributeBehavior;
 *
 * public function behaviors()
 * {
 *     return [
 *         [
 *             \'class\' => AttributeBehavior::class,
 *             \'attributes\' => [
 *                 ActiveRecord::EVENT_BEFORE_INSERT => \'attribute1\',
 *                 ActiveRecord::EVENT_BEFORE_UPDATE => \'attribute2\',
 *             ],
 *             \'value\' => function ($event) {
 *                 return \'some value\';
 *             },
 *         ],
 *     ];
 * }
 * ```
 *
 * Because attribute values will be set automatically by this behavior, they are usually not user input and should therefore
 * not be validated, i.e. they should not appear in the [[\\yii\\base\\Model::rules()|rules()]] method of the model.
 *
 * @author Luciano Baraglia <luciano.baraglia@gmail.com>
 * @author Qiang Xue <qiang.xue@gmail.com>
 * @since 2.0
 *
 * @template T of BaseActiveRecord = BaseActiveRecord
 * @extends Behavior<T>
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 55,
    'endLine' => 154,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => 'yii\\base\\Behavior',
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
      'attributes' => 
      array (
        'declaringClassName' => 'yii\\behaviors\\AttributeBehavior',
        'implementingClassName' => 'yii\\behaviors\\AttributeBehavior',
        'name' => 'attributes',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[]',
          'attributes' => 
          array (
            'startLine' => 70,
            'endLine' => 70,
            'startTokenPos' => 53,
            'startFilePos' => 2485,
            'endTokenPos' => 54,
            'endFilePos' => 2486,
          ),
        ),
        'docComment' => '/**
 * @var array list of attributes that are to be automatically filled with the value specified via [[value]].
 * The array keys are the ActiveRecord events upon which the attributes are to be updated,
 * and the array values are the corresponding attribute(s) to be updated. You can use a string to represent
 * a single attribute, or an array to represent a list of attributes. For example,
 *
 * ```
 * [
 *     ActiveRecord::EVENT_BEFORE_INSERT => [\'attribute1\', \'attribute2\'],
 *     ActiveRecord::EVENT_BEFORE_UPDATE => \'attribute2\',
 * ]
 * ```
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 70,
        'endLine' => 70,
        'startColumn' => 5,
        'endColumn' => 28,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'value' => 
      array (
        'declaringClassName' => 'yii\\behaviors\\AttributeBehavior',
        'implementingClassName' => 'yii\\behaviors\\AttributeBehavior',
        'name' => 'value',
        'modifiers' => 1,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var mixed the value that will be assigned to the current attributes. This can be an anonymous function,
 * callable in array format (e.g. `[$this, \'methodName\']`), an [[\\yii\\db\\Expression|Expression]] object representing a DB expression
 * (e.g. `new Expression(\'NOW()\')`), scalar, string or an arbitrary value. If the former, the return value of the
 * function will be assigned to the attributes.
 * The signature of the function should be as follows,
 *
 * ```
 * function ($event)
 * {
 *     // return value will be assigned to the attribute
 * }
 * ```
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 85,
        'endLine' => 85,
        'startColumn' => 5,
        'endColumn' => 18,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'skipUpdateOnClean' => 
      array (
        'declaringClassName' => 'yii\\behaviors\\AttributeBehavior',
        'implementingClassName' => 'yii\\behaviors\\AttributeBehavior',
        'name' => 'skipUpdateOnClean',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => 'true',
          'attributes' => 
          array (
            'startLine' => 91,
            'endLine' => 91,
            'startTokenPos' => 72,
            'startFilePos' => 3318,
            'endTokenPos' => 72,
            'endFilePos' => 3321,
          ),
        ),
        'docComment' => '/**
 * @var bool whether to skip this behavior when the `$owner` has not been
 * modified
 * @since 2.0.8
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 91,
        'endLine' => 91,
        'startColumn' => 5,
        'endColumn' => 37,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'preserveNonEmptyValues' => 
      array (
        'declaringClassName' => 'yii\\behaviors\\AttributeBehavior',
        'implementingClassName' => 'yii\\behaviors\\AttributeBehavior',
        'name' => 'preserveNonEmptyValues',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => 'false',
          'attributes' => 
          array (
            'startLine' => 96,
            'endLine' => 96,
            'startTokenPos' => 83,
            'startFilePos' => 3468,
            'endTokenPos' => 83,
            'endFilePos' => 3472,
          ),
        ),
        'docComment' => '/**
 * @var bool whether to preserve non-empty attribute values.
 * @since 2.0.13
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 96,
        'endLine' => 96,
        'startColumn' => 5,
        'endColumn' => 43,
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
 * {@inheritdoc}
 */',
        'startLine' => 102,
        'endLine' => 108,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\behaviors',
        'declaringClassName' => 'yii\\behaviors\\AttributeBehavior',
        'implementingClassName' => 'yii\\behaviors\\AttributeBehavior',
        'currentClassName' => 'yii\\behaviors\\AttributeBehavior',
        'aliasName' => NULL,
      ),
      'evaluateAttributes' => 
      array (
        'name' => 'evaluateAttributes',
        'parameters' => 
        array (
          'event' => 
          array (
            'name' => 'event',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 114,
            'endLine' => 114,
            'startColumn' => 40,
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
 * Evaluates the attribute value and assigns it to the current attributes.
 * @param Event $event
 */',
        'startLine' => 114,
        'endLine' => 137,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\behaviors',
        'declaringClassName' => 'yii\\behaviors\\AttributeBehavior',
        'implementingClassName' => 'yii\\behaviors\\AttributeBehavior',
        'currentClassName' => 'yii\\behaviors\\AttributeBehavior',
        'aliasName' => NULL,
      ),
      'getValue' => 
      array (
        'name' => 'getValue',
        'parameters' => 
        array (
          'event' => 
          array (
            'name' => 'event',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 146,
            'endLine' => 146,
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
 * Returns the value for the current attributes.
 * This method is called by [[evaluateAttributes()]]. Its return value will be assigned
 * to the attributes corresponding to the triggering event.
 * @param Event $event the event that triggers the current attribute updating.
 * @return mixed the attribute value
 */',
        'startLine' => 146,
        'endLine' => 153,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'yii\\behaviors',
        'declaringClassName' => 'yii\\behaviors\\AttributeBehavior',
        'implementingClassName' => 'yii\\behaviors\\AttributeBehavior',
        'currentClassName' => 'yii\\behaviors\\AttributeBehavior',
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