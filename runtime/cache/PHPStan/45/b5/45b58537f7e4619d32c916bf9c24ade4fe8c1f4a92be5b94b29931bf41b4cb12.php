<?php declare(strict_types = 1);

// osfsl-D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2/db/ActiveQueryTrait.php-PHPStan\BetterReflection\Reflection\ReflectionClass-yii\db\ActiveQueryTrait
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-f4cd8ce2452caab44735609ab442240b71a8bac792d04fa0984f614f7edb78ea-8.3.29-6.70.0.0',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'yii\\db\\ActiveQueryTrait',
        'filename' => 'D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2/db/ActiveQueryTrait.php',
      ),
    ),
    'namespace' => 'yii\\db',
    'name' => 'yii\\db\\ActiveQueryTrait',
    'shortName' => 'ActiveQueryTrait',
    'isInterface' => false,
    'isTrait' => true,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => '/**
 * ActiveQueryTrait implements the common methods and properties for active record query classes.
 *
 * @author Qiang Xue <qiang.xue@gmail.com>
 * @author Carsten Brandt <mail@cebe.cc>
 * @since 2.0
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 17,
    'endLine' => 197,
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
      'modelClass' => 
      array (
        'declaringClassName' => 'yii\\db\\ActiveQueryTrait',
        'implementingClassName' => 'yii\\db\\ActiveQueryTrait',
        'name' => 'modelClass',
        'modifiers' => 1,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var class-string<ActiveRecordInterface> the name of the ActiveRecord class.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 22,
        'endLine' => 22,
        'startColumn' => 5,
        'endColumn' => 23,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'with' => 
      array (
        'declaringClassName' => 'yii\\db\\ActiveQueryTrait',
        'implementingClassName' => 'yii\\db\\ActiveQueryTrait',
        'name' => 'with',
        'modifiers' => 1,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var array|null a list of relations that this query should be performed with
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 26,
        'endLine' => 26,
        'startColumn' => 5,
        'endColumn' => 17,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'asArray' => 
      array (
        'declaringClassName' => 'yii\\db\\ActiveQueryTrait',
        'implementingClassName' => 'yii\\db\\ActiveQueryTrait',
        'name' => 'asArray',
        'modifiers' => 1,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var bool whether to return each record as an array. If false (default), an object
 * of [[modelClass]] will be created to represent each record.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 31,
        'endLine' => 31,
        'startColumn' => 5,
        'endColumn' => 20,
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
      'asArray' => 
      array (
        'name' => 'asArray',
        'parameters' => 
        array (
          'value' => 
          array (
            'name' => 'value',
            'default' => 
            array (
              'code' => 'true',
              'attributes' => 
              array (
                'startLine' => 39,
                'endLine' => 39,
                'startTokenPos' => 49,
                'startFilePos' => 1125,
                'endTokenPos' => 49,
                'endFilePos' => 1128,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 39,
            'endLine' => 39,
            'startColumn' => 29,
            'endColumn' => 41,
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
 * Sets the [[asArray]] property.
 * @param bool $value whether to return the query results in terms of arrays instead of Active Records.
 * @return $this the query object itself
 */',
        'startLine' => 39,
        'endLine' => 43,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\ActiveQueryTrait',
        'implementingClassName' => 'yii\\db\\ActiveQueryTrait',
        'currentClassName' => 'yii\\db\\ActiveQueryTrait',
        'aliasName' => NULL,
      ),
      'with' => 
      array (
        'name' => 'with',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Specifies the relations with which this query should be performed.
 *
 * The parameters to this method can be either one or multiple strings, or a single array
 * of relation names and the optional callbacks to customize the relations.
 *
 * A relation name can refer to a relation defined in [[modelClass]]
 * or a sub-relation that stands for a relation of a related record.
 * For example, `orders.address` means the `address` relation defined
 * in the model class corresponding to the `orders` relation.
 *
 * The following are some usage examples:
 *
 * ```
 * // find customers together with their orders and country
 * Customer::find()->with(\'orders\', \'country\')->all();
 * // find customers together with their orders and the orders\' shipping address
 * Customer::find()->with(\'orders.address\')->all();
 * // find customers together with their country and orders of status 1
 * Customer::find()->with([
 *     \'orders\' => function (\\yii\\db\\ActiveQuery $query) {
 *         $query->andWhere(\'status = 1\');
 *     },
 *     \'country\',
 * ])->all();
 * ```
 *
 * You can call `with()` multiple times. Each call will add relations to the existing ones.
 * For example, the following two statements are equivalent:
 *
 * ```
 * Customer::find()->with(\'orders\', \'country\')->all();
 * Customer::find()->with(\'orders\')->with(\'country\')->all();
 * ```
 *
 * @return $this the query object itself
 */',
        'startLine' => 82,
        'endLine' => 104,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => true,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\ActiveQueryTrait',
        'implementingClassName' => 'yii\\db\\ActiveQueryTrait',
        'currentClassName' => 'yii\\db\\ActiveQueryTrait',
        'aliasName' => NULL,
      ),
      'createModels' => 
      array (
        'name' => 'createModels',
        'parameters' => 
        array (
          'rows' => 
          array (
            'name' => 'rows',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 112,
            'endLine' => 112,
            'startColumn' => 37,
            'endColumn' => 41,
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
 * Converts found rows into model instances.
 * @param array $rows
 * @return array|ActiveRecord[]
 * @since 2.0.11
 */',
        'startLine' => 112,
        'endLine' => 128,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\ActiveQueryTrait',
        'implementingClassName' => 'yii\\db\\ActiveQueryTrait',
        'currentClassName' => 'yii\\db\\ActiveQueryTrait',
        'aliasName' => NULL,
      ),
      'findWith' => 
      array (
        'name' => 'findWith',
        'parameters' => 
        array (
          'with' => 
          array (
            'name' => 'with',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 136,
            'endLine' => 136,
            'startColumn' => 30,
            'endColumn' => 34,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'models' => 
          array (
            'name' => 'models',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => true,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 136,
            'endLine' => 136,
            'startColumn' => 37,
            'endColumn' => 44,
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
 * Finds records corresponding to one or multiple relations and populates them into the primary models.
 * @param array $with a list of relations that this query should be performed with. Please
 * refer to [[with()]] for details about specifying this parameter.
 * @param array|ActiveRecord[] $models the primary models (can be either AR instances or arrays)
 */',
        'startLine' => 136,
        'endLine' => 157,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\ActiveQueryTrait',
        'implementingClassName' => 'yii\\db\\ActiveQueryTrait',
        'currentClassName' => 'yii\\db\\ActiveQueryTrait',
        'aliasName' => NULL,
      ),
      'normalizeRelations' => 
      array (
        'name' => 'normalizeRelations',
        'parameters' => 
        array (
          'model' => 
          array (
            'name' => 'model',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 164,
            'endLine' => 164,
            'startColumn' => 41,
            'endColumn' => 46,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'with' => 
          array (
            'name' => 'with',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 164,
            'endLine' => 164,
            'startColumn' => 49,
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
 * @param ActiveRecord $model
 * @param array $with
 * @return ActiveQueryInterface[]
 */',
        'startLine' => 164,
        'endLine' => 196,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\ActiveQueryTrait',
        'implementingClassName' => 'yii\\db\\ActiveQueryTrait',
        'currentClassName' => 'yii\\db\\ActiveQueryTrait',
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