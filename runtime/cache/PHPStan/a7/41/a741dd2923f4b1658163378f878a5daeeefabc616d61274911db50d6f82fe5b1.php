<?php declare(strict_types = 1);

// osfsl-D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2/base/Model.php-PHPStan\BetterReflection\Reflection\ReflectionClass-yii\base\Model
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-ac9810deae3efaa2b9dc3d6d3e2f71337143a3a39b6e0e1ff36bc65c9c5ad3ca-8.3.29-6.70.0.0',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'yii\\base\\Model',
        'filename' => 'D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2/base/Model.php',
      ),
    ),
    'namespace' => 'yii\\base',
    'name' => 'yii\\base\\Model',
    'shortName' => 'Model',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => '/**
 * Model is the base class for data models.
 *
 * Model implements the following commonly used features:
 *
 * - attribute declaration: by default, every public class member is considered as
 *   a model attribute
 * - attribute labels: each attribute may be associated with a label for display purpose
 * - massive attribute assignment
 * - scenario-based validation
 *
 * Model also raises the following events when performing data validation:
 *
 * - [[EVENT_BEFORE_VALIDATE]]: an event raised at the beginning of [[validate()]]
 * - [[EVENT_AFTER_VALIDATE]]: an event raised at the end of [[validate()]]
 *
 * You may directly use Model to store model data, or extend it with customization.
 *
 * For more details and usage information on Model, see the [guide article on models](guide:structure-models).
 *
 * @property-read array $errors Errors for all attributes. This is a two-dimensional
 * array of errors for all attributes, similar to the following:
 *
 * ```
 * [
 *     \'username\' => [
 *         \'Username is required.\',
 *         \'Username must contain only word characters.\',
 *     ],
 *     \'email\' => [
 *         \'Email address is invalid.\',
 *     ]
 * ]
 * ```
 *
 * Empty array if no errors.
 * @property-read Validator[] $activeValidators The validators applicable to the current [[scenario]].
 * @property array<string, mixed> $attributes Attribute values (name => value). Note that the type of this
 * property differs in getter and setter. See [[getAttributes()]] and [[setAttributes()]] for details.
 * @property-read array<string, string> $firstErrors The first errors. The array keys are the attribute names,
 * and the array values are the corresponding error messages. An empty array will be returned if there is no
 * error.
 * @property-read ArrayIterator<string, mixed> $iterator An iterator for traversing the items in the list.
 * @property string $scenario The scenario that this model is in. Defaults to [[SCENARIO_DEFAULT]].
 * @property-read ArrayObject<int, Validator>|Validator[] $validators All the validators declared in the
 * model.
 *
 * @author Qiang Xue <qiang.xue@gmail.com>
 * @since 2.0
 *
 * @implements IteratorAggregate<string, mixed>
 * @implements ArrayAccess<string, mixed>
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 73,
    'endLine' => 1087,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => 'yii\\base\\Component',
    'implementsClassNames' => 
    array (
      0 => 'yii\\base\\StaticInstanceInterface',
      1 => 'IteratorAggregate',
      2 => 'ArrayAccess',
      3 => 'yii\\base\\Arrayable',
    ),
    'traitClassNames' => 
    array (
      0 => 'yii\\base\\ArrayableTrait',
      1 => 'yii\\base\\StaticInstanceTrait',
    ),
    'immediateConstants' => 
    array (
      'SCENARIO_DEFAULT' => 
      array (
        'declaringClassName' => 'yii\\base\\Model',
        'implementingClassName' => 'yii\\base\\Model',
        'name' => 'SCENARIO_DEFAULT',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '\'default\'',
          'attributes' => 
          array (
            'startLine' => 81,
            'endLine' => 81,
            'startTokenPos' => 98,
            'startFilePos' => 2957,
            'endTokenPos' => 98,
            'endFilePos' => 2965,
          ),
        ),
        'docComment' => '/**
 * The name of the default scenario.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 81,
        'endLine' => 81,
        'startColumn' => 5,
        'endColumn' => 46,
      ),
      'EVENT_BEFORE_VALIDATE' => 
      array (
        'declaringClassName' => 'yii\\base\\Model',
        'implementingClassName' => 'yii\\base\\Model',
        'name' => 'EVENT_BEFORE_VALIDATE',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '\'beforeValidate\'',
          'attributes' => 
          array (
            'startLine' => 86,
            'endLine' => 86,
            'startTokenPos' => 111,
            'startFilePos' => 3186,
            'endTokenPos' => 111,
            'endFilePos' => 3201,
          ),
        ),
        'docComment' => '/**
 * @event ModelEvent an event raised at the beginning of [[validate()]]. You may set
 * [[ModelEvent::isValid]] to be false to stop the validation.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 86,
        'endLine' => 86,
        'startColumn' => 5,
        'endColumn' => 58,
      ),
      'EVENT_AFTER_VALIDATE' => 
      array (
        'declaringClassName' => 'yii\\base\\Model',
        'implementingClassName' => 'yii\\base\\Model',
        'name' => 'EVENT_AFTER_VALIDATE',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '\'afterValidate\'',
          'attributes' => 
          array (
            'startLine' => 90,
            'endLine' => 90,
            'startTokenPos' => 124,
            'startFilePos' => 3329,
            'endTokenPos' => 124,
            'endFilePos' => 3343,
          ),
        ),
        'docComment' => '/**
 * @event Event an event raised at the end of [[validate()]]
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 90,
        'endLine' => 90,
        'startColumn' => 5,
        'endColumn' => 56,
      ),
    ),
    'immediateProperties' => 
    array (
      '_errors' => 
      array (
        'declaringClassName' => 'yii\\base\\Model',
        'implementingClassName' => 'yii\\base\\Model',
        'name' => '_errors',
        'modifiers' => 4,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var array|null validation errors (attribute name => array of errors)
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 94,
        'endLine' => 94,
        'startColumn' => 5,
        'endColumn' => 21,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      '_validators' => 
      array (
        'declaringClassName' => 'yii\\base\\Model',
        'implementingClassName' => 'yii\\base\\Model',
        'name' => '_validators',
        'modifiers' => 4,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var ArrayObject<int, Validator>|null list of validators
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 98,
        'endLine' => 98,
        'startColumn' => 5,
        'endColumn' => 25,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      '_scenario' => 
      array (
        'declaringClassName' => 'yii\\base\\Model',
        'implementingClassName' => 'yii\\base\\Model',
        'name' => '_scenario',
        'modifiers' => 4,
        'type' => NULL,
        'default' => 
        array (
          'code' => 'self::SCENARIO_DEFAULT',
          'attributes' => 
          array (
            'startLine' => 102,
            'endLine' => 102,
            'startTokenPos' => 149,
            'startFilePos' => 3656,
            'endTokenPos' => 151,
            'endFilePos' => 3677,
          ),
        ),
        'docComment' => '/**
 * @var string current scenario
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 102,
        'endLine' => 102,
        'startColumn' => 5,
        'endColumn' => 48,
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
      'rules' => 
      array (
        'name' => 'rules',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the validation rules for attributes.
 *
 * Validation rules are used by [[validate()]] to check if attribute values are valid.
 * Child classes may override this method to declare different validation rules.
 *
 * Each rule is an array with the following structure:
 *
 * ```
 * [
 *     [\'attribute1\', \'attribute2\'],
 *     \'validator type\',
 *     \'on\' => [\'scenario1\', \'scenario2\'],
 *     //...other parameters...
 * ]
 * ```
 *
 * where
 *
 *  - attribute list: required, specifies the attributes array to be validated, for single attribute you can pass a string;
 *  - validator type: required, specifies the validator to be used. It can be a built-in validator name,
 *    a method name of the model class, an anonymous function, or a validator class name.
 *  - on: optional, specifies the [[scenario|scenarios]] array in which the validation
 *    rule can be applied. If this option is not set, the rule will apply to all scenarios.
 *  - additional name-value pairs can be specified to initialize the corresponding validator properties.
 *    Please refer to individual validator class API for possible properties.
 *
 * A validator can be either an object of a class extending [[Validator]], or a model class method
 * (called *inline validator*) that has the following signature:
 *
 * ```
 * // $params refers to validation parameters given in the rule
 * function validatorName($attribute, $params)
 * ```
 *
 * In the above `$attribute` refers to the attribute currently being validated while `$params` contains an array of
 * validator configuration options such as `max` in case of `string` validator. The value of the attribute currently being validated
 * can be accessed as `$this->$attribute`. Note the `$` before `attribute`; this is taking the value of the variable
 * `$attribute` and using it as the name of the property to access.
 *
 * Yii also provides a set of [[Validator::builtInValidators|built-in validators]].
 * Each one has an alias name which can be used when specifying a validation rule.
 *
 * Below are some examples:
 *
 * ```
 * [
 *     // built-in "required" validator
 *     [[\'username\', \'password\'], \'required\'],
 *     // built-in "string" validator customized with "min" and "max" properties
 *     [\'username\', \'string\', \'min\' => 3, \'max\' => 12],
 *     // built-in "compare" validator that is used in "register" scenario only
 *     [\'password\', \'compare\', \'compareAttribute\' => \'password2\', \'on\' => \'register\'],
 *     // an inline validator defined via the "authenticate()" method in the model class
 *     [\'password\', \'authenticate\', \'on\' => \'login\'],
 *     // a validator of class "DateRangeValidator"
 *     [\'dateRange\', \'DateRangeValidator\'],
 * ];
 * ```
 *
 * Note, in order to inherit rules defined in the parent class, a child class needs to
 * merge the parent rules with child rules using functions such as `array_merge()`.
 *
 * @return array<int, array<array-key, mixed>|Validator> validation rules
 * @see scenarios()
 */',
        'startLine' => 171,
        'endLine' => 174,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Model',
        'implementingClassName' => 'yii\\base\\Model',
        'currentClassName' => 'yii\\base\\Model',
        'aliasName' => NULL,
      ),
      'scenarios' => 
      array (
        'name' => 'scenarios',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns a list of scenarios and the corresponding active attributes.
 *
 * An active attribute is one that is subject to validation in the current scenario.
 * The returned array should be in the following format:
 *
 * ```
 * [
 *     \'scenario1\' => [\'attribute11\', \'attribute12\', ...],
 *     \'scenario2\' => [\'attribute21\', \'attribute22\', ...],
 *     ...
 * ]
 * ```
 *
 * By default, an active attribute is considered safe and can be massively assigned.
 * If an attribute should NOT be massively assigned (thus considered unsafe),
 * please prefix the attribute with an exclamation character (e.g. `\'!rank\'`).
 *
 * The default implementation of this method will return all scenarios found in the [[rules()]]
 * declaration. A special scenario named [[SCENARIO_DEFAULT]] will contain all attributes
 * found in the [[rules()]]. Each scenario will be associated with the attributes that
 * are being validated by the validation rules that apply to the scenario.
 *
 * @return array<string, string[]> a list of scenarios and the corresponding active attributes.
 */',
        'startLine' => 201,
        'endLine' => 245,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Model',
        'implementingClassName' => 'yii\\base\\Model',
        'currentClassName' => 'yii\\base\\Model',
        'aliasName' => NULL,
      ),
      'formName' => 
      array (
        'name' => 'formName',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the form name that this model class should use.
 *
 * The form name is mainly used by [[\\yii\\widgets\\ActiveForm]] to determine how to name
 * the input fields for the attributes in a model. If the form name is "A" and an attribute
 * name is "b", then the corresponding input name would be "A[b]". If the form name is
 * an empty string, then the input name would be "b".
 *
 * The purpose of the above naming schema is that for forms which contain multiple different models,
 * the attributes of each model are grouped in sub-arrays of the POST-data and it is easier to
 * differentiate between them.
 *
 * By default, this method returns the model class name (without the namespace part)
 * as the form name. You may override it when the model is used in different forms.
 *
 * @return string the form name of this model class.
 * @see load()
 * @throws InvalidConfigException when form is defined with anonymous class and `formName()` method is
 * not overridden.
 */',
        'startLine' => 267,
        'endLine' => 274,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Model',
        'implementingClassName' => 'yii\\base\\Model',
        'currentClassName' => 'yii\\base\\Model',
        'aliasName' => NULL,
      ),
      'attributes' => 
      array (
        'name' => 'attributes',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the list of attribute names.
 *
 * By default, this method returns all public non-static properties of the class.
 * You may override this method to change the default behavior.
 *
 * @return string[] list of attribute names.
 */',
        'startLine' => 284,
        'endLine' => 295,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Model',
        'implementingClassName' => 'yii\\base\\Model',
        'currentClassName' => 'yii\\base\\Model',
        'aliasName' => NULL,
      ),
      'attributeLabels' => 
      array (
        'name' => 'attributeLabels',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the attribute labels.
 *
 * Attribute labels are mainly used for display purpose. For example, given an attribute
 * `firstName`, we can declare a label `First Name` which is more user-friendly and can
 * be displayed to end users.
 *
 * By default an attribute label is generated using [[generateAttributeLabel()]].
 * This method allows you to explicitly specify attribute labels.
 *
 * Note, in order to inherit labels defined in the parent class, a child class needs to
 * merge the parent labels with child labels using functions such as `array_merge()`.
 *
 * @return array<string, string> attribute labels (name => label)
 * @see generateAttributeLabel()
 */',
        'startLine' => 313,
        'endLine' => 316,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Model',
        'implementingClassName' => 'yii\\base\\Model',
        'currentClassName' => 'yii\\base\\Model',
        'aliasName' => NULL,
      ),
      'attributeHints' => 
      array (
        'name' => 'attributeHints',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the attribute hints.
 *
 * Attribute hints are mainly used for display purpose. For example, given an attribute
 * `isPublic`, we can declare a hint `Whether the post should be visible for not logged in users`,
 * which provides user-friendly description of the attribute meaning and can be displayed to end users.
 *
 * Unlike label hint will not be generated, if its explicit declaration is omitted.
 *
 * Note, in order to inherit hints defined in the parent class, a child class needs to
 * merge the parent hints with child hints using functions such as `array_merge()`.
 *
 * @return array<string, string> attribute hints (name => hint)
 * @since 2.0.4
 */',
        'startLine' => 333,
        'endLine' => 336,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Model',
        'implementingClassName' => 'yii\\base\\Model',
        'currentClassName' => 'yii\\base\\Model',
        'aliasName' => NULL,
      ),
      'validate' => 
      array (
        'name' => 'validate',
        'parameters' => 
        array (
          'attributeNames' => 
          array (
            'name' => 'attributeNames',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 361,
                'endLine' => 361,
                'startTokenPos' => 759,
                'startFilePos' => 15066,
                'endTokenPos' => 759,
                'endFilePos' => 15069,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 361,
            'endLine' => 361,
            'startColumn' => 30,
            'endColumn' => 51,
            'parameterIndex' => 0,
            'isOptional' => true,
          ),
          'clearErrors' => 
          array (
            'name' => 'clearErrors',
            'default' => 
            array (
              'code' => 'true',
              'attributes' => 
              array (
                'startLine' => 361,
                'endLine' => 361,
                'startTokenPos' => 766,
                'startFilePos' => 15087,
                'endTokenPos' => 766,
                'endFilePos' => 15090,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 361,
            'endLine' => 361,
            'startColumn' => 54,
            'endColumn' => 72,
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
 * Performs the data validation.
 *
 * This method executes the validation rules applicable to the current [[scenario]].
 * The following criteria are used to determine whether a rule is currently applicable:
 *
 * - the rule must be associated with the attributes relevant to the current scenario;
 * - the rules must be effective for the current scenario.
 *
 * This method will call [[beforeValidate()]] and [[afterValidate()]] before and
 * after the actual validation, respectively. If [[beforeValidate()]] returns false,
 * the validation will be cancelled and [[afterValidate()]] will not be called.
 *
 * Errors found during the validation can be retrieved via [[getErrors()]],
 * [[getFirstErrors()]] and [[getFirstError()]].
 *
 * @param string[]|string|null $attributeNames attribute name or list of attribute names
 * that should be validated. If this parameter is empty, it means any attribute listed in
 * the applicable validation rules should be validated.
 * @param bool $clearErrors whether to call [[clearErrors()]] before performing validation
 * @return bool whether the validation is successful without any error.
 * @throws InvalidArgumentException if the current scenario is unknown.
 */',
        'startLine' => 361,
        'endLine' => 389,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Model',
        'implementingClassName' => 'yii\\base\\Model',
        'currentClassName' => 'yii\\base\\Model',
        'aliasName' => NULL,
      ),
      'beforeValidate' => 
      array (
        'name' => 'beforeValidate',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * This method is invoked before validation starts.
 * The default implementation raises a `beforeValidate` event.
 * You may override this method to do preliminary checks before validation.
 * Make sure the parent implementation is invoked so that the event can be raised.
 * @return bool whether the validation should be executed. Defaults to true.
 * If false is returned, the validation will stop and the model is considered invalid.
 */',
        'startLine' => 399,
        'endLine' => 405,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Model',
        'implementingClassName' => 'yii\\base\\Model',
        'currentClassName' => 'yii\\base\\Model',
        'aliasName' => NULL,
      ),
      'afterValidate' => 
      array (
        'name' => 'afterValidate',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * This method is invoked after validation ends.
 * The default implementation raises an `afterValidate` event.
 * You may override this method to do postprocessing after validation.
 * Make sure the parent implementation is invoked so that the event can be raised.
 */',
        'startLine' => 413,
        'endLine' => 416,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Model',
        'implementingClassName' => 'yii\\base\\Model',
        'currentClassName' => 'yii\\base\\Model',
        'aliasName' => NULL,
      ),
      'getValidators' => 
      array (
        'name' => 'getValidators',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns all the validators declared in [[rules()]].
 *
 * This method differs from [[getActiveValidators()]] in that the latter
 * only returns the validators applicable to the current [[scenario]].
 *
 * Because this method returns an ArrayObject object, you may
 * manipulate it by inserting or removing validators (useful in model behaviors).
 * For example,
 *
 * ```
 * $model->validators[] = $newValidator;
 * ```
 *
 * @return ArrayObject<int, Validator>|Validator[] all the validators declared in the model.
 */',
        'startLine' => 434,
        'endLine' => 441,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Model',
        'implementingClassName' => 'yii\\base\\Model',
        'currentClassName' => 'yii\\base\\Model',
        'aliasName' => NULL,
      ),
      'getActiveValidators' => 
      array (
        'name' => 'getActiveValidators',
        'parameters' => 
        array (
          'attribute' => 
          array (
            'name' => 'attribute',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 449,
                'endLine' => 449,
                'startTokenPos' => 1072,
                'startFilePos' => 18197,
                'endTokenPos' => 1072,
                'endFilePos' => 18200,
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
            'startColumn' => 41,
            'endColumn' => 57,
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
 * Returns the validators applicable to the current [[scenario]].
 * @param string|null $attribute the name of the attribute whose applicable validators should be returned.
 * If this is null, the validators for ALL attributes in the model will be returned.
 * @return Validator[] the validators applicable to the current [[scenario]].
 */',
        'startLine' => 449,
        'endLine' => 470,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Model',
        'implementingClassName' => 'yii\\base\\Model',
        'currentClassName' => 'yii\\base\\Model',
        'aliasName' => NULL,
      ),
      'createValidators' => 
      array (
        'name' => 'createValidators',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Creates validator objects based on the validation rules specified in [[rules()]].
 * Unlike [[getValidators()]], each time this method is called, a new list of validators will be returned.
 * @return ArrayObject<int, Validator> validators
 * @throws InvalidConfigException if any validation rule configuration is invalid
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
        'declaringClassName' => 'yii\\base\\Model',
        'implementingClassName' => 'yii\\base\\Model',
        'currentClassName' => 'yii\\base\\Model',
        'aliasName' => NULL,
      ),
      'isAttributeRequired' => 
      array (
        'name' => 'isAttributeRequired',
        'parameters' => 
        array (
          'attribute' => 
          array (
            'name' => 'attribute',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 509,
            'endLine' => 509,
            'startColumn' => 41,
            'endColumn' => 50,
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
 * Returns a value indicating whether the attribute is required.
 * This is determined by checking if the attribute is associated with a
 * [[\\yii\\validators\\RequiredValidator|required]] validation rule in the
 * current [[scenario]].
 *
 * Note that when the validator has a conditional validation applied using
 * [[\\yii\\validators\\RequiredValidator::$when|$when]] this method will return
 * `false` regardless of the `when` condition because it may be called be
 * before the model is loaded with data.
 *
 * @param string $attribute attribute name
 * @return bool whether the attribute is required
 */',
        'startLine' => 509,
        'endLine' => 518,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Model',
        'implementingClassName' => 'yii\\base\\Model',
        'currentClassName' => 'yii\\base\\Model',
        'aliasName' => NULL,
      ),
      'isAttributeSafe' => 
      array (
        'name' => 'isAttributeSafe',
        'parameters' => 
        array (
          'attribute' => 
          array (
            'name' => 'attribute',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 526,
            'endLine' => 526,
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
 * Returns a value indicating whether the attribute is safe for massive assignments.
 * @param string $attribute attribute name
 * @return bool whether the attribute is safe for massive assignments
 * @see safeAttributes()
 */',
        'startLine' => 526,
        'endLine' => 529,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Model',
        'implementingClassName' => 'yii\\base\\Model',
        'currentClassName' => 'yii\\base\\Model',
        'aliasName' => NULL,
      ),
      'isAttributeActive' => 
      array (
        'name' => 'isAttributeActive',
        'parameters' => 
        array (
          'attribute' => 
          array (
            'name' => 'attribute',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 537,
            'endLine' => 537,
            'startColumn' => 39,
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
 * Returns a value indicating whether the attribute is active in the current scenario.
 * @param string $attribute attribute name
 * @return bool whether the attribute is active in the current scenario
 * @see activeAttributes()
 */',
        'startLine' => 537,
        'endLine' => 540,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Model',
        'implementingClassName' => 'yii\\base\\Model',
        'currentClassName' => 'yii\\base\\Model',
        'aliasName' => NULL,
      ),
      'getAttributeLabel' => 
      array (
        'name' => 'getAttributeLabel',
        'parameters' => 
        array (
          'attribute' => 
          array (
            'name' => 'attribute',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 549,
            'endLine' => 549,
            'startColumn' => 39,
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
 * Returns the text label for the specified attribute.
 * @param string $attribute the attribute name
 * @return string the attribute label
 * @see generateAttributeLabel()
 * @see attributeLabels()
 */',
        'startLine' => 549,
        'endLine' => 553,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Model',
        'implementingClassName' => 'yii\\base\\Model',
        'currentClassName' => 'yii\\base\\Model',
        'aliasName' => NULL,
      ),
      'getAttributeHint' => 
      array (
        'name' => 'getAttributeHint',
        'parameters' => 
        array (
          'attribute' => 
          array (
            'name' => 'attribute',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 562,
            'endLine' => 562,
            'startColumn' => 38,
            'endColumn' => 47,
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
 * Returns the text hint for the specified attribute.
 * @param string $attribute the attribute name
 * @return string the attribute hint
 * @see attributeHints()
 * @since 2.0.4
 */',
        'startLine' => 562,
        'endLine' => 566,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Model',
        'implementingClassName' => 'yii\\base\\Model',
        'currentClassName' => 'yii\\base\\Model',
        'aliasName' => NULL,
      ),
      'hasErrors' => 
      array (
        'name' => 'hasErrors',
        'parameters' => 
        array (
          'attribute' => 
          array (
            'name' => 'attribute',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 573,
                'endLine' => 573,
                'startTokenPos' => 1665,
                'startFilePos' => 23060,
                'endTokenPos' => 1665,
                'endFilePos' => 23063,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 573,
            'endLine' => 573,
            'startColumn' => 31,
            'endColumn' => 47,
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
 * Returns a value indicating whether there is any validation error.
 * @param string|null $attribute attribute name. Use null to check all attributes.
 * @return bool whether there is any error.
 */',
        'startLine' => 573,
        'endLine' => 576,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Model',
        'implementingClassName' => 'yii\\base\\Model',
        'currentClassName' => 'yii\\base\\Model',
        'aliasName' => NULL,
      ),
      'getErrors' => 
      array (
        'name' => 'getErrors',
        'parameters' => 
        array (
          'attribute' => 
          array (
            'name' => 'attribute',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 599,
                'endLine' => 599,
                'startTokenPos' => 1715,
                'startFilePos' => 24013,
                'endTokenPos' => 1715,
                'endFilePos' => 24016,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 599,
            'endLine' => 599,
            'startColumn' => 31,
            'endColumn' => 47,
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
 * Returns the errors for all attributes or a single attribute.
 * @param string|null $attribute attribute name. Use null to retrieve errors for all attributes.
 * @return array<string, string[]> errors for all attributes or the specified attribute. Empty array is returned if no error.
 * Note that when returning errors for all attributes, the result is a two-dimensional array, like the following:
 *
 * ```
 * [
 *     \'username\' => [
 *         \'Username is required.\',
 *         \'Username must contain only word characters.\',
 *     ],
 *     \'email\' => [
 *         \'Email address is invalid.\',
 *     ]
 * ]
 * ```
 *
 * @see getFirstErrors()
 * @see getFirstError()
 */',
        'startLine' => 599,
        'endLine' => 606,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Model',
        'implementingClassName' => 'yii\\base\\Model',
        'currentClassName' => 'yii\\base\\Model',
        'aliasName' => NULL,
      ),
      'getFirstErrors' => 
      array (
        'name' => 'getFirstErrors',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the first error of every attribute in the model.
 * @return array<string, string> the first errors. The array keys are the attribute names, and the array
 * values are the corresponding error messages. An empty array will be returned if there is no error.
 * @see getErrors()
 * @see getFirstError()
 */',
        'startLine' => 615,
        'endLine' => 629,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Model',
        'implementingClassName' => 'yii\\base\\Model',
        'currentClassName' => 'yii\\base\\Model',
        'aliasName' => NULL,
      ),
      'getFirstError' => 
      array (
        'name' => 'getFirstError',
        'parameters' => 
        array (
          'attribute' => 
          array (
            'name' => 'attribute',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 638,
            'endLine' => 638,
            'startColumn' => 35,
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
 * Returns the first error of the specified attribute.
 * @param string $attribute attribute name.
 * @return string|null the error message. Null is returned if no error.
 * @see getErrors()
 * @see getFirstErrors()
 */',
        'startLine' => 638,
        'endLine' => 641,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Model',
        'implementingClassName' => 'yii\\base\\Model',
        'currentClassName' => 'yii\\base\\Model',
        'aliasName' => NULL,
      ),
      'getErrorSummary' => 
      array (
        'name' => 'getErrorSummary',
        'parameters' => 
        array (
          'showAllErrors' => 
          array (
            'name' => 'showAllErrors',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 652,
            'endLine' => 652,
            'startColumn' => 37,
            'endColumn' => 50,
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
 * Returns the errors for all attributes as a one-dimensional array.
 * @param bool $showAllErrors boolean, if set to true every error message for each attribute will be shown otherwise
 * only the first error message for each attribute will be shown.
 * @return string[] errors for all attributes as a one-dimensional array. Empty array is returned if no error.
 * @see getErrors()
 * @see getFirstErrors()
 * @since 2.0.14
 */',
        'startLine' => 652,
        'endLine' => 660,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Model',
        'implementingClassName' => 'yii\\base\\Model',
        'currentClassName' => 'yii\\base\\Model',
        'aliasName' => NULL,
      ),
      'addError' => 
      array (
        'name' => 'addError',
        'parameters' => 
        array (
          'attribute' => 
          array (
            'name' => 'attribute',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 667,
            'endLine' => 667,
            'startColumn' => 30,
            'endColumn' => 39,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'error' => 
          array (
            'name' => 'error',
            'default' => 
            array (
              'code' => '\'\'',
              'attributes' => 
              array (
                'startLine' => 667,
                'endLine' => 667,
                'startTokenPos' => 2018,
                'startFilePos' => 26335,
                'endTokenPos' => 2018,
                'endFilePos' => 26336,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 667,
            'endLine' => 667,
            'startColumn' => 42,
            'endColumn' => 52,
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
 * Adds a new error to the specified attribute.
 * @param string $attribute attribute name
 * @param string $error new error message
 */',
        'startLine' => 667,
        'endLine' => 670,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Model',
        'implementingClassName' => 'yii\\base\\Model',
        'currentClassName' => 'yii\\base\\Model',
        'aliasName' => NULL,
      ),
      'addErrors' => 
      array (
        'name' => 'addErrors',
        'parameters' => 
        array (
          'items' => 
          array (
            'name' => 'items',
            'default' => NULL,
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
            'startLine' => 680,
            'endLine' => 680,
            'startColumn' => 31,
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
 * Adds a list of errors.
 * @param array $items a list of errors. The array keys must be attribute names.
 * The array values should be error messages. If an attribute has multiple errors,
 * these errors must be given in terms of an array.
 * You may use the result of [[getErrors()]] as the value for this parameter.
 * @since 2.0.2
 */',
        'startLine' => 680,
        'endLine' => 691,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Model',
        'implementingClassName' => 'yii\\base\\Model',
        'currentClassName' => 'yii\\base\\Model',
        'aliasName' => NULL,
      ),
      'clearErrors' => 
      array (
        'name' => 'clearErrors',
        'parameters' => 
        array (
          'attribute' => 
          array (
            'name' => 'attribute',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 697,
                'endLine' => 697,
                'startTokenPos' => 2141,
                'startFilePos' => 27395,
                'endTokenPos' => 2141,
                'endFilePos' => 27398,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 697,
            'endLine' => 697,
            'startColumn' => 33,
            'endColumn' => 49,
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
 * Removes errors for all attributes or a single attribute.
 * @param string|null $attribute attribute name. Use null to remove errors for all attributes.
 */',
        'startLine' => 697,
        'endLine' => 704,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Model',
        'implementingClassName' => 'yii\\base\\Model',
        'currentClassName' => 'yii\\base\\Model',
        'aliasName' => NULL,
      ),
      'generateAttributeLabel' => 
      array (
        'name' => 'generateAttributeLabel',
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
            'startLine' => 714,
            'endLine' => 714,
            'startColumn' => 44,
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
 * Generates a user friendly attribute label based on the give attribute name.
 * This is done by replacing underscores, dashes and dots with blanks and
 * changing the first letter of each word to upper case.
 * For example, \'department_name\' or \'DepartmentName\' will generate \'Department Name\'.
 * @param string $name the column name
 * @return string the attribute label
 */',
        'startLine' => 714,
        'endLine' => 717,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Model',
        'implementingClassName' => 'yii\\base\\Model',
        'currentClassName' => 'yii\\base\\Model',
        'aliasName' => NULL,
      ),
      'getAttributes' => 
      array (
        'name' => 'getAttributes',
        'parameters' => 
        array (
          'names' => 
          array (
            'name' => 'names',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 727,
                'endLine' => 727,
                'startTokenPos' => 2229,
                'startFilePos' => 28615,
                'endTokenPos' => 2229,
                'endFilePos' => 28618,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 727,
            'endLine' => 727,
            'startColumn' => 35,
            'endColumn' => 47,
            'parameterIndex' => 0,
            'isOptional' => true,
          ),
          'except' => 
          array (
            'name' => 'except',
            'default' => 
            array (
              'code' => '[]',
              'attributes' => 
              array (
                'startLine' => 727,
                'endLine' => 727,
                'startTokenPos' => 2236,
                'startFilePos' => 28631,
                'endTokenPos' => 2237,
                'endFilePos' => 28632,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 727,
            'endLine' => 727,
            'startColumn' => 50,
            'endColumn' => 61,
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
 * Returns attribute values.
 * @param array|null $names list of attributes whose value needs to be returned.
 * Defaults to null, meaning all attributes listed in [[attributes()]] will be returned.
 * If it is an array, only the attributes in the array will be returned.
 * @param array $except list of attributes whose value should NOT be returned.
 * @return array<string, mixed> attribute values (name => value).
 */',
        'startLine' => 727,
        'endLine' => 741,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Model',
        'implementingClassName' => 'yii\\base\\Model',
        'currentClassName' => 'yii\\base\\Model',
        'aliasName' => NULL,
      ),
      'setAttributes' => 
      array (
        'name' => 'setAttributes',
        'parameters' => 
        array (
          'values' => 
          array (
            'name' => 'values',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 751,
            'endLine' => 751,
            'startColumn' => 35,
            'endColumn' => 41,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'safeOnly' => 
          array (
            'name' => 'safeOnly',
            'default' => 
            array (
              'code' => 'true',
              'attributes' => 
              array (
                'startLine' => 751,
                'endLine' => 751,
                'startTokenPos' => 2346,
                'startFilePos' => 29438,
                'endTokenPos' => 2346,
                'endFilePos' => 29441,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 751,
            'endLine' => 751,
            'startColumn' => 44,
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
 * Sets the attribute values in a massive way.
 * @param array $values attribute values (name => value) to be assigned to the model.
 * @param bool $safeOnly whether the assignments should only be done to the safe attributes.
 * A safe attribute is one that is associated with a validation rule in the current [[scenario]].
 * @see safeAttributes()
 * @see attributes()
 */',
        'startLine' => 751,
        'endLine' => 763,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Model',
        'implementingClassName' => 'yii\\base\\Model',
        'currentClassName' => 'yii\\base\\Model',
        'aliasName' => NULL,
      ),
      'onUnsafeAttribute' => 
      array (
        'name' => 'onUnsafeAttribute',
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
            'startLine' => 772,
            'endLine' => 772,
            'startColumn' => 39,
            'endColumn' => 43,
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
            'startLine' => 772,
            'endLine' => 772,
            'startColumn' => 46,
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
 * This method is invoked when an unsafe attribute is being massively assigned.
 * The default implementation will log a warning message if YII_DEBUG is on.
 * It does nothing otherwise.
 * @param string $name the unsafe attribute name
 * @param mixed $value the attribute value
 */',
        'startLine' => 772,
        'endLine' => 777,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Model',
        'implementingClassName' => 'yii\\base\\Model',
        'currentClassName' => 'yii\\base\\Model',
        'aliasName' => NULL,
      ),
      'getScenario' => 
      array (
        'name' => 'getScenario',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the scenario that this model is used in.
 *
 * Scenario affects how validation is performed and which attributes can
 * be massively assigned.
 *
 * @return string the scenario that this model is in. Defaults to [[SCENARIO_DEFAULT]].
 */',
        'startLine' => 787,
        'endLine' => 790,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Model',
        'implementingClassName' => 'yii\\base\\Model',
        'currentClassName' => 'yii\\base\\Model',
        'aliasName' => NULL,
      ),
      'setScenario' => 
      array (
        'name' => 'setScenario',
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
            'startLine' => 798,
            'endLine' => 798,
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
 * Sets the scenario for the model.
 * Note that this method does not check if the scenario exists or not.
 * The method [[validate()]] will perform this check.
 * @param string $value the scenario that this model is in.
 */',
        'startLine' => 798,
        'endLine' => 801,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Model',
        'implementingClassName' => 'yii\\base\\Model',
        'currentClassName' => 'yii\\base\\Model',
        'aliasName' => NULL,
      ),
      'safeAttributes' => 
      array (
        'name' => 'safeAttributes',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the attribute names that are safe to be massively assigned in the current scenario.
 *
 * @return string[] safe attribute names
 */',
        'startLine' => 808,
        'endLine' => 827,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Model',
        'implementingClassName' => 'yii\\base\\Model',
        'currentClassName' => 'yii\\base\\Model',
        'aliasName' => NULL,
      ),
      'activeAttributes' => 
      array (
        'name' => 'activeAttributes',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the attribute names that are subject to validation in the current scenario.
 * @return string[] safe attribute names
 */',
        'startLine' => 833,
        'endLine' => 848,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Model',
        'implementingClassName' => 'yii\\base\\Model',
        'currentClassName' => 'yii\\base\\Model',
        'aliasName' => NULL,
      ),
      'load' => 
      array (
        'name' => 'load',
        'parameters' => 
        array (
          'data' => 
          array (
            'name' => 'data',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 883,
            'endLine' => 883,
            'startColumn' => 26,
            'endColumn' => 30,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'formName' => 
          array (
            'name' => 'formName',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 883,
                'endLine' => 883,
                'startTokenPos' => 2856,
                'startFilePos' => 33893,
                'endTokenPos' => 2856,
                'endFilePos' => 33896,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 883,
            'endLine' => 883,
            'startColumn' => 33,
            'endColumn' => 48,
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
 * Populates the model with input data.
 *
 * This method provides a convenient shortcut for:
 *
 * ```
 * if (isset($_POST[\'FormName\'])) {
 *     $model->attributes = $_POST[\'FormName\'];
 *     if ($model->save()) {
 *         // handle success
 *     }
 * }
 * ```
 *
 * which, with `load()` can be written as:
 *
 * ```
 * if ($model->load($_POST) && $model->save()) {
 *     // handle success
 * }
 * ```
 *
 * `load()` gets the `\'FormName\'` from the model\'s [[formName()]] method (which you may override), unless the
 * `$formName` parameter is given. If the form name is empty, `load()` populates the model with the whole of `$data`,
 * instead of `$data[\'FormName\']`.
 *
 * Note, that the data being populated is subject to the safety check by [[setAttributes()]].
 *
 * @param array $data the data array to load, typically `$_POST` or `$_GET`.
 * @param string|null $formName the form name to use to load the data into the model, empty string when form not use.
 * If not set, [[formName()]] is used.
 * @return bool whether `load()` found the expected form in `$data`.
 */',
        'startLine' => 883,
        'endLine' => 897,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Model',
        'implementingClassName' => 'yii\\base\\Model',
        'currentClassName' => 'yii\\base\\Model',
        'aliasName' => NULL,
      ),
      'loadMultiple' => 
      array (
        'name' => 'loadMultiple',
        'parameters' => 
        array (
          'models' => 
          array (
            'name' => 'models',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 914,
            'endLine' => 914,
            'startColumn' => 41,
            'endColumn' => 47,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'data' => 
          array (
            'name' => 'data',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 914,
            'endLine' => 914,
            'startColumn' => 50,
            'endColumn' => 54,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
          'formName' => 
          array (
            'name' => 'formName',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 914,
                'endLine' => 914,
                'startTokenPos' => 2978,
                'startFilePos' => 35440,
                'endTokenPos' => 2978,
                'endFilePos' => 35443,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 914,
            'endLine' => 914,
            'startColumn' => 57,
            'endColumn' => 72,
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
 * Populates a set of models with the data from end user.
 * This method is mainly used to collect tabular data input.
 * The data to be loaded for each model is `$data[formName][index]`, where `formName`
 * refers to the value of [[formName()]], and `index` the index of the model in the `$models` array.
 * If [[formName()]] is empty, `$data[index]` will be used to populate each model.
 * The data being populated to each model is subject to the safety check by [[setAttributes()]].
 * @param array $models the models to be populated. Note that all models should have the same class.
 * @param array $data the data array. This is usually `$_POST` or `$_GET`, but can also be any valid array
 * supplied by end user.
 * @param string|null $formName the form name to be used for loading the data into the models.
 * If not set, it will use the [[formName()]] value of the first model in `$models`.
 * This parameter is available since version 2.0.1.
 * @return bool whether at least one of the models is successfully populated.
 */',
        'startLine' => 914,
        'endLine' => 938,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Model',
        'implementingClassName' => 'yii\\base\\Model',
        'currentClassName' => 'yii\\base\\Model',
        'aliasName' => NULL,
      ),
      'validateMultiple' => 
      array (
        'name' => 'validateMultiple',
        'parameters' => 
        array (
          'models' => 
          array (
            'name' => 'models',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 951,
            'endLine' => 951,
            'startColumn' => 45,
            'endColumn' => 51,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'attributeNames' => 
          array (
            'name' => 'attributeNames',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 951,
                'endLine' => 951,
                'startTokenPos' => 3188,
                'startFilePos' => 36834,
                'endTokenPos' => 3188,
                'endFilePos' => 36837,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 951,
            'endLine' => 951,
            'startColumn' => 54,
            'endColumn' => 75,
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
 * Validates multiple models.
 * This method will validate every model. The models being validated may
 * be of the same or different types.
 * @param array $models the models to be validated
 * @param array|null $attributeNames list of attribute names that should be validated.
 * If this parameter is empty, it means any attribute listed in the applicable
 * validation rules should be validated.
 * @return bool whether all models are valid. False will be returned if one
 * or multiple models have validation error.
 */',
        'startLine' => 951,
        'endLine' => 960,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Model',
        'implementingClassName' => 'yii\\base\\Model',
        'currentClassName' => 'yii\\base\\Model',
        'aliasName' => NULL,
      ),
      'fields' => 
      array (
        'name' => 'fields',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the list of fields that should be returned by default by [[toArray()]] when no specific fields are specified.
 *
 * A field is a named element in the returned array by [[toArray()]].
 *
 * This method should return an array of field names or field definitions.
 * If the former, the field name will be treated as an object property name whose value will be used
 * as the field value. If the latter, the array key should be the field name while the array value should be
 * the corresponding field definition which can be either an object property name or a PHP callable
 * returning the corresponding field value. The signature of the callable should be:
 *
 * ```
 * function ($model, $field) {
 *     // return field value
 * }
 * ```
 *
 * For example, the following code declares four fields:
 *
 * - `email`: the field name is the same as the property name `email`;
 * - `firstName` and `lastName`: the field names are `firstName` and `lastName`, and their
 *   values are obtained from the `first_name` and `last_name` properties;
 * - `fullName`: the field name is `fullName`. Its value is obtained by concatenating `first_name`
 *   and `last_name`.
 *
 * ```
 * return [
 *     \'email\',
 *     \'firstName\' => \'first_name\',
 *     \'lastName\' => \'last_name\',
 *     \'fullName\' => function ($model) {
 *         return $model->first_name . \' \' . $model->last_name;
 *     },
 * ];
 * ```
 *
 * In this method, you may also want to return different lists of fields based on some context
 * information. For example, depending on [[scenario]] or the privilege of the current application user,
 * you may return different sets of visible fields or filter out some fields.
 *
 * The default implementation of this method returns [[attributes()]] indexed by the same attribute names.
 *
 * @return array the list of field names or field definitions.
 * @see toArray()
 */',
        'startLine' => 1007,
        'endLine' => 1012,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Model',
        'implementingClassName' => 'yii\\base\\Model',
        'currentClassName' => 'yii\\base\\Model',
        'aliasName' => NULL,
      ),
      'getIterator' => 
      array (
        'name' => 'getIterator',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
          0 => 
          array (
            'name' => 'ReturnTypeWillChange',
            'isRepeated' => false,
            'arguments' => 
            array (
            ),
          ),
        ),
        'docComment' => '/**
 * Returns an iterator for traversing the attributes in the model.
 * This method is required by the interface [[\\IteratorAggregate]].
 * @return ArrayIterator<string, mixed> an iterator for traversing the items in the list.
 */',
        'startLine' => 1019,
        'endLine' => 1024,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Model',
        'implementingClassName' => 'yii\\base\\Model',
        'currentClassName' => 'yii\\base\\Model',
        'aliasName' => NULL,
      ),
      'offsetExists' => 
      array (
        'name' => 'offsetExists',
        'parameters' => 
        array (
          'offset' => 
          array (
            'name' => 'offset',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1034,
            'endLine' => 1034,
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
          0 => 
          array (
            'name' => 'ReturnTypeWillChange',
            'isRepeated' => false,
            'arguments' => 
            array (
            ),
          ),
        ),
        'docComment' => '/**
 * Returns whether there is an element at the specified offset.
 * This method is required by the SPL interface [[\\ArrayAccess]].
 * It is implicitly called when you use something like `isset($model[$offset])`.
 * @param string $offset the offset to check on.
 * @return bool whether or not an offset exists.
 */',
        'startLine' => 1033,
        'endLine' => 1037,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Model',
        'implementingClassName' => 'yii\\base\\Model',
        'currentClassName' => 'yii\\base\\Model',
        'aliasName' => NULL,
      ),
      'offsetGet' => 
      array (
        'name' => 'offsetGet',
        'parameters' => 
        array (
          'offset' => 
          array (
            'name' => 'offset',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1047,
            'endLine' => 1047,
            'startColumn' => 31,
            'endColumn' => 37,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
          0 => 
          array (
            'name' => 'ReturnTypeWillChange',
            'isRepeated' => false,
            'arguments' => 
            array (
            ),
          ),
        ),
        'docComment' => '/**
 * Returns the element at the specified offset.
 * This method is required by the SPL interface [[\\ArrayAccess]].
 * It is implicitly called when you use something like `$value = $model[$offset];`.
 * @param string $offset the offset to retrieve element.
 * @return mixed the element at the offset, null if no element is found at the offset
 */',
        'startLine' => 1046,
        'endLine' => 1050,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Model',
        'implementingClassName' => 'yii\\base\\Model',
        'currentClassName' => 'yii\\base\\Model',
        'aliasName' => NULL,
      ),
      'offsetSet' => 
      array (
        'name' => 'offsetSet',
        'parameters' => 
        array (
          'offset' => 
          array (
            'name' => 'offset',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1060,
            'endLine' => 1060,
            'startColumn' => 31,
            'endColumn' => 37,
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
            'startLine' => 1060,
            'endLine' => 1060,
            'startColumn' => 40,
            'endColumn' => 45,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
          0 => 
          array (
            'name' => 'ReturnTypeWillChange',
            'isRepeated' => false,
            'arguments' => 
            array (
            ),
          ),
        ),
        'docComment' => '/**
 * Sets the element at the specified offset.
 * This method is required by the SPL interface [[\\ArrayAccess]].
 * It is implicitly called when you use something like `$model[$offset] = $value;`.
 * @param string $offset the offset to set element
 * @param mixed $value the element value
 */',
        'startLine' => 1059,
        'endLine' => 1063,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Model',
        'implementingClassName' => 'yii\\base\\Model',
        'currentClassName' => 'yii\\base\\Model',
        'aliasName' => NULL,
      ),
      'offsetUnset' => 
      array (
        'name' => 'offsetUnset',
        'parameters' => 
        array (
          'offset' => 
          array (
            'name' => 'offset',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1072,
            'endLine' => 1072,
            'startColumn' => 33,
            'endColumn' => 39,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
          0 => 
          array (
            'name' => 'ReturnTypeWillChange',
            'isRepeated' => false,
            'arguments' => 
            array (
            ),
          ),
        ),
        'docComment' => '/**
 * Sets the element value at the specified offset to null.
 * This method is required by the SPL interface [[\\ArrayAccess]].
 * It is implicitly called when you use something like `unset($model[$offset])`.
 * @param string $offset the offset to unset element
 */',
        'startLine' => 1071,
        'endLine' => 1075,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Model',
        'implementingClassName' => 'yii\\base\\Model',
        'currentClassName' => 'yii\\base\\Model',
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
 * {@inheritdoc}
 */',
        'startLine' => 1080,
        'endLine' => 1086,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Model',
        'implementingClassName' => 'yii\\base\\Model',
        'currentClassName' => 'yii\\base\\Model',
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