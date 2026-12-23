<?php declare(strict_types = 1);

// osfsl-D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2/db/ActiveQueryInterface.php-PHPStan\BetterReflection\Reflection\ReflectionClass-yii\db\ActiveQueryInterface
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-375edf6026f3191b8fb030e136ef9ec40a2f8352d83baf5fc655929190002c50-8.3.29-6.70.0.0',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'yii\\db\\ActiveQueryInterface',
        'filename' => 'D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2/db/ActiveQueryInterface.php',
      ),
    ),
    'namespace' => 'yii\\db',
    'name' => 'yii\\db\\ActiveQueryInterface',
    'shortName' => 'ActiveQueryInterface',
    'isInterface' => true,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => '/**
 * ActiveQueryInterface defines the common interface to be implemented by active record query classes.
 *
 * That are methods for either normal queries that return active records but also relational queries
 * in which the query represents a relation between two active record classes and will return related
 * records only.
 *
 * A class implementing this interface should also use [[ActiveQueryTrait]] and [[ActiveRelationTrait]].
 *
 * @author Qiang Xue <qiang.xue@gmail.com>
 * @author Carsten Brandt <mail@cebe.cc>
 * @since 2.0
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 23,
    'endLine' => 109,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => NULL,
    'implementsClassNames' => 
    array (
      0 => 'yii\\db\\QueryInterface',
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
                'startLine' => 30,
                'endLine' => 30,
                'startTokenPos' => 32,
                'startFilePos' => 1045,
                'endTokenPos' => 32,
                'endFilePos' => 1048,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 30,
            'endLine' => 30,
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
        'startLine' => 30,
        'endLine' => 30,
        'startColumn' => 5,
        'endColumn' => 43,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\ActiveQueryInterface',
        'implementingClassName' => 'yii\\db\\ActiveQueryInterface',
        'currentClassName' => 'yii\\db\\ActiveQueryInterface',
        'aliasName' => NULL,
      ),
      'one' => 
      array (
        'name' => 'one',
        'parameters' => 
        array (
          'db' => 
          array (
            'name' => 'db',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 40,
                'endLine' => 40,
                'startTokenPos' => 48,
                'startFilePos' => 1614,
                'endTokenPos' => 48,
                'endFilePos' => 1617,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 40,
            'endLine' => 40,
            'startColumn' => 25,
            'endColumn' => 34,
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
 * Executes query and returns a single row of result.
 * @param Connection|null $db the DB connection used to create the DB command.
 * If `null`, the DB connection returned by [[ActiveQueryTrait::$modelClass|modelClass]] will be used.
 * @return ActiveRecordInterface|array|null a single row of query result. Depending on the setting of [[asArray]],
 * the query result may be either an array or an ActiveRecord object. `null` will be returned
 * if the query results in nothing.
 */',
        'startLine' => 40,
        'endLine' => 40,
        'startColumn' => 5,
        'endColumn' => 36,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\ActiveQueryInterface',
        'implementingClassName' => 'yii\\db\\ActiveQueryInterface',
        'currentClassName' => 'yii\\db\\ActiveQueryInterface',
        'aliasName' => NULL,
      ),
      'indexBy' => 
      array (
        'name' => 'indexBy',
        'parameters' => 
        array (
          'column' => 
          array (
            'name' => 'column',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 59,
            'endLine' => 59,
            'startColumn' => 29,
            'endColumn' => 35,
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
 * Sets the [[indexBy]] property.
 * @param string|callable $column the name of the column by which the query results should be indexed by.
 * This can also be a callable (e.g. anonymous function) that returns the index value based on the given
 * row or model data. The signature of the callable should be:
 *
 * ```
 * // $model is an AR instance when `asArray` is false,
 * // or an array of column values when `asArray` is true.
 * function ($model)
 * {
 *     // return the index value corresponding to $model
 * }
 * ```
 *
 * @return $this the query object itself
 */',
        'startLine' => 59,
        'endLine' => 59,
        'startColumn' => 5,
        'endColumn' => 37,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\ActiveQueryInterface',
        'implementingClassName' => 'yii\\db\\ActiveQueryInterface',
        'currentClassName' => 'yii\\db\\ActiveQueryInterface',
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
 * A relation name can refer to a relation defined in [[ActiveQueryTrait::modelClass|modelClass]]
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
 * @return $this the query object itself
 */',
        'startLine' => 90,
        'endLine' => 90,
        'startColumn' => 5,
        'endColumn' => 27,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\ActiveQueryInterface',
        'implementingClassName' => 'yii\\db\\ActiveQueryInterface',
        'currentClassName' => 'yii\\db\\ActiveQueryInterface',
        'aliasName' => NULL,
      ),
      'via' => 
      array (
        'name' => 'via',
        'parameters' => 
        array (
          'relationName' => 
          array (
            'name' => 'relationName',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 99,
            'endLine' => 99,
            'startColumn' => 25,
            'endColumn' => 37,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'callable' => 
          array (
            'name' => 'callable',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 99,
                'endLine' => 99,
                'startTokenPos' => 93,
                'startFilePos' => 4259,
                'endTokenPos' => 93,
                'endFilePos' => 4262,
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
                      'name' => 'callable',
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
            'startLine' => 99,
            'endLine' => 99,
            'startColumn' => 40,
            'endColumn' => 65,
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
 * Specifies the relation associated with the junction table for use in relational query.
 * @param string $relationName the relation name. This refers to a relation declared in the [[ActiveRelationTrait::primaryModel|primaryModel]] of the relation.
 * @param callable|null $callable a PHP callback for customizing the relation associated with the junction table.
 * Its signature should be `function($query)`, where `$query` is the query to be customized.
 * @return $this the relation object itself.
 */',
        'startLine' => 99,
        'endLine' => 99,
        'startColumn' => 5,
        'endColumn' => 67,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\ActiveQueryInterface',
        'implementingClassName' => 'yii\\db\\ActiveQueryInterface',
        'currentClassName' => 'yii\\db\\ActiveQueryInterface',
        'aliasName' => NULL,
      ),
      'findFor' => 
      array (
        'name' => 'findFor',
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
            'startLine' => 108,
            'endLine' => 108,
            'startColumn' => 29,
            'endColumn' => 33,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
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
            'startLine' => 108,
            'endLine' => 108,
            'startColumn' => 36,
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
 * Finds the related records for the specified primary record.
 * This method is invoked when a relation of an ActiveRecord is being accessed in a lazy fashion.
 * @param string $name the relation name
 * @param ActiveRecordInterface $model the primary model
 * @return mixed the related record(s)
 */',
        'startLine' => 108,
        'endLine' => 108,
        'startColumn' => 5,
        'endColumn' => 43,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\ActiveQueryInterface',
        'implementingClassName' => 'yii\\db\\ActiveQueryInterface',
        'currentClassName' => 'yii\\db\\ActiveQueryInterface',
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