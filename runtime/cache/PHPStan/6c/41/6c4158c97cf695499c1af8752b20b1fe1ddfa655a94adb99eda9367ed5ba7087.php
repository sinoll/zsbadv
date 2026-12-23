<?php declare(strict_types = 1);

// osfsl-D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2/db/QueryTrait.php-PHPStan\BetterReflection\Reflection\ReflectionClass-yii\db\QueryTrait
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-62f57763b000fa46e6115432456c7f88f98f46d2a62c88284f95591c4e89c71c-8.3.29-6.70.0.0',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'yii\\db\\QueryTrait',
        'filename' => 'D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2/db/QueryTrait.php',
      ),
    ),
    'namespace' => 'yii\\db',
    'name' => 'yii\\db\\QueryTrait',
    'shortName' => 'QueryTrait',
    'isInterface' => false,
    'isTrait' => true,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => '/**
 * The BaseQuery trait represents the minimum method set of a database Query.
 *
 * It is supposed to be used in a class that implements the [[QueryInterface]].
 *
 * @author Qiang Xue <qiang.xue@gmail.com>
 * @author Carsten Brandt <mail@cebe.cc>
 * @since 2.0
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 21,
    'endLine' => 424,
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
      'where' => 
      array (
        'declaringClassName' => 'yii\\db\\QueryTrait',
        'implementingClassName' => 'yii\\db\\QueryTrait',
        'name' => 'where',
        'modifiers' => 1,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var string|array|ExpressionInterface|null query condition. This refers to the WHERE clause in a SQL statement.
 * For example, `[\'age\' => 31, \'team\' => 1]`.
 * @see where() for valid syntax on specifying this value.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 28,
        'endLine' => 28,
        'startColumn' => 5,
        'endColumn' => 18,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'limit' => 
      array (
        'declaringClassName' => 'yii\\db\\QueryTrait',
        'implementingClassName' => 'yii\\db\\QueryTrait',
        'name' => 'limit',
        'modifiers' => 1,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var int|ExpressionInterface|null maximum number of records to be returned. May be an instance of [[ExpressionInterface]].
 * If not set or less than 0, it means no limit.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 33,
        'endLine' => 33,
        'startColumn' => 5,
        'endColumn' => 18,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'offset' => 
      array (
        'declaringClassName' => 'yii\\db\\QueryTrait',
        'implementingClassName' => 'yii\\db\\QueryTrait',
        'name' => 'offset',
        'modifiers' => 1,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var int|ExpressionInterface|null zero-based offset from where the records are to be returned.
 * May be an instance of [[ExpressionInterface]]. If not set or less than 0, it means starting from the beginning.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 38,
        'endLine' => 38,
        'startColumn' => 5,
        'endColumn' => 19,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'orderBy' => 
      array (
        'declaringClassName' => 'yii\\db\\QueryTrait',
        'implementingClassName' => 'yii\\db\\QueryTrait',
        'name' => 'orderBy',
        'modifiers' => 1,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var array|null how to sort the query results. This is used to construct the ORDER BY clause in a SQL statement.
 * The array keys are the columns to be sorted by, and the array values are the corresponding sort directions which
 * can be either [SORT_ASC](https://www.php.net/manual/en/array.constants.php#constant.sort-asc)
 * or [SORT_DESC](https://www.php.net/manual/en/array.constants.php#constant.sort-desc).
 * The array may also contain [[ExpressionInterface]] objects. If that is the case, the expressions
 * will be converted into strings without any change.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 47,
        'endLine' => 47,
        'startColumn' => 5,
        'endColumn' => 20,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'indexBy' => 
      array (
        'declaringClassName' => 'yii\\db\\QueryTrait',
        'implementingClassName' => 'yii\\db\\QueryTrait',
        'name' => 'indexBy',
        'modifiers' => 1,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var string|callable|null the name of the column by which the query results should be indexed by.
 * This can also be a callable (e.g. anonymous function) that returns the index value based on the given
 * row data. For more details, see [[indexBy()]]. This property is only used by [[QueryInterface::all()|all()]].
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 53,
        'endLine' => 53,
        'startColumn' => 5,
        'endColumn' => 20,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'emulateExecution' => 
      array (
        'declaringClassName' => 'yii\\db\\QueryTrait',
        'implementingClassName' => 'yii\\db\\QueryTrait',
        'name' => 'emulateExecution',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => 'false',
          'attributes' => 
          array (
            'startLine' => 59,
            'endLine' => 59,
            'startTokenPos' => 64,
            'startFilePos' => 2497,
            'endTokenPos' => 64,
            'endFilePos' => 2501,
          ),
        ),
        'docComment' => '/**
 * @var bool whether to emulate the actual query execution, returning empty or false results.
 * @see emulateExecution()
 * @since 2.0.11
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 59,
        'endLine' => 59,
        'startColumn' => 5,
        'endColumn' => 37,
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
            'startLine' => 77,
            'endLine' => 77,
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
 * row data. The signature of the callable should be:
 *
 * ```
 * function ($row)
 * {
 *     // return the index value corresponding to $row
 * }
 * ```
 *
 * @return $this the query object itself
 */',
        'startLine' => 77,
        'endLine' => 81,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\QueryTrait',
        'implementingClassName' => 'yii\\db\\QueryTrait',
        'currentClassName' => 'yii\\db\\QueryTrait',
        'aliasName' => NULL,
      ),
      'where' => 
      array (
        'name' => 'where',
        'parameters' => 
        array (
          'condition' => 
          array (
            'name' => 'condition',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 93,
            'endLine' => 93,
            'startColumn' => 27,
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
 * Sets the WHERE part of the query.
 *
 * See [[QueryInterface::where()]] for detailed documentation.
 *
 * @param string|array|ExpressionInterface $condition the conditions that should be put in the WHERE part.
 * @return $this the query object itself
 * @see andWhere()
 * @see orWhere()
 */',
        'startLine' => 93,
        'endLine' => 97,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\QueryTrait',
        'implementingClassName' => 'yii\\db\\QueryTrait',
        'currentClassName' => 'yii\\db\\QueryTrait',
        'aliasName' => NULL,
      ),
      'andWhere' => 
      array (
        'name' => 'andWhere',
        'parameters' => 
        array (
          'condition' => 
          array (
            'name' => 'condition',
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
            'startColumn' => 30,
            'endColumn' => 39,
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
 * Adds an additional WHERE condition to the existing one.
 * The new condition and the existing one will be joined using the \'AND\' operator.
 * @param string|array|ExpressionInterface $condition the new WHERE condition. Please refer to [[where()]]
 * on how to specify this parameter.
 * @return $this the query object itself
 * @see where()
 * @see orWhere()
 */',
        'startLine' => 108,
        'endLine' => 117,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\QueryTrait',
        'implementingClassName' => 'yii\\db\\QueryTrait',
        'currentClassName' => 'yii\\db\\QueryTrait',
        'aliasName' => NULL,
      ),
      'orWhere' => 
      array (
        'name' => 'orWhere',
        'parameters' => 
        array (
          'condition' => 
          array (
            'name' => 'condition',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 128,
            'endLine' => 128,
            'startColumn' => 29,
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
 * Adds an additional WHERE condition to the existing one.
 * The new condition and the existing one will be joined using the \'OR\' operator.
 * @param string|array|ExpressionInterface $condition the new WHERE condition. Please refer to [[where()]]
 * on how to specify this parameter.
 * @return $this the query object itself
 * @see where()
 * @see andWhere()
 */',
        'startLine' => 128,
        'endLine' => 137,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\QueryTrait',
        'implementingClassName' => 'yii\\db\\QueryTrait',
        'currentClassName' => 'yii\\db\\QueryTrait',
        'aliasName' => NULL,
      ),
      'filterWhere' => 
      array (
        'name' => 'filterWhere',
        'parameters' => 
        array (
          'condition' => 
          array (
            'name' => 'condition',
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
            'startLine' => 166,
            'endLine' => 166,
            'startColumn' => 33,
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
 * Sets the WHERE part of the query but ignores [[isEmpty()|empty operands]].
 *
 * This method is similar to [[where()]]. The main difference is that this method will
 * remove [[isEmpty()|empty query operands]]. As a result, this method is best suited
 * for building query conditions based on filter values entered by users.
 *
 * The following code shows the difference between this method and [[where()]]:
 *
 * ```
 * // WHERE `age`=:age
 * $query->filterWhere([\'name\' => null, \'age\' => 20]);
 * // WHERE `age`=:age
 * $query->where([\'age\' => 20]);
 * // WHERE `name` IS NULL AND `age`=:age
 * $query->where([\'name\' => null, \'age\' => 20]);
 * ```
 *
 * Note that unlike [[where()]], you cannot pass binding parameters to this method.
 *
 * @param array $condition the conditions that should be put in the WHERE part.
 * See [[where()]] on how to specify this parameter.
 * @return $this the query object itself
 * @see where()
 * @see andFilterWhere()
 * @see orFilterWhere()
 */',
        'startLine' => 166,
        'endLine' => 174,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\QueryTrait',
        'implementingClassName' => 'yii\\db\\QueryTrait',
        'currentClassName' => 'yii\\db\\QueryTrait',
        'aliasName' => NULL,
      ),
      'andFilterWhere' => 
      array (
        'name' => 'andFilterWhere',
        'parameters' => 
        array (
          'condition' => 
          array (
            'name' => 'condition',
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
            'startLine' => 190,
            'endLine' => 190,
            'startColumn' => 36,
            'endColumn' => 51,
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
 * Adds an additional WHERE condition to the existing one but ignores [[isEmpty()|empty operands]].
 * The new condition and the existing one will be joined using the \'AND\' operator.
 *
 * This method is similar to [[andWhere()]]. The main difference is that this method will
 * remove [[isEmpty()|empty query operands]]. As a result, this method is best suited
 * for building query conditions based on filter values entered by users.
 *
 * @param array $condition the new WHERE condition. Please refer to [[where()]]
 * on how to specify this parameter.
 * @return $this the query object itself
 * @see filterWhere()
 * @see orFilterWhere()
 */',
        'startLine' => 190,
        'endLine' => 198,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\QueryTrait',
        'implementingClassName' => 'yii\\db\\QueryTrait',
        'currentClassName' => 'yii\\db\\QueryTrait',
        'aliasName' => NULL,
      ),
      'orFilterWhere' => 
      array (
        'name' => 'orFilterWhere',
        'parameters' => 
        array (
          'condition' => 
          array (
            'name' => 'condition',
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
            'startLine' => 214,
            'endLine' => 214,
            'startColumn' => 35,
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
 * Adds an additional WHERE condition to the existing one but ignores [[isEmpty()|empty operands]].
 * The new condition and the existing one will be joined using the \'OR\' operator.
 *
 * This method is similar to [[orWhere()]]. The main difference is that this method will
 * remove [[isEmpty()|empty query operands]]. As a result, this method is best suited
 * for building query conditions based on filter values entered by users.
 *
 * @param array $condition the new WHERE condition. Please refer to [[where()]]
 * on how to specify this parameter.
 * @return $this the query object itself
 * @see filterWhere()
 * @see andFilterWhere()
 */',
        'startLine' => 214,
        'endLine' => 222,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\QueryTrait',
        'implementingClassName' => 'yii\\db\\QueryTrait',
        'currentClassName' => 'yii\\db\\QueryTrait',
        'aliasName' => NULL,
      ),
      'filterCondition' => 
      array (
        'name' => 'filterCondition',
        'parameters' => 
        array (
          'condition' => 
          array (
            'name' => 'condition',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 231,
            'endLine' => 231,
            'startColumn' => 40,
            'endColumn' => 49,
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
 * Removes [[isEmpty()|empty operands]] from the given query condition.
 *
 * @param array $condition the original condition
 * @return array the condition with [[isEmpty()|empty operands]] removed.
 * @throws NotSupportedException if the condition operator is not supported
 */',
        'startLine' => 231,
        'endLine' => 286,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\QueryTrait',
        'implementingClassName' => 'yii\\db\\QueryTrait',
        'currentClassName' => 'yii\\db\\QueryTrait',
        'aliasName' => NULL,
      ),
      'isEmpty' => 
      array (
        'name' => 'isEmpty',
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
            'startLine' => 301,
            'endLine' => 301,
            'startColumn' => 32,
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
 * Returns a value indicating whether the give value is "empty".
 *
 * The value is considered "empty", if one of the following conditions is satisfied:
 *
 * - it is `null`,
 * - an empty string (`\'\'`),
 * - a string containing only whitespace characters,
 * - or an empty array.
 *
 * @param mixed $value
 * @return bool if the value is empty
 */',
        'startLine' => 301,
        'endLine' => 304,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\QueryTrait',
        'implementingClassName' => 'yii\\db\\QueryTrait',
        'currentClassName' => 'yii\\db\\QueryTrait',
        'aliasName' => NULL,
      ),
      'orderBy' => 
      array (
        'name' => 'orderBy',
        'parameters' => 
        array (
          'columns' => 
          array (
            'name' => 'columns',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 323,
            'endLine' => 323,
            'startColumn' => 29,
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
 * Sets the ORDER BY part of the query.
 * @param string|array|ExpressionInterface|null $columns the columns (and the directions) to be ordered by.
 * Columns can be specified in either a string (e.g. `"id ASC, name DESC"`) or an array
 * (e.g. `[\'id\' => SORT_ASC, \'name\' => SORT_DESC]`).
 *
 * The method will automatically quote the column names unless a column contains some parenthesis
 * (which means the column contains a DB expression).
 *
 * Note that if your order-by is an expression containing commas, you should always use an array
 * to represent the order-by information. Otherwise, the method will not be able to correctly determine
 * the order-by columns.
 *
 * Since version 2.0.7, an [[ExpressionInterface]] object can be passed to specify the ORDER BY part explicitly in plain SQL.
 * @return $this the query object itself
 * @see addOrderBy()
 */',
        'startLine' => 323,
        'endLine' => 327,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\QueryTrait',
        'implementingClassName' => 'yii\\db\\QueryTrait',
        'currentClassName' => 'yii\\db\\QueryTrait',
        'aliasName' => NULL,
      ),
      'addOrderBy' => 
      array (
        'name' => 'addOrderBy',
        'parameters' => 
        array (
          'columns' => 
          array (
            'name' => 'columns',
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
            'startColumn' => 32,
            'endColumn' => 39,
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
 * Adds additional ORDER BY columns to the query.
 * @param string|array|ExpressionInterface $columns the columns (and the directions) to be ordered by.
 * Columns can be specified in either a string (e.g. "id ASC, name DESC") or an array
 * (e.g. `[\'id\' => SORT_ASC, \'name\' => SORT_DESC]`).
 *
 * The method will automatically quote the column names unless a column contains some parenthesis
 * (which means the column contains a DB expression).
 *
 * Note that if your order-by is an expression containing commas, you should always use an array
 * to represent the order-by information. Otherwise, the method will not be able to correctly determine
 * the order-by columns.
 *
 * Since version 2.0.7, an [[ExpressionInterface]] object can be passed to specify the ORDER BY part explicitly in plain SQL.
 * @return $this the query object itself
 * @see orderBy()
 */',
        'startLine' => 346,
        'endLine' => 356,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\QueryTrait',
        'implementingClassName' => 'yii\\db\\QueryTrait',
        'currentClassName' => 'yii\\db\\QueryTrait',
        'aliasName' => NULL,
      ),
      'normalizeOrderBy' => 
      array (
        'name' => 'normalizeOrderBy',
        'parameters' => 
        array (
          'columns' => 
          array (
            'name' => 'columns',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 364,
            'endLine' => 364,
            'startColumn' => 41,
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
 * Normalizes format of ORDER BY data.
 *
 * @param array|string|ExpressionInterface|null $columns the columns value to normalize. See [[orderBy]] and [[addOrderBy]].
 * @return array
 */',
        'startLine' => 364,
        'endLine' => 385,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\QueryTrait',
        'implementingClassName' => 'yii\\db\\QueryTrait',
        'currentClassName' => 'yii\\db\\QueryTrait',
        'aliasName' => NULL,
      ),
      'limit' => 
      array (
        'name' => 'limit',
        'parameters' => 
        array (
          'limit' => 
          array (
            'name' => 'limit',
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
            'startColumn' => 27,
            'endColumn' => 32,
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
 * Sets the LIMIT part of the query.
 * @param int|ExpressionInterface|null $limit the limit. Use null or negative value to disable limit.
 * @return $this the query object itself
 */',
        'startLine' => 392,
        'endLine' => 396,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\QueryTrait',
        'implementingClassName' => 'yii\\db\\QueryTrait',
        'currentClassName' => 'yii\\db\\QueryTrait',
        'aliasName' => NULL,
      ),
      'offset' => 
      array (
        'name' => 'offset',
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
            'startLine' => 403,
            'endLine' => 403,
            'startColumn' => 28,
            'endColumn' => 34,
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
 * Sets the OFFSET part of the query.
 * @param int|ExpressionInterface|null $offset the offset. Use null or negative value to disable offset.
 * @return $this the query object itself
 */',
        'startLine' => 403,
        'endLine' => 407,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\QueryTrait',
        'implementingClassName' => 'yii\\db\\QueryTrait',
        'currentClassName' => 'yii\\db\\QueryTrait',
        'aliasName' => NULL,
      ),
      'emulateExecution' => 
      array (
        'name' => 'emulateExecution',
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
                'startLine' => 419,
                'endLine' => 419,
                'startTokenPos' => 1225,
                'startFilePos' => 15590,
                'endTokenPos' => 1225,
                'endFilePos' => 15593,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 419,
            'endLine' => 419,
            'startColumn' => 38,
            'endColumn' => 50,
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
 * Sets whether to emulate query execution, preventing any interaction with data storage.
 * After this mode is enabled, methods, returning query results like [[QueryInterface::one()]],
 * [[QueryInterface::all()]], [[QueryInterface::exists()]] and so on, will return empty or false values.
 * You should use this method in case your program logic indicates query should not return any results, like
 * in case you set false where condition like `0=1`.
 * @param bool $value whether to prevent query execution.
 * @return $this the query object itself.
 * @since 2.0.11
 */',
        'startLine' => 419,
        'endLine' => 423,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\QueryTrait',
        'implementingClassName' => 'yii\\db\\QueryTrait',
        'currentClassName' => 'yii\\db\\QueryTrait',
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