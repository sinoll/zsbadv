<?php declare(strict_types = 1);

// osfsl-D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2/base/Arrayable.php-PHPStan\BetterReflection\Reflection\ReflectionClass-yii\base\Arrayable
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-090130bd6ec9df769db432df9ed214221f129e018aeb6083bf0d8336358ef32c-8.3.29-6.70.0.0',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'yii\\base\\Arrayable',
        'filename' => 'D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2/base/Arrayable.php',
      ),
    ),
    'namespace' => 'yii\\base',
    'name' => 'yii\\base\\Arrayable',
    'shortName' => 'Arrayable',
    'isInterface' => true,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => '/**
 * Arrayable is the interface that should be implemented by classes who want to support customizable representation of their instances.
 *
 * For example, if a class implements Arrayable, by calling [[toArray()]], an instance of this class
 * can be turned into an array (including all its embedded objects) which can then be further transformed easily
 * into other formats, such as JSON, XML.
 *
 * The methods [[fields()]] and [[extraFields()]] allow the implementing classes to customize how and which of their data
 * should be formatted and put into the result of [[toArray()]].
 *
 * @author Qiang Xue <qiang.xue@gmail.com>
 * @since 2.0
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 23,
    'endLine' => 92,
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
    ),
    'immediateMethods' => 
    array (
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
 * @return array the list of field names or field definitions.
 * @see toArray()
 */',
        'startLine' => 64,
        'endLine' => 64,
        'startColumn' => 5,
        'endColumn' => 29,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Arrayable',
        'implementingClassName' => 'yii\\base\\Arrayable',
        'currentClassName' => 'yii\\base\\Arrayable',
        'aliasName' => NULL,
      ),
      'extraFields' => 
      array (
        'name' => 'extraFields',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the list of additional fields that can be returned by [[toArray()]] in addition to those listed in [[fields()]].
 *
 * This method is similar to [[fields()]] except that the list of fields declared
 * by this method are not returned by default by [[toArray()]]. Only when a field in the list
 * is explicitly requested, will it be included in the result of [[toArray()]].
 *
 * @return array the list of expandable field names or field definitions. Please refer
 * to [[fields()]] on the format of the return value.
 * @see toArray()
 * @see fields()
 */',
        'startLine' => 78,
        'endLine' => 78,
        'startColumn' => 5,
        'endColumn' => 34,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Arrayable',
        'implementingClassName' => 'yii\\base\\Arrayable',
        'currentClassName' => 'yii\\base\\Arrayable',
        'aliasName' => NULL,
      ),
      'toArray' => 
      array (
        'name' => 'toArray',
        'parameters' => 
        array (
          'fields' => 
          array (
            'name' => 'fields',
            'default' => 
            array (
              'code' => '[]',
              'attributes' => 
              array (
                'startLine' => 91,
                'endLine' => 91,
                'startTokenPos' => 52,
                'startFilePos' => 3997,
                'endTokenPos' => 53,
                'endFilePos' => 3998,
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
            'startLine' => 91,
            'endLine' => 91,
            'startColumn' => 29,
            'endColumn' => 46,
            'parameterIndex' => 0,
            'isOptional' => true,
          ),
          'expand' => 
          array (
            'name' => 'expand',
            'default' => 
            array (
              'code' => '[]',
              'attributes' => 
              array (
                'startLine' => 91,
                'endLine' => 91,
                'startTokenPos' => 62,
                'startFilePos' => 4017,
                'endTokenPos' => 63,
                'endFilePos' => 4018,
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
            'startLine' => 91,
            'endLine' => 91,
            'startColumn' => 49,
            'endColumn' => 66,
            'parameterIndex' => 1,
            'isOptional' => true,
          ),
          'recursive' => 
          array (
            'name' => 'recursive',
            'default' => 
            array (
              'code' => 'true',
              'attributes' => 
              array (
                'startLine' => 91,
                'endLine' => 91,
                'startTokenPos' => 70,
                'startFilePos' => 4034,
                'endTokenPos' => 70,
                'endFilePos' => 4037,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 91,
            'endLine' => 91,
            'startColumn' => 69,
            'endColumn' => 85,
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
 * Converts the object into an array.
 *
 * @param array $fields the fields that the output array should contain. Fields not specified
 * in [[fields()]] will be ignored. If this parameter is empty, all fields as specified in [[fields()]] will be returned.
 * @param array $expand the additional fields that the output array should contain.
 * Fields not specified in [[extraFields()]] will be ignored. If this parameter is empty, no extra fields
 * will be returned.
 * @param bool $recursive whether to recursively return array representation of embedded objects.
 * @return array the array representation of the object
 */',
        'startLine' => 91,
        'endLine' => 91,
        'startColumn' => 5,
        'endColumn' => 87,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\Arrayable',
        'implementingClassName' => 'yii\\base\\Arrayable',
        'currentClassName' => 'yii\\base\\Arrayable',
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