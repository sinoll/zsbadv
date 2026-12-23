<?php declare(strict_types = 1);

// osfsl-D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2/db/QueryInterface.php-PHPStan\BetterReflection\Reflection\ReflectionClass-yii\db\QueryInterface
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-52e296eea53748d2ae870e1a652883e1bb3892f4c405b2f92d033c5f64d8b207-8.3.29-6.70.0.0',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'yii\\db\\QueryInterface',
        'filename' => 'D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2/db/QueryInterface.php',
      ),
    ),
    'namespace' => 'yii\\db',
    'name' => 'yii\\db\\QueryInterface',
    'shortName' => 'QueryInterface',
    'isInterface' => true,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => '/**
 * The QueryInterface defines the minimum set of methods to be implemented by a database query.
 *
 * The default implementation of this interface is provided by [[QueryTrait]].
 *
 * It has support for getting [[one]] instance or [[all]].
 * Allows pagination via [[limit]] and [[offset]].
 * Sorting is supported via [[orderBy]] and items can be limited to match some conditions using [[where]].
 *
 * @author Qiang Xue <qiang.xue@gmail.com>
 * @author Carsten Brandt <mail@cebe.cc>
 * @since 2.0
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 23,
    'endLine' => 269,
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
      'all' => 
      array (
        'name' => 'all',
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
                'startLine' => 31,
                'endLine' => 31,
                'startTokenPos' => 28,
                'startFilePos' => 1121,
                'endTokenPos' => 28,
                'endFilePos' => 1124,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 31,
            'endLine' => 31,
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
 * Executes the query and returns all results as an array.
 * @param Connection|null $db the database connection used to execute the query.
 * If this parameter is not given, the `db` application component will be used.
 * @return array the query results. If the query results in nothing, an empty array will be returned.
 */',
        'startLine' => 31,
        'endLine' => 31,
        'startColumn' => 5,
        'endColumn' => 36,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\QueryInterface',
        'implementingClassName' => 'yii\\db\\QueryInterface',
        'currentClassName' => 'yii\\db\\QueryInterface',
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
                'startTokenPos' => 44,
                'startFilePos' => 1557,
                'endTokenPos' => 44,
                'endFilePos' => 1560,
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
 * Executes the query and returns a single row of result.
 * @param Connection|null $db the database connection used to execute the query.
 * If this parameter is not given, the `db` application component will be used.
 * @return array|bool the first row (in terms of an array) of the query result. False is returned if the query
 * results in nothing.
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
        'declaringClassName' => 'yii\\db\\QueryInterface',
        'implementingClassName' => 'yii\\db\\QueryInterface',
        'currentClassName' => 'yii\\db\\QueryInterface',
        'aliasName' => NULL,
      ),
      'count' => 
      array (
        'name' => 'count',
        'parameters' => 
        array (
          'q' => 
          array (
            'name' => 'q',
            'default' => 
            array (
              'code' => '\'*\'',
              'attributes' => 
              array (
                'startLine' => 49,
                'endLine' => 49,
                'startTokenPos' => 60,
                'startFilePos' => 1941,
                'endTokenPos' => 60,
                'endFilePos' => 1943,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 49,
            'endLine' => 49,
            'startColumn' => 27,
            'endColumn' => 34,
            'parameterIndex' => 0,
            'isOptional' => true,
          ),
          'db' => 
          array (
            'name' => 'db',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 49,
                'endLine' => 49,
                'startTokenPos' => 67,
                'startFilePos' => 1952,
                'endTokenPos' => 67,
                'endFilePos' => 1955,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 49,
            'endLine' => 49,
            'startColumn' => 37,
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
 * Returns the number of records.
 * @param string $q the COUNT expression. Defaults to \'*\'.
 * @param Connection|null $db the database connection used to execute the query.
 * If this parameter is not given, the `db` application component will be used.
 * @return int|string|null number of records.
 */',
        'startLine' => 49,
        'endLine' => 49,
        'startColumn' => 5,
        'endColumn' => 48,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\QueryInterface',
        'implementingClassName' => 'yii\\db\\QueryInterface',
        'currentClassName' => 'yii\\db\\QueryInterface',
        'aliasName' => NULL,
      ),
      'exists' => 
      array (
        'name' => 'exists',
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
                'startLine' => 57,
                'endLine' => 57,
                'startTokenPos' => 83,
                'startFilePos' => 2342,
                'endTokenPos' => 83,
                'endFilePos' => 2345,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 57,
            'endLine' => 57,
            'startColumn' => 28,
            'endColumn' => 37,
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
 * Returns a value indicating whether the query result contains any row of data.
 * @param Connection|null $db the database connection used to execute the query.
 * If this parameter is not given, the `db` application component will be used.
 * @return bool whether the query result contains any row of data.
 */',
        'startLine' => 57,
        'endLine' => 57,
        'startColumn' => 5,
        'endColumn' => 39,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\QueryInterface',
        'implementingClassName' => 'yii\\db\\QueryInterface',
        'currentClassName' => 'yii\\db\\QueryInterface',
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
            'startLine' => 74,
            'endLine' => 74,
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
        'startLine' => 74,
        'endLine' => 74,
        'startColumn' => 5,
        'endColumn' => 37,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\QueryInterface',
        'implementingClassName' => 'yii\\db\\QueryInterface',
        'currentClassName' => 'yii\\db\\QueryInterface',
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
            'startLine' => 163,
            'endLine' => 163,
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
 * The `$condition` specified as an array can be in one of the following two formats:
 *
 * - hash format: `[\'column1\' => value1, \'column2\' => value2, ...]`
 * - operator format: `[operator, operand1, operand2, ...]`
 *
 * A condition in hash format represents the following SQL expression in general:
 * `column1=value1 AND column2=value2 AND ...`. In case when a value is an array or sub-query,
 * an `IN` expression will be generated. And if a value is `null`, `IS NULL` will be used
 * in the generated expression. Below are some examples:
 *
 * - `[\'type\' => 1, \'status\' => 2]` generates `(type = 1) AND (status = 2)`.
 * - `[\'id\' => [1, 2, 3], \'status\' => 2]` generates `(id IN (1, 2, 3)) AND (status = 2)`.
 * - `[\'status\' => null]` generates `status IS NULL`.
 *
 * A condition in operator format generates the SQL expression according to the specified operator, which
 * can be one of the following:
 *
 * - **and**: the operands should be concatenated together using `AND`. For example,
 *   `[\'and\', \'id=1\', \'id=2\']` will generate `id=1 AND id=2`. If an operand is an array,
 *   it will be converted into a string using the rules described here. For example,
 *   `[\'and\', \'type=1\', [\'or\', \'id=1\', \'id=2\']]` will generate `type=1 AND (id=1 OR id=2)`.
 *   The method will *not* do any quoting or escaping.
 *
 * - **or**: similar to the `and` operator except that the operands are concatenated using `OR`. For example,
 *   `[\'or\', [\'type\' => [7, 8, 9]], [\'id\' => [1, 2, 3]]]` will generate `(type IN (7, 8, 9) OR (id IN (1, 2, 3)))`.
 *
 * - **not**: this will take only one operand and build the negation of it by prefixing the query string with `NOT`.
 *   For example `[\'not\', [\'attribute\' => null]]` will result in the condition `NOT (attribute IS NULL)`.
 *
 * - **between**: operand 1 should be the column name, and operand 2 and 3 should be the
 *   starting and ending values of the range that the column is in.
 *   For example, `[\'between\', \'id\', 1, 10]` will generate `id BETWEEN 1 AND 10`.
 *
 * - **not between**: similar to `between` except the `BETWEEN` is replaced with `NOT BETWEEN`
 *   in the generated condition.
 *
 * - **in**: operand 1 should be a column or DB expression, and operand 2 be an array representing
 *   the range of the values that the column or DB expression should be in. For example,
 *   `[\'in\', \'id\', [1, 2, 3]]` will generate `id IN (1, 2, 3)`.
 *   The method will properly quote the column name and escape values in the range.
 *
 *   To create a composite `IN` condition you can use and array for the column name and value, where the values are indexed by the column name:
 *   `[\'in\', [\'id\', \'name\'], [[\'id\' => 1, \'name\' => \'foo\'], [\'id\' => 2, \'name\' => \'bar\']] ]`.
 *
 *   You may also specify a sub-query that is used to get the values for the `IN`-condition:
 *   `[\'in\', \'user_id\', (new Query())->select(\'id\')->from(\'users\')->where([\'active\' => 1])]`
 *
 * - **not in**: similar to the `in` operator except that `IN` is replaced with `NOT IN` in the generated condition.
 *
 * - **like**: operand 1 should be a column or DB expression, and operand 2 be a string or an array representing
 *   the values that the column or DB expression should be like.
 *   For example, `[\'like\', \'name\', \'tester\']` will generate `name LIKE \'%tester%\'`.
 *   When the value range is given as an array, multiple `LIKE` predicates will be generated and concatenated
 *   using `AND`. For example, `[\'like\', \'name\', [\'test\', \'sample\']]` will generate
 *   `name LIKE \'%test%\' AND name LIKE \'%sample%\'`.
 *   The method will properly quote the column name and escape special characters in the values.
 *   Sometimes, you may want to add the percentage characters to the matching value by yourself, you may supply
 *   a third operand `false` to do so. For example, `[\'like\', \'name\', \'%tester\', false]` will generate `name LIKE \'%tester\'`.
 *
 * - **or like**: similar to the `like` operator except that `OR` is used to concatenate the `LIKE`
 *   predicates when operand 2 is an array.
 *
 * - **not like**: similar to the `like` operator except that `LIKE` is replaced with `NOT LIKE`
 *   in the generated condition.
 *
 * - **or not like**: similar to the `not like` operator except that `OR` is used to concatenate
 *   the `NOT LIKE` predicates.
 *
 * - **exists**: operand 1 is a query object that used to build an `EXISTS` condition. For example
 *   `[\'exists\', (new Query())->select(\'id\')->from(\'users\')->where([\'active\' => 1])]` will result in the following SQL expression:
 *   `EXISTS (SELECT "id" FROM "users" WHERE "active"=1)`.
 *
 * - **not exists**: similar to the `exists` operator except that `EXISTS` is replaced with `NOT EXISTS` in the generated condition.
 *
 * - Additionally you can specify arbitrary operators as follows: A condition of `[\'>=\', \'id\', 10]` will result in the
 *   following SQL expression: `id >= 10`.
 *
 * **Note that this method will override any existing WHERE condition. You might want to use [[andWhere()]] or [[orWhere()]] instead.**
 *
 * @param array $condition the conditions that should be put in the WHERE part.
 * @return $this the query object itself
 * @see andWhere()
 * @see orWhere()
 */',
        'startLine' => 163,
        'endLine' => 163,
        'startColumn' => 5,
        'endColumn' => 38,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\QueryInterface',
        'implementingClassName' => 'yii\\db\\QueryInterface',
        'currentClassName' => 'yii\\db\\QueryInterface',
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
            'startLine' => 174,
            'endLine' => 174,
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
 * @param array $condition the new WHERE condition. Please refer to [[where()]]
 * on how to specify this parameter.
 * @return $this the query object itself
 * @see where()
 * @see orWhere()
 */',
        'startLine' => 174,
        'endLine' => 174,
        'startColumn' => 5,
        'endColumn' => 41,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\QueryInterface',
        'implementingClassName' => 'yii\\db\\QueryInterface',
        'currentClassName' => 'yii\\db\\QueryInterface',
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
            'startLine' => 185,
            'endLine' => 185,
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
 * @param array $condition the new WHERE condition. Please refer to [[where()]]
 * on how to specify this parameter.
 * @return $this the query object itself
 * @see where()
 * @see andWhere()
 */',
        'startLine' => 185,
        'endLine' => 185,
        'startColumn' => 5,
        'endColumn' => 40,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\QueryInterface',
        'implementingClassName' => 'yii\\db\\QueryInterface',
        'currentClassName' => 'yii\\db\\QueryInterface',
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
            'startLine' => 196,
            'endLine' => 196,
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
 * Sets the WHERE part of the query ignoring empty parameters.
 *
 * @param array $condition the conditions that should be put in the WHERE part. Please refer to [[where()]]
 * on how to specify this parameter.
 * @return $this the query object itself
 * @see andFilterWhere()
 * @see orFilterWhere()
 */',
        'startLine' => 196,
        'endLine' => 196,
        'startColumn' => 5,
        'endColumn' => 50,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\QueryInterface',
        'implementingClassName' => 'yii\\db\\QueryInterface',
        'currentClassName' => 'yii\\db\\QueryInterface',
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
            'startLine' => 207,
            'endLine' => 207,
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
 * Adds an additional WHERE condition to the existing one ignoring empty parameters.
 * The new condition and the existing one will be joined using the \'AND\' operator.
 * @param array $condition the new WHERE condition. Please refer to [[where()]]
 * on how to specify this parameter.
 * @return $this the query object itself
 * @see filterWhere()
 * @see orFilterWhere()
 */',
        'startLine' => 207,
        'endLine' => 207,
        'startColumn' => 5,
        'endColumn' => 53,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\QueryInterface',
        'implementingClassName' => 'yii\\db\\QueryInterface',
        'currentClassName' => 'yii\\db\\QueryInterface',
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
            'startLine' => 218,
            'endLine' => 218,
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
 * Adds an additional WHERE condition to the existing one ignoring empty parameters.
 * The new condition and the existing one will be joined using the \'OR\' operator.
 * @param array $condition the new WHERE condition. Please refer to [[where()]]
 * on how to specify this parameter.
 * @return $this the query object itself
 * @see filterWhere()
 * @see andFilterWhere()
 */',
        'startLine' => 218,
        'endLine' => 218,
        'startColumn' => 5,
        'endColumn' => 52,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\QueryInterface',
        'implementingClassName' => 'yii\\db\\QueryInterface',
        'currentClassName' => 'yii\\db\\QueryInterface',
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
            'startLine' => 230,
            'endLine' => 230,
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
 * @param string|array $columns the columns (and the directions) to be ordered by.
 * Columns can be specified in either a string (e.g. "id ASC, name DESC") or an array
 * (e.g. `[\'id\' => SORT_ASC, \'name\' => SORT_DESC]`).
 * The method will automatically quote the column names unless a column contains some parenthesis
 * (which means the column contains a DB expression).
 * @return $this the query object itself
 * @see addOrderBy()
 */',
        'startLine' => 230,
        'endLine' => 230,
        'startColumn' => 5,
        'endColumn' => 38,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\QueryInterface',
        'implementingClassName' => 'yii\\db\\QueryInterface',
        'currentClassName' => 'yii\\db\\QueryInterface',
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
            'startLine' => 242,
            'endLine' => 242,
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
 * @param string|array $columns the columns (and the directions) to be ordered by.
 * Columns can be specified in either a string (e.g. "id ASC, name DESC") or an array
 * (e.g. `[\'id\' => SORT_ASC, \'name\' => SORT_DESC]`).
 * The method will automatically quote the column names unless a column contains some parenthesis
 * (which means the column contains a DB expression).
 * @return $this the query object itself
 * @see orderBy()
 */',
        'startLine' => 242,
        'endLine' => 242,
        'startColumn' => 5,
        'endColumn' => 41,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\QueryInterface',
        'implementingClassName' => 'yii\\db\\QueryInterface',
        'currentClassName' => 'yii\\db\\QueryInterface',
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
            'startLine' => 249,
            'endLine' => 249,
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
 * @param int|null $limit the limit. Use null or negative value to disable limit.
 * @return $this the query object itself
 */',
        'startLine' => 249,
        'endLine' => 249,
        'startColumn' => 5,
        'endColumn' => 34,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\QueryInterface',
        'implementingClassName' => 'yii\\db\\QueryInterface',
        'currentClassName' => 'yii\\db\\QueryInterface',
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
            'startLine' => 256,
            'endLine' => 256,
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
 * @param int|null $offset the offset. Use null or negative value to disable offset.
 * @return $this the query object itself
 */',
        'startLine' => 256,
        'endLine' => 256,
        'startColumn' => 5,
        'endColumn' => 36,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\QueryInterface',
        'implementingClassName' => 'yii\\db\\QueryInterface',
        'currentClassName' => 'yii\\db\\QueryInterface',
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
                'startLine' => 268,
                'endLine' => 268,
                'startTokenPos' => 237,
                'startFilePos' => 13122,
                'endTokenPos' => 237,
                'endFilePos' => 13125,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 268,
            'endLine' => 268,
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
 * After this mode is enabled, methods, returning query results like [[one()]], [[all()]], [[exists()]]
 * and so on, will return empty or false values.
 * You should use this method in case your program logic indicates query should not return any results, like
 * in case you set false where condition like `0=1`.
 * @param bool $value whether to prevent query execution.
 * @return $this the query object itself.
 * @since 2.0.11
 */',
        'startLine' => 268,
        'endLine' => 268,
        'startColumn' => 5,
        'endColumn' => 52,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\QueryInterface',
        'implementingClassName' => 'yii\\db\\QueryInterface',
        'currentClassName' => 'yii\\db\\QueryInterface',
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