<?php declare(strict_types = 1);

// osfsl-D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2/db/Query.php-PHPStan\BetterReflection\Reflection\ReflectionClass-yii\db\Query
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-751c626052add1ea6454371a8129bdf954e33afae82e0e160ea9b4d13ec63ec5-8.3.29-6.70.0.0',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'yii\\db\\Query',
        'filename' => 'D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2/db/Query.php',
      ),
    ),
    'namespace' => 'yii\\db',
    'name' => 'yii\\db\\Query',
    'shortName' => 'Query',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => '/**
 * Query represents a SELECT SQL statement in a way that is independent of DBMS.
 *
 * Query provides a set of methods to facilitate the specification of different clauses
 * in a SELECT statement. These methods can be chained together.
 *
 * By calling [[createCommand()]], we can get a [[Command]] instance which can be further
 * used to perform/execute the DB query against a database.
 *
 * For example,
 *
 * ```
 * $query = new Query;
 * // compose the query
 * $query->select(\'id, name\')
 *     ->from(\'user\')
 *     ->limit(10);
 * // build and execute the query
 * $rows = $query->all();
 * // alternatively, you can create DB command and execute it
 * $command = $query->createCommand();
 * // $command->sql returns the actual SQL
 * $rows = $command->queryAll();
 * ```
 *
 * Query internally uses the [[QueryBuilder]] class to generate the SQL statement.
 *
 * A more detailed usage guide on how to work with Query can be found in the [guide article on Query Builder](guide:db-query-builder).
 *
 * @property-read string[] $tablesUsedInFrom Table names indexed by aliases.
 *
 * @author Qiang Xue <qiang.xue@gmail.com>
 * @author Carsten Brandt <mail@cebe.cc>
 * @since 2.0
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 51,
    'endLine' => 1401,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => 'yii\\base\\Component',
    'implementsClassNames' => 
    array (
      0 => 'yii\\db\\QueryInterface',
      1 => 'yii\\db\\ExpressionInterface',
    ),
    'traitClassNames' => 
    array (
      0 => 'yii\\db\\QueryTrait',
    ),
    'immediateConstants' => 
    array (
    ),
    'immediateProperties' => 
    array (
      'select' => 
      array (
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'name' => 'select',
        'modifiers' => 1,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var array|null the columns being selected. For example, `[\'id\', \'name\']`.
 * This is used to construct the SELECT clause in a SQL statement. If not set, it means selecting all columns.
 * @see select()
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 60,
        'endLine' => 60,
        'startColumn' => 5,
        'endColumn' => 19,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'selectOption' => 
      array (
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'name' => 'selectOption',
        'modifiers' => 1,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var string|null additional option that should be appended to the \'SELECT\' keyword. For example,
 * in MySQL, the option \'SQL_CALC_FOUND_ROWS\' can be used.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 65,
        'endLine' => 65,
        'startColumn' => 5,
        'endColumn' => 25,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'distinct' => 
      array (
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'name' => 'distinct',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => 'false',
          'attributes' => 
          array (
            'startLine' => 70,
            'endLine' => 70,
            'startTokenPos' => 79,
            'startFilePos' => 2324,
            'endTokenPos' => 79,
            'endFilePos' => 2328,
          ),
        ),
        'docComment' => '/**
 * @var bool whether to select distinct rows of data only. If this is set true,
 * the SELECT clause would be changed to SELECT DISTINCT.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 70,
        'endLine' => 70,
        'startColumn' => 5,
        'endColumn' => 29,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'from' => 
      array (
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'name' => 'from',
        'modifiers' => 1,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var array|null the table(s) to be selected from. For example, `[\'user\', \'post\']`.
 * This is used to construct the FROM clause in a SQL statement.
 * @see from()
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 76,
        'endLine' => 76,
        'startColumn' => 5,
        'endColumn' => 17,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'groupBy' => 
      array (
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'name' => 'groupBy',
        'modifiers' => 1,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var array|null how to group the query results. For example, `[\'company\', \'department\']`.
 * This is used to construct the GROUP BY clause in a SQL statement.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 81,
        'endLine' => 81,
        'startColumn' => 5,
        'endColumn' => 20,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'join' => 
      array (
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'name' => 'join',
        'modifiers' => 1,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var array|null how to join with other tables. Each array element represents the specification
 * of one join which has the following structure:
 *
 * ```
 * [$joinType, $tableName, $joinCondition]
 * ```
 *
 * For example,
 *
 * ```
 * [
 *     [\'INNER JOIN\', \'user\', \'user.id = author_id\'],
 *     [\'LEFT JOIN\', \'team\', \'team.id = team_id\'],
 * ]
 * ```
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 99,
        'endLine' => 99,
        'startColumn' => 5,
        'endColumn' => 17,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'having' => 
      array (
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'name' => 'having',
        'modifiers' => 1,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var string|array|ExpressionInterface|null the condition to be applied in the GROUP BY clause.
 * It can be either a string or an array. Please refer to [[where()]] on how to specify the condition.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 104,
        'endLine' => 104,
        'startColumn' => 5,
        'endColumn' => 19,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'union' => 
      array (
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'name' => 'union',
        'modifiers' => 1,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var array|null this is used to construct the UNION clause(s) in a SQL statement.
 * Each array element is an array of the following structure:
 *
 * - `query`: either a string or a [[Query]] object representing a query
 * - `all`: boolean, whether it should be `UNION ALL` or `UNION`
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 112,
        'endLine' => 112,
        'startColumn' => 5,
        'endColumn' => 18,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'withQueries' => 
      array (
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'name' => 'withQueries',
        'modifiers' => 1,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var array|null this is used to construct the WITH section in a SQL query.
 * Each array element is an array of the following structure:
 *
 * - `query`: either a string or a [[Query]] object representing a query
 * - `alias`: string, alias of query for further usage
 * - `recursive`: boolean, whether it should be `WITH RECURSIVE` or `WITH`
 * @see withQuery()
 * @since 2.0.35
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 123,
        'endLine' => 123,
        'startColumn' => 5,
        'endColumn' => 24,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'params' => 
      array (
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'name' => 'params',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[]',
          'attributes' => 
          array (
            'startLine' => 128,
            'endLine' => 128,
            'startTokenPos' => 132,
            'startFilePos' => 4487,
            'endTokenPos' => 133,
            'endFilePos' => 4488,
          ),
        ),
        'docComment' => '/**
 * @var array|null list of query parameter values indexed by parameter placeholders.
 * For example, `[\':name\' => \'Dan\', \':age\' => 31]`.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 128,
        'endLine' => 128,
        'startColumn' => 5,
        'endColumn' => 24,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'queryCacheDuration' => 
      array (
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'name' => 'queryCacheDuration',
        'modifiers' => 1,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var int|bool|null the default number of seconds that query results can remain valid in cache.
 * Use 0 to indicate that the cached data will never expire.
 * Use a negative number to indicate that query cache should not be used.
 * Use boolean `true` to indicate that [[Connection::queryCacheDuration]] should be used.
 * @see cache()
 * @since 2.0.14
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 137,
        'endLine' => 137,
        'startColumn' => 5,
        'endColumn' => 31,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'queryCacheDependency' => 
      array (
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'name' => 'queryCacheDependency',
        'modifiers' => 1,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var \\yii\\caching\\Dependency|null the dependency to be associated with the cached query result for this query
 * @see cache()
 * @since 2.0.14
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 143,
        'endLine' => 143,
        'startColumn' => 5,
        'endColumn' => 33,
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
      'createCommand' => 
      array (
        'name' => 'createCommand',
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
                'startLine' => 152,
                'endLine' => 152,
                'startTokenPos' => 162,
                'startFilePos' => 5511,
                'endTokenPos' => 162,
                'endFilePos' => 5514,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 152,
            'endLine' => 152,
            'startColumn' => 35,
            'endColumn' => 44,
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
 * Creates a DB command that can be used to execute this query.
 * @param Connection|null $db the database connection used to generate the SQL statement.
 * If this parameter is not given, the `db` application component will be used.
 * @return Command the created DB command instance.
 */',
        'startLine' => 152,
        'endLine' => 163,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'currentClassName' => 'yii\\db\\Query',
        'aliasName' => NULL,
      ),
      'prepare' => 
      array (
        'name' => 'prepare',
        'parameters' => 
        array (
          'builder' => 
          array (
            'name' => 'builder',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 172,
            'endLine' => 172,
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
 * Prepares for building SQL.
 * This method is called by [[QueryBuilder]] when it starts to build SQL from a query object.
 * You may override this method to do some final preparation work when converting a query into a SQL statement.
 * @param QueryBuilder $builder
 * @return self a prepared query instance which will be used by [[QueryBuilder]] to build the SQL
 */',
        'startLine' => 172,
        'endLine' => 175,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'currentClassName' => 'yii\\db\\Query',
        'aliasName' => NULL,
      ),
      'batch' => 
      array (
        'name' => 'batch',
        'parameters' => 
        array (
          'batchSize' => 
          array (
            'name' => 'batchSize',
            'default' => 
            array (
              'code' => '100',
              'attributes' => 
              array (
                'startLine' => 198,
                'endLine' => 198,
                'startTokenPos' => 278,
                'startFilePos' => 7262,
                'endTokenPos' => 278,
                'endFilePos' => 7264,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 198,
            'endLine' => 198,
            'startColumn' => 27,
            'endColumn' => 42,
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
                'startLine' => 198,
                'endLine' => 198,
                'startTokenPos' => 285,
                'startFilePos' => 7273,
                'endTokenPos' => 285,
                'endFilePos' => 7276,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 198,
            'endLine' => 198,
            'startColumn' => 45,
            'endColumn' => 54,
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
 * Starts a batch query.
 *
 * A batch query supports fetching data in batches, which can keep the memory usage under a limit.
 * This method will return a [[BatchQueryResult]] object which implements the [[\\Iterator]] interface
 * and can be traversed to retrieve the data in batches.
 *
 * For example,
 *
 * ```
 * $query = (new Query)->from(\'user\');
 * foreach ($query->batch() as $rows) {
 *     // $rows is an array of 100 or fewer rows from user table
 * }
 * ```
 *
 * @param int $batchSize the number of records to be fetched in each batch.
 * @param Connection|null $db the database connection. If not set, the "db" application component will be used.
 * @return BatchQueryResult the batch query result. It implements the [[\\Iterator]] interface
 * and can be traversed to retrieve the data in batches.
 */',
        'startLine' => 198,
        'endLine' => 207,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'currentClassName' => 'yii\\db\\Query',
        'aliasName' => NULL,
      ),
      'each' => 
      array (
        'name' => 'each',
        'parameters' => 
        array (
          'batchSize' => 
          array (
            'name' => 'batchSize',
            'default' => 
            array (
              'code' => '100',
              'attributes' => 
              array (
                'startLine' => 226,
                'endLine' => 226,
                'startTokenPos' => 355,
                'startFilePos' => 8293,
                'endTokenPos' => 355,
                'endFilePos' => 8295,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 226,
            'endLine' => 226,
            'startColumn' => 26,
            'endColumn' => 41,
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
                'startLine' => 226,
                'endLine' => 226,
                'startTokenPos' => 362,
                'startFilePos' => 8304,
                'endTokenPos' => 362,
                'endFilePos' => 8307,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 226,
            'endLine' => 226,
            'startColumn' => 44,
            'endColumn' => 53,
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
 * Starts a batch query and retrieves data row by row.
 *
 * This method is similar to [[batch()]] except that in each iteration of the result,
 * only one row of data is returned. For example,
 *
 * ```
 * $query = (new Query)->from(\'user\');
 * foreach ($query->each() as $row) {
 * }
 * ```
 *
 * @param int $batchSize the number of records to be fetched in each batch.
 * @param Connection|null $db the database connection. If not set, the "db" application component will be used.
 * @return BatchQueryResult the batch query result. It implements the [[\\Iterator]] interface
 * and can be traversed to retrieve the data in batches.
 */',
        'startLine' => 226,
        'endLine' => 235,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'currentClassName' => 'yii\\db\\Query',
        'aliasName' => NULL,
      ),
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
                'startLine' => 243,
                'endLine' => 243,
                'startTokenPos' => 432,
                'startFilePos' => 8956,
                'endTokenPos' => 432,
                'endFilePos' => 8959,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 243,
            'endLine' => 243,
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
 * @param Connection|null $db the database connection used to generate the SQL statement.
 * If this parameter is not given, the `db` application component will be used.
 * @return array the query results. If the query results in nothing, an empty array will be returned.
 */',
        'startLine' => 243,
        'endLine' => 252,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'currentClassName' => 'yii\\db\\Query',
        'aliasName' => NULL,
      ),
      'populate' => 
      array (
        'name' => 'populate',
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
            'startLine' => 261,
            'endLine' => 261,
            'startColumn' => 30,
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
 * Converts the raw query results into the format as specified by this query.
 * This method is internally used to convert the data fetched from database
 * into the format as required by this query.
 * @param array $rows the raw query result from database
 * @return array the converted query result
 */',
        'startLine' => 261,
        'endLine' => 272,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'currentClassName' => 'yii\\db\\Query',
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
                'startLine' => 281,
                'endLine' => 281,
                'startTokenPos' => 578,
                'startFilePos' => 10234,
                'endTokenPos' => 578,
                'endFilePos' => 10237,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 281,
            'endLine' => 281,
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
 * @param Connection|null $db the database connection used to generate the SQL statement.
 * If this parameter is not given, the `db` application component will be used.
 * @return array|bool the first row (in terms of an array) of the query result. False is returned if the query
 * results in nothing.
 */',
        'startLine' => 281,
        'endLine' => 288,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'currentClassName' => 'yii\\db\\Query',
        'aliasName' => NULL,
      ),
      'scalar' => 
      array (
        'name' => 'scalar',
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
                'startLine' => 298,
                'endLine' => 298,
                'startTokenPos' => 628,
                'startFilePos' => 10928,
                'endTokenPos' => 628,
                'endFilePos' => 10931,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 298,
            'endLine' => 298,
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
 * Returns the query result as a scalar value.
 * The value returned will be the first column in the first row of the query results.
 * @param Connection|null $db the database connection used to generate the SQL statement.
 * If this parameter is not given, the `db` application component will be used.
 * @return string|int|null|false the value of the first column in the first row of the query result.
 * False is returned if the query result is empty.
 */',
        'startLine' => 298,
        'endLine' => 305,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'currentClassName' => 'yii\\db\\Query',
        'aliasName' => NULL,
      ),
      'column' => 
      array (
        'name' => 'column',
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
                'startLine' => 313,
                'endLine' => 313,
                'startTokenPos' => 678,
                'startFilePos' => 11510,
                'endTokenPos' => 678,
                'endFilePos' => 11513,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 313,
            'endLine' => 313,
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
 * Executes the query and returns the first column of the result.
 * @param Connection|null $db the database connection used to generate the SQL statement.
 * If this parameter is not given, the `db` application component will be used.
 * @return array the first column of the query result. An empty array is returned if the query results in nothing.
 */',
        'startLine' => 313,
        'endLine' => 351,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'currentClassName' => 'yii\\db\\Query',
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
                'startLine' => 362,
                'endLine' => 362,
                'startTokenPos' => 1056,
                'startFilePos' => 13468,
                'endTokenPos' => 1056,
                'endFilePos' => 13470,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 362,
            'endLine' => 362,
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
                'startLine' => 362,
                'endLine' => 362,
                'startTokenPos' => 1063,
                'startFilePos' => 13479,
                'endTokenPos' => 1063,
                'endFilePos' => 13482,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 362,
            'endLine' => 362,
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
 * Make sure you properly [quote](guide:db-dao#quoting-table-and-column-names) column names in the expression.
 * @param Connection|null $db the database connection used to generate the SQL statement.
 * If this parameter is not given (or null), the `db` application component will be used.
 * @return int|string|null number of records. The result may be a string depending on the
 * underlying database engine and to support integer values higher than a 32bit PHP integer can handle.
 */',
        'startLine' => 362,
        'endLine' => 369,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'currentClassName' => 'yii\\db\\Query',
        'aliasName' => NULL,
      ),
      'sum' => 
      array (
        'name' => 'sum',
        'parameters' => 
        array (
          'q' => 
          array (
            'name' => 'q',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 379,
            'endLine' => 379,
            'startColumn' => 25,
            'endColumn' => 26,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'db' => 
          array (
            'name' => 'db',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 379,
                'endLine' => 379,
                'startTokenPos' => 1119,
                'startFilePos' => 14154,
                'endTokenPos' => 1119,
                'endFilePos' => 14157,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 379,
            'endLine' => 379,
            'startColumn' => 29,
            'endColumn' => 38,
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
 * Returns the sum of the specified column values.
 * @param string $q the column name or expression.
 * Make sure you properly [quote](guide:db-dao#quoting-table-and-column-names) column names in the expression.
 * @param Connection|null $db the database connection used to generate the SQL statement.
 * If this parameter is not given, the `db` application component will be used.
 * @return mixed the sum of the specified column values.
 */',
        'startLine' => 379,
        'endLine' => 386,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'currentClassName' => 'yii\\db\\Query',
        'aliasName' => NULL,
      ),
      'average' => 
      array (
        'name' => 'average',
        'parameters' => 
        array (
          'q' => 
          array (
            'name' => 'q',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 396,
            'endLine' => 396,
            'startColumn' => 29,
            'endColumn' => 30,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'db' => 
          array (
            'name' => 'db',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 396,
                'endLine' => 396,
                'startTokenPos' => 1175,
                'startFilePos' => 14839,
                'endTokenPos' => 1175,
                'endFilePos' => 14842,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 396,
            'endLine' => 396,
            'startColumn' => 33,
            'endColumn' => 42,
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
 * Returns the average of the specified column values.
 * @param string $q the column name or expression.
 * Make sure you properly [quote](guide:db-dao#quoting-table-and-column-names) column names in the expression.
 * @param Connection|null $db the database connection used to generate the SQL statement.
 * If this parameter is not given, the `db` application component will be used.
 * @return mixed the average of the specified column values.
 */',
        'startLine' => 396,
        'endLine' => 403,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'currentClassName' => 'yii\\db\\Query',
        'aliasName' => NULL,
      ),
      'min' => 
      array (
        'name' => 'min',
        'parameters' => 
        array (
          'q' => 
          array (
            'name' => 'q',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 413,
            'endLine' => 413,
            'startColumn' => 25,
            'endColumn' => 26,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'db' => 
          array (
            'name' => 'db',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 413,
                'endLine' => 413,
                'startTokenPos' => 1231,
                'startFilePos' => 15520,
                'endTokenPos' => 1231,
                'endFilePos' => 15523,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 413,
            'endLine' => 413,
            'startColumn' => 29,
            'endColumn' => 38,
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
 * Returns the minimum of the specified column values.
 * @param string $q the column name or expression.
 * Make sure you properly [quote](guide:db-dao#quoting-table-and-column-names) column names in the expression.
 * @param Connection|null $db the database connection used to generate the SQL statement.
 * If this parameter is not given, the `db` application component will be used.
 * @return mixed the minimum of the specified column values.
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
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'currentClassName' => 'yii\\db\\Query',
        'aliasName' => NULL,
      ),
      'max' => 
      array (
        'name' => 'max',
        'parameters' => 
        array (
          'q' => 
          array (
            'name' => 'q',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 426,
            'endLine' => 426,
            'startColumn' => 25,
            'endColumn' => 26,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'db' => 
          array (
            'name' => 'db',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 426,
                'endLine' => 426,
                'startTokenPos' => 1270,
                'startFilePos' => 16125,
                'endTokenPos' => 1270,
                'endFilePos' => 16128,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 426,
            'endLine' => 426,
            'startColumn' => 29,
            'endColumn' => 38,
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
 * Returns the maximum of the specified column values.
 * @param string $q the column name or expression.
 * Make sure you properly [quote](guide:db-dao#quoting-table-and-column-names) column names in the expression.
 * @param Connection|null $db the database connection used to generate the SQL statement.
 * If this parameter is not given, the `db` application component will be used.
 * @return mixed the maximum of the specified column values.
 */',
        'startLine' => 426,
        'endLine' => 429,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'currentClassName' => 'yii\\db\\Query',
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
                'startLine' => 437,
                'endLine' => 437,
                'startTokenPos' => 1306,
                'startFilePos' => 16589,
                'endTokenPos' => 1306,
                'endFilePos' => 16592,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 437,
            'endLine' => 437,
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
 * @param Connection|null $db the database connection used to generate the SQL statement.
 * If this parameter is not given, the `db` application component will be used.
 * @return bool whether the query result contains any row of data.
 */',
        'startLine' => 437,
        'endLine' => 447,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'currentClassName' => 'yii\\db\\Query',
        'aliasName' => NULL,
      ),
      'queryScalar' => 
      array (
        'name' => 'queryScalar',
        'parameters' => 
        array (
          'selectExpression' => 
          array (
            'name' => 'selectExpression',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 457,
            'endLine' => 457,
            'startColumn' => 36,
            'endColumn' => 52,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'db' => 
          array (
            'name' => 'db',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 457,
            'endLine' => 457,
            'startColumn' => 55,
            'endColumn' => 57,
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
 * Queries a scalar value by setting [[select]] first.
 * Restores the value of select to make this query reusable.
 * @param string|ExpressionInterface $selectExpression
 * @param Connection|null $db the database connection used to execute the query.
 * @return bool|string|null
 * @throws \\Throwable if can\'t create command
 */',
        'startLine' => 457,
        'endLine' => 507,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'currentClassName' => 'yii\\db\\Query',
        'aliasName' => NULL,
      ),
      'getTablesUsedInFrom' => 
      array (
        'name' => 'getTablesUsedInFrom',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns table names used in [[from]] indexed by aliases.
 * Both aliases and names are enclosed into {{ and }}.
 * @return string[] table names indexed by aliases
 * @throws \\yii\\base\\InvalidConfigException
 * @since 2.0.12
 */',
        'startLine' => 516,
        'endLine' => 533,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'currentClassName' => 'yii\\db\\Query',
        'aliasName' => NULL,
      ),
      'cleanUpTableNames' => 
      array (
        'name' => 'cleanUpTableNames',
        'parameters' => 
        array (
          'tableNames' => 
          array (
            'name' => 'tableNames',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 542,
            'endLine' => 542,
            'startColumn' => 42,
            'endColumn' => 52,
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
 * Clean up table names and aliases
 * Both aliases and names are enclosed into {{ and }}.
 * @param array $tableNames non-empty array
 * @return string[] table names indexed by aliases
 * @since 2.0.14
 */',
        'startLine' => 542,
        'endLine' => 601,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'currentClassName' => 'yii\\db\\Query',
        'aliasName' => NULL,
      ),
      'ensureNameQuoted' => 
      array (
        'name' => 'ensureNameQuoted',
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
            'startLine' => 608,
            'endLine' => 608,
            'startColumn' => 39,
            'endColumn' => 43,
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
 * Ensures name is wrapped with {{ and }}
 * @param string $name
 * @return string
 */',
        'startLine' => 608,
        'endLine' => 616,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'currentClassName' => 'yii\\db\\Query',
        'aliasName' => NULL,
      ),
      'select' => 
      array (
        'name' => 'select',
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
            'startLine' => 640,
            'endLine' => 640,
            'startColumn' => 28,
            'endColumn' => 35,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'option' => 
          array (
            'name' => 'option',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 640,
                'endLine' => 640,
                'startTokenPos' => 2231,
                'startFilePos' => 23265,
                'endTokenPos' => 2231,
                'endFilePos' => 23268,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 640,
            'endLine' => 640,
            'startColumn' => 38,
            'endColumn' => 51,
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
 * Sets the SELECT part of the query.
 * @param string|array|ExpressionInterface $columns the columns to be selected.
 * Columns can be specified in either a string (e.g. "id, name") or an array (e.g. [\'id\', \'name\']).
 * Columns can be prefixed with table names (e.g. "user.id") and/or contain column aliases (e.g. "user.id AS user_id").
 * The method will automatically quote the column names unless a column contains some parenthesis
 * (which means the column contains a DB expression). A DB expression may also be passed in form of
 * an [[ExpressionInterface]] object.
 *
 * Note that if you are selecting an expression like `CONCAT(first_name, \' \', last_name)`, you should
 * use an array to specify the columns. Otherwise, the expression may be incorrectly split into several parts.
 *
 * When the columns are specified as an array, you may also use array keys as the column aliases (if a column
 * does not need alias, do not use a string key).
 *
 * Starting from version 2.0.1, you may also select sub-queries as columns by specifying each such column
 * as a `Query` instance representing the sub-query.
 *
 * @param string|null $option additional option that should be appended to the \'SELECT\' keyword. For example,
 * in MySQL, the option \'SQL_CALC_FOUND_ROWS\' can be used.
 * @return $this the query object itself
 */',
        'startLine' => 640,
        'endLine' => 645,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'currentClassName' => 'yii\\db\\Query',
        'aliasName' => NULL,
      ),
      'addSelect' => 
      array (
        'name' => 'addSelect',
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
            'startLine' => 662,
            'endLine' => 662,
            'startColumn' => 31,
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
 * Add more columns to the SELECT part of the query.
 *
 * Note, that if [[select]] has not been specified before, you should include `*` explicitly
 * if you want to select all remaining columns too:
 *
 * ```
 * $query->addSelect(["*", "CONCAT(first_name, \' \', last_name) AS full_name"])->one();
 * ```
 *
 * @param string|array|ExpressionInterface $columns the columns to add to the select. See [[select()]] for more
 * details about the format of this parameter.
 * @return $this the query object itself
 * @see select()
 */',
        'startLine' => 662,
        'endLine' => 673,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'currentClassName' => 'yii\\db\\Query',
        'aliasName' => NULL,
      ),
      'normalizeSelect' => 
      array (
        'name' => 'normalizeSelect',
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
            'startLine' => 682,
            'endLine' => 682,
            'startColumn' => 40,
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
 * Normalizes the SELECT columns passed to [[select()]] or [[addSelect()]].
 *
 * @param string|array|ExpressionInterface $columns
 * @return array
 * @since 2.0.21
 */',
        'startLine' => 682,
        'endLine' => 716,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'currentClassName' => 'yii\\db\\Query',
        'aliasName' => NULL,
      ),
      'getUniqueColumns' => 
      array (
        'name' => 'getUniqueColumns',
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
            'startLine' => 727,
            'endLine' => 727,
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
 * Returns unique column names excluding duplicates.
 * Columns to be removed:
 * - if column definition already present in SELECT part with same alias
 * - if column definition without alias already present in SELECT part without alias too
 * @param array $columns the columns to be merged to the select.
 * @since 2.0.14
 * @deprecated in 2.0.21
 */',
        'startLine' => 727,
        'endLine' => 751,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'currentClassName' => 'yii\\db\\Query',
        'aliasName' => NULL,
      ),
      'getUnaliasedColumnsFromSelect' => 
      array (
        'name' => 'getUnaliasedColumnsFromSelect',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @return array List of columns without aliases from SELECT statement.
 * @since 2.0.14
 * @deprecated in 2.0.21
 */',
        'startLine' => 758,
        'endLine' => 769,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'currentClassName' => 'yii\\db\\Query',
        'aliasName' => NULL,
      ),
      'distinct' => 
      array (
        'name' => 'distinct',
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
                'startLine' => 776,
                'endLine' => 776,
                'startTokenPos' => 2930,
                'startFilePos' => 28367,
                'endTokenPos' => 2930,
                'endFilePos' => 28370,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 776,
            'endLine' => 776,
            'startColumn' => 30,
            'endColumn' => 42,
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
 * Sets the value indicating whether to SELECT DISTINCT or not.
 * @param bool $value whether to SELECT DISTINCT or not.
 * @return $this the query object itself
 */',
        'startLine' => 776,
        'endLine' => 780,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'currentClassName' => 'yii\\db\\Query',
        'aliasName' => NULL,
      ),
      'from' => 
      array (
        'name' => 'from',
        'parameters' => 
        array (
          'tables' => 
          array (
            'name' => 'tables',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 816,
            'endLine' => 816,
            'startColumn' => 26,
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
 * Sets the FROM part of the query.
 * @param string|array|ExpressionInterface $tables the table(s) to be selected from. This can be either a string (e.g. `\'user\'`)
 * or an array (e.g. `[\'user\', \'profile\']`) specifying one or several table names.
 * Table names can contain schema prefixes (e.g. `\'public.user\'`) and/or table aliases (e.g. `\'user u\'`).
 * The method will automatically quote the table names unless it contains some parenthesis
 * (which means the table is given as a sub-query or DB expression).
 *
 * When the tables are specified as an array, you may also use the array keys as the table aliases
 * (if a table does not need alias, do not use a string key).
 *
 * Use a Query object to represent a sub-query. In this case, the corresponding array key will be used
 * as the alias for the sub-query.
 *
 * To specify the `FROM` part in plain SQL, you may pass an instance of [[ExpressionInterface]].
 *
 * Here are some examples:
 *
 * ```
 * // SELECT * FROM  `user` `u`, `profile`;
 * $query = (new \\yii\\db\\Query)->from([\'u\' => \'user\', \'profile\']);
 *
 * // SELECT * FROM (SELECT * FROM `user` WHERE `active` = 1) `activeusers`;
 * $subquery = (new \\yii\\db\\Query)->from(\'user\')->where([\'active\' => true])
 * $query = (new \\yii\\db\\Query)->from([\'activeusers\' => $subquery]);
 *
 * // subquery can also be a string with plain SQL wrapped in parenthesis
 * // SELECT * FROM (SELECT * FROM `user` WHERE `active` = 1) `activeusers`;
 * $subquery = "(SELECT * FROM `user` WHERE `active` = 1)";
 * $query = (new \\yii\\db\\Query)->from([\'activeusers\' => $subquery]);
 * ```
 *
 * @return $this the query object itself
 */',
        'startLine' => 816,
        'endLine' => 826,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'currentClassName' => 'yii\\db\\Query',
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
            'startLine' => 845,
            'endLine' => 845,
            'startColumn' => 27,
            'endColumn' => 36,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'params' => 
          array (
            'name' => 'params',
            'default' => 
            array (
              'code' => '[]',
              'attributes' => 
              array (
                'startLine' => 845,
                'endLine' => 845,
                'startTokenPos' => 3054,
                'startFilePos' => 31322,
                'endTokenPos' => 3055,
                'endFilePos' => 31323,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 845,
            'endLine' => 845,
            'startColumn' => 39,
            'endColumn' => 50,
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
 * Sets the WHERE part of the query.
 *
 * The method requires a `$condition` parameter, and optionally a `$params` parameter
 * specifying the values to be bound to the query.
 *
 * The `$condition` parameter should be either a string (e.g. `\'id=1\'`) or an array.
 *
 * {@inheritdoc}
 *
 * @param string|array|ExpressionInterface $condition the conditions that should be put in the WHERE part.
 * @param array $params the parameters (name => value) to be bound to the query.
 * @return $this the query object itself
 * @see andWhere()
 * @see orWhere()
 * @see QueryInterface::where()
 */',
        'startLine' => 845,
        'endLine' => 850,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'currentClassName' => 'yii\\db\\Query',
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
            'startLine' => 862,
            'endLine' => 862,
            'startColumn' => 30,
            'endColumn' => 39,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'params' => 
          array (
            'name' => 'params',
            'default' => 
            array (
              'code' => '[]',
              'attributes' => 
              array (
                'startLine' => 862,
                'endLine' => 862,
                'startTokenPos' => 3099,
                'startFilePos' => 31989,
                'endTokenPos' => 3100,
                'endFilePos' => 31990,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 862,
            'endLine' => 862,
            'startColumn' => 42,
            'endColumn' => 53,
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
 * Adds an additional WHERE condition to the existing one.
 * The new condition and the existing one will be joined using the `AND` operator.
 * @param string|array|ExpressionInterface $condition the new WHERE condition. Please refer to [[where()]]
 * on how to specify this parameter.
 * @param array $params the parameters (name => value) to be bound to the query.
 * @return $this the query object itself
 * @see where()
 * @see orWhere()
 */',
        'startLine' => 862,
        'endLine' => 873,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'currentClassName' => 'yii\\db\\Query',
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
            'startLine' => 885,
            'endLine' => 885,
            'startColumn' => 29,
            'endColumn' => 38,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'params' => 
          array (
            'name' => 'params',
            'default' => 
            array (
              'code' => '[]',
              'attributes' => 
              array (
                'startLine' => 885,
                'endLine' => 885,
                'startTokenPos' => 3242,
                'startFilePos' => 32946,
                'endTokenPos' => 3243,
                'endFilePos' => 32947,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 885,
            'endLine' => 885,
            'startColumn' => 41,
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
 * Adds an additional WHERE condition to the existing one.
 * The new condition and the existing one will be joined using the `OR` operator.
 * @param string|array|ExpressionInterface $condition the new WHERE condition. Please refer to [[where()]]
 * on how to specify this parameter.
 * @param array $params the parameters (name => value) to be bound to the query.
 * @return $this the query object itself
 * @see where()
 * @see andWhere()
 */',
        'startLine' => 885,
        'endLine' => 894,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'currentClassName' => 'yii\\db\\Query',
        'aliasName' => NULL,
      ),
      'andFilterCompare' => 
      array (
        'name' => 'andFilterCompare',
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
            'startLine' => 922,
            'endLine' => 922,
            'startColumn' => 38,
            'endColumn' => 42,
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
            'startLine' => 922,
            'endLine' => 922,
            'startColumn' => 45,
            'endColumn' => 50,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
          'defaultOperator' => 
          array (
            'name' => 'defaultOperator',
            'default' => 
            array (
              'code' => '\'=\'',
              'attributes' => 
              array (
                'startLine' => 922,
                'endLine' => 922,
                'startTokenPos' => 3331,
                'startFilePos' => 34882,
                'endTokenPos' => 3331,
                'endFilePos' => 34884,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 922,
            'endLine' => 922,
            'startColumn' => 53,
            'endColumn' => 74,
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
 * Adds a filtering condition for a specific column and allow the user to choose a filter operator.
 *
 * It adds an additional WHERE condition for the given field and determines the comparison operator
 * based on the first few characters of the given value.
 * The condition is added in the same way as in [[andFilterWhere]] so [[isEmpty()|empty values]] are ignored.
 * The new condition and the existing one will be joined using the `AND` operator.
 *
 * The comparison operator is intelligently determined based on the first few characters in the given value.
 * In particular, it recognizes the following operators if they appear as the leading characters in the given value:
 *
 * - `<`: the column must be less than the given value.
 * - `>`: the column must be greater than the given value.
 * - `<=`: the column must be less than or equal to the given value.
 * - `>=`: the column must be greater than or equal to the given value.
 * - `<>`: the column must not be the same as the given value.
 * - `=`: the column must be equal to the given value.
 * - If none of the above operators is detected, the `$defaultOperator` will be used.
 *
 * @param string $name the column name.
 * @param string $value the column value optionally prepended with the comparison operator.
 * @param string $defaultOperator The operator to use, when no operator is given in `$value`.
 * Defaults to `=`, performing an exact match.
 * @return $this The query object itself
 * @since 2.0.8
 */',
        'startLine' => 922,
        'endLine' => 932,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'currentClassName' => 'yii\\db\\Query',
        'aliasName' => NULL,
      ),
      'join' => 
      array (
        'name' => 'join',
        'parameters' => 
        array (
          'type' => 
          array (
            'name' => 'type',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 966,
            'endLine' => 966,
            'startColumn' => 26,
            'endColumn' => 30,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'table' => 
          array (
            'name' => 'table',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 966,
            'endLine' => 966,
            'startColumn' => 33,
            'endColumn' => 38,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
          'on' => 
          array (
            'name' => 'on',
            'default' => 
            array (
              'code' => '\'\'',
              'attributes' => 
              array (
                'startLine' => 966,
                'endLine' => 966,
                'startTokenPos' => 3433,
                'startFilePos' => 37001,
                'endTokenPos' => 3433,
                'endFilePos' => 37002,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 966,
            'endLine' => 966,
            'startColumn' => 41,
            'endColumn' => 48,
            'parameterIndex' => 2,
            'isOptional' => true,
          ),
          'params' => 
          array (
            'name' => 'params',
            'default' => 
            array (
              'code' => '[]',
              'attributes' => 
              array (
                'startLine' => 966,
                'endLine' => 966,
                'startTokenPos' => 3440,
                'startFilePos' => 37015,
                'endTokenPos' => 3441,
                'endFilePos' => 37016,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 966,
            'endLine' => 966,
            'startColumn' => 51,
            'endColumn' => 62,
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
 * Appends a JOIN part to the query.
 * The first parameter specifies what type of join it is.
 * @param string $type the type of join, such as INNER JOIN, LEFT JOIN.
 * @param string|array $table the table or sub-query to be joined.
 *
 * Use a string to represent the name of the table to be joined.
 * The table name can contain a schema prefix (e.g. \'public.user\') and/or table alias (e.g. \'user u\').
 * The method will automatically quote the table name unless it contains some parenthesis
 * (which means the table is given as a sub-query or DB expression).
 *
 * You may also specify the table as an array with one element, using the array key as the table alias
 * (e.g. [\'u\' => \'user\']).
 *
 * To join a sub-query, use an array with one element, with the value set to a [[Query]] object
 * representing the sub-query, and the corresponding key representing the alias.
 *
 * @param string|array $on the join condition that should appear in the ON part.
 * Please refer to [[where()]] on how to specify this parameter.
 *
 * Note that the array format of [[where()]] is designed to match columns to values instead of columns to columns, so
 * the following would **not** work as expected: `[\'post.author_id\' => \'user.id\']`, it would
 * match the `post.author_id` column value against the string `\'user.id\'`.
 * It is recommended to use the string syntax here which is more suited for a join:
 *
 * ```
 * \'post.author_id = user.id\'
 * ```
 *
 * @param array $params the parameters (name => value) to be bound to the query.
 * @return $this the query object itself
 */',
        'startLine' => 966,
        'endLine' => 970,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'currentClassName' => 'yii\\db\\Query',
        'aliasName' => NULL,
      ),
      'innerJoin' => 
      array (
        'name' => 'innerJoin',
        'parameters' => 
        array (
          'table' => 
          array (
            'name' => 'table',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 992,
            'endLine' => 992,
            'startColumn' => 31,
            'endColumn' => 36,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'on' => 
          array (
            'name' => 'on',
            'default' => 
            array (
              'code' => '\'\'',
              'attributes' => 
              array (
                'startLine' => 992,
                'endLine' => 992,
                'startTokenPos' => 3492,
                'startFilePos' => 38302,
                'endTokenPos' => 3492,
                'endFilePos' => 38303,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 992,
            'endLine' => 992,
            'startColumn' => 39,
            'endColumn' => 46,
            'parameterIndex' => 1,
            'isOptional' => true,
          ),
          'params' => 
          array (
            'name' => 'params',
            'default' => 
            array (
              'code' => '[]',
              'attributes' => 
              array (
                'startLine' => 992,
                'endLine' => 992,
                'startTokenPos' => 3499,
                'startFilePos' => 38316,
                'endTokenPos' => 3500,
                'endFilePos' => 38317,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 992,
            'endLine' => 992,
            'startColumn' => 49,
            'endColumn' => 60,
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
 * Appends an INNER JOIN part to the query.
 * @param string|array $table the table or sub-query to be joined.
 *
 * Use a string to represent the name of the table to be joined.
 * The table name can contain a schema prefix (e.g. \'public.user\') and/or table alias (e.g. \'user u\').
 * The method will automatically quote the table name unless it contains some parenthesis
 * (which means the table is given as a sub-query or DB expression).
 *
 * You may also specify the table as an array with one element, using the array key as the table alias
 * (e.g. [\'u\' => \'user\']).
 *
 * To join a sub-query, use an array with one element, with the value set to a [[Query]] object
 * representing the sub-query, and the corresponding key representing the alias.
 *
 * @param string|array $on the join condition that should appear in the ON part.
 * Please refer to [[join()]] on how to specify this parameter.
 * @param array $params the parameters (name => value) to be bound to the query.
 * @return $this the query object itself
 */',
        'startLine' => 992,
        'endLine' => 996,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'currentClassName' => 'yii\\db\\Query',
        'aliasName' => NULL,
      ),
      'leftJoin' => 
      array (
        'name' => 'leftJoin',
        'parameters' => 
        array (
          'table' => 
          array (
            'name' => 'table',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1018,
            'endLine' => 1018,
            'startColumn' => 30,
            'endColumn' => 35,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'on' => 
          array (
            'name' => 'on',
            'default' => 
            array (
              'code' => '\'\'',
              'attributes' => 
              array (
                'startLine' => 1018,
                'endLine' => 1018,
                'startTokenPos' => 3551,
                'startFilePos' => 39612,
                'endTokenPos' => 3551,
                'endFilePos' => 39613,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1018,
            'endLine' => 1018,
            'startColumn' => 38,
            'endColumn' => 45,
            'parameterIndex' => 1,
            'isOptional' => true,
          ),
          'params' => 
          array (
            'name' => 'params',
            'default' => 
            array (
              'code' => '[]',
              'attributes' => 
              array (
                'startLine' => 1018,
                'endLine' => 1018,
                'startTokenPos' => 3558,
                'startFilePos' => 39626,
                'endTokenPos' => 3559,
                'endFilePos' => 39627,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1018,
            'endLine' => 1018,
            'startColumn' => 48,
            'endColumn' => 59,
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
 * Appends a LEFT OUTER JOIN part to the query.
 * @param string|array $table the table or sub-query to be joined.
 *
 * Use a string to represent the name of the table to be joined.
 * The table name can contain a schema prefix (e.g. \'public.user\') and/or table alias (e.g. \'user u\').
 * The method will automatically quote the table name unless it contains some parenthesis
 * (which means the table is given as a sub-query or DB expression).
 *
 * You may also specify the table as an array with one element, using the array key as the table alias
 * (e.g. [\'u\' => \'user\']).
 *
 * To join a sub-query, use an array with one element, with the value set to a [[Query]] object
 * representing the sub-query, and the corresponding key representing the alias.
 *
 * @param string|array $on the join condition that should appear in the ON part.
 * Please refer to [[join()]] on how to specify this parameter.
 * @param array $params the parameters (name => value) to be bound to the query
 * @return $this the query object itself
 */',
        'startLine' => 1018,
        'endLine' => 1022,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'currentClassName' => 'yii\\db\\Query',
        'aliasName' => NULL,
      ),
      'rightJoin' => 
      array (
        'name' => 'rightJoin',
        'parameters' => 
        array (
          'table' => 
          array (
            'name' => 'table',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1044,
            'endLine' => 1044,
            'startColumn' => 31,
            'endColumn' => 36,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'on' => 
          array (
            'name' => 'on',
            'default' => 
            array (
              'code' => '\'\'',
              'attributes' => 
              array (
                'startLine' => 1044,
                'endLine' => 1044,
                'startTokenPos' => 3610,
                'startFilePos' => 40923,
                'endTokenPos' => 3610,
                'endFilePos' => 40924,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1044,
            'endLine' => 1044,
            'startColumn' => 39,
            'endColumn' => 46,
            'parameterIndex' => 1,
            'isOptional' => true,
          ),
          'params' => 
          array (
            'name' => 'params',
            'default' => 
            array (
              'code' => '[]',
              'attributes' => 
              array (
                'startLine' => 1044,
                'endLine' => 1044,
                'startTokenPos' => 3617,
                'startFilePos' => 40937,
                'endTokenPos' => 3618,
                'endFilePos' => 40938,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1044,
            'endLine' => 1044,
            'startColumn' => 49,
            'endColumn' => 60,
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
 * Appends a RIGHT OUTER JOIN part to the query.
 * @param string|array $table the table or sub-query to be joined.
 *
 * Use a string to represent the name of the table to be joined.
 * The table name can contain a schema prefix (e.g. \'public.user\') and/or table alias (e.g. \'user u\').
 * The method will automatically quote the table name unless it contains some parenthesis
 * (which means the table is given as a sub-query or DB expression).
 *
 * You may also specify the table as an array with one element, using the array key as the table alias
 * (e.g. [\'u\' => \'user\']).
 *
 * To join a sub-query, use an array with one element, with the value set to a [[Query]] object
 * representing the sub-query, and the corresponding key representing the alias.
 *
 * @param string|array $on the join condition that should appear in the ON part.
 * Please refer to [[join()]] on how to specify this parameter.
 * @param array $params the parameters (name => value) to be bound to the query
 * @return $this the query object itself
 */',
        'startLine' => 1044,
        'endLine' => 1048,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'currentClassName' => 'yii\\db\\Query',
        'aliasName' => NULL,
      ),
      'groupBy' => 
      array (
        'name' => 'groupBy',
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
            'startLine' => 1066,
            'endLine' => 1066,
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
 * Sets the GROUP BY part of the query.
 * @param string|array|ExpressionInterface|null $columns the columns to be grouped by.
 * Columns can be specified in either a string (e.g. "id, name") or an array (e.g. [\'id\', \'name\']).
 * The method will automatically quote the column names unless a column contains some parenthesis
 * (which means the column contains a DB expression).
 *
 * Note that if your group-by is an expression containing commas, you should always use an array
 * to represent the group-by information. Otherwise, the method will not be able to correctly determine
 * the group-by columns.
 *
 * Since version 2.0.7, an [[ExpressionInterface]] object can be passed to specify the GROUP BY part explicitly in plain SQL.
 * Since version 2.0.14, an [[ExpressionInterface]] object can be passed as well.
 * @return $this the query object itself
 * @see addGroupBy()
 */',
        'startLine' => 1066,
        'endLine' => 1075,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'currentClassName' => 'yii\\db\\Query',
        'aliasName' => NULL,
      ),
      'addGroupBy' => 
      array (
        'name' => 'addGroupBy',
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
            'startLine' => 1093,
            'endLine' => 1093,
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
 * Adds additional group-by columns to the existing ones.
 * @param string|array|ExpressionInterface $columns additional columns to be grouped by.
 * Columns can be specified in either a string (e.g. "id, name") or an array (e.g. [\'id\', \'name\']).
 * The method will automatically quote the column names unless a column contains some parenthesis
 * (which means the column contains a DB expression).
 *
 * Note that if your group-by is an expression containing commas, you should always use an array
 * to represent the group-by information. Otherwise, the method will not be able to correctly determine
 * the group-by columns.
 *
 * Since version 2.0.7, an [[Expression]] object can be passed to specify the GROUP BY part explicitly in plain SQL.
 * Since version 2.0.14, an [[ExpressionInterface]] object can be passed as well.
 * @return $this the query object itself
 * @see groupBy()
 */',
        'startLine' => 1093,
        'endLine' => 1107,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'currentClassName' => 'yii\\db\\Query',
        'aliasName' => NULL,
      ),
      'having' => 
      array (
        'name' => 'having',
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
            'startLine' => 1118,
            'endLine' => 1118,
            'startColumn' => 28,
            'endColumn' => 37,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'params' => 
          array (
            'name' => 'params',
            'default' => 
            array (
              'code' => '[]',
              'attributes' => 
              array (
                'startLine' => 1118,
                'endLine' => 1118,
                'startTokenPos' => 3894,
                'startFilePos' => 44327,
                'endTokenPos' => 3895,
                'endFilePos' => 44328,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1118,
            'endLine' => 1118,
            'startColumn' => 40,
            'endColumn' => 51,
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
 * Sets the HAVING part of the query.
 * @param string|array|ExpressionInterface $condition the conditions to be put after HAVING.
 * Please refer to [[where()]] on how to specify this parameter.
 * @param array $params the parameters (name => value) to be bound to the query.
 * @return $this the query object itself
 * @see andHaving()
 * @see orHaving()
 */',
        'startLine' => 1118,
        'endLine' => 1123,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'currentClassName' => 'yii\\db\\Query',
        'aliasName' => NULL,
      ),
      'andHaving' => 
      array (
        'name' => 'andHaving',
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
            'startLine' => 1135,
            'endLine' => 1135,
            'startColumn' => 31,
            'endColumn' => 40,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'params' => 
          array (
            'name' => 'params',
            'default' => 
            array (
              'code' => '[]',
              'attributes' => 
              array (
                'startLine' => 1135,
                'endLine' => 1135,
                'startTokenPos' => 3939,
                'startFilePos' => 45000,
                'endTokenPos' => 3940,
                'endFilePos' => 45001,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1135,
            'endLine' => 1135,
            'startColumn' => 43,
            'endColumn' => 54,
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
 * Adds an additional HAVING condition to the existing one.
 * The new condition and the existing one will be joined using the `AND` operator.
 * @param string|array|ExpressionInterface $condition the new HAVING condition. Please refer to [[where()]]
 * on how to specify this parameter.
 * @param array $params the parameters (name => value) to be bound to the query.
 * @return $this the query object itself
 * @see having()
 * @see orHaving()
 */',
        'startLine' => 1135,
        'endLine' => 1144,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'currentClassName' => 'yii\\db\\Query',
        'aliasName' => NULL,
      ),
      'orHaving' => 
      array (
        'name' => 'orHaving',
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
            'startLine' => 1156,
            'endLine' => 1156,
            'startColumn' => 30,
            'endColumn' => 39,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'params' => 
          array (
            'name' => 'params',
            'default' => 
            array (
              'code' => '[]',
              'attributes' => 
              array (
                'startLine' => 1156,
                'endLine' => 1156,
                'startTokenPos' => 4025,
                'startFilePos' => 45809,
                'endTokenPos' => 4026,
                'endFilePos' => 45810,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1156,
            'endLine' => 1156,
            'startColumn' => 42,
            'endColumn' => 53,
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
 * Adds an additional HAVING condition to the existing one.
 * The new condition and the existing one will be joined using the `OR` operator.
 * @param string|array|ExpressionInterface $condition the new HAVING condition. Please refer to [[where()]]
 * on how to specify this parameter.
 * @param array $params the parameters (name => value) to be bound to the query.
 * @return $this the query object itself
 * @see having()
 * @see andHaving()
 */',
        'startLine' => 1156,
        'endLine' => 1165,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'currentClassName' => 'yii\\db\\Query',
        'aliasName' => NULL,
      ),
      'filterHaving' => 
      array (
        'name' => 'filterHaving',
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
            'startLine' => 1195,
            'endLine' => 1195,
            'startColumn' => 34,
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
 * Sets the HAVING part of the query but ignores [[isEmpty()|empty operands]].
 *
 * This method is similar to [[having()]]. The main difference is that this method will
 * remove [[isEmpty()|empty query operands]]. As a result, this method is best suited
 * for building query conditions based on filter values entered by users.
 *
 * The following code shows the difference between this method and [[having()]]:
 *
 * ```
 * // HAVING `age`=:age
 * $query->filterHaving([\'name\' => null, \'age\' => 20]);
 * // HAVING `age`=:age
 * $query->having([\'age\' => 20]);
 * // HAVING `name` IS NULL AND `age`=:age
 * $query->having([\'name\' => null, \'age\' => 20]);
 * ```
 *
 * Note that unlike [[having()]], you cannot pass binding parameters to this method.
 *
 * @param array $condition the conditions that should be put in the HAVING part.
 * See [[having()]] on how to specify this parameter.
 * @return $this the query object itself
 * @see having()
 * @see andFilterHaving()
 * @see orFilterHaving()
 * @since 2.0.11
 */',
        'startLine' => 1195,
        'endLine' => 1203,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'currentClassName' => 'yii\\db\\Query',
        'aliasName' => NULL,
      ),
      'andFilterHaving' => 
      array (
        'name' => 'andFilterHaving',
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
            'startLine' => 1220,
            'endLine' => 1220,
            'startColumn' => 37,
            'endColumn' => 52,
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
 * Adds an additional HAVING condition to the existing one but ignores [[isEmpty()|empty operands]].
 * The new condition and the existing one will be joined using the `AND` operator.
 *
 * This method is similar to [[andHaving()]]. The main difference is that this method will
 * remove [[isEmpty()|empty query operands]]. As a result, this method is best suited
 * for building query conditions based on filter values entered by users.
 *
 * @param array $condition the new HAVING condition. Please refer to [[having()]]
 * on how to specify this parameter.
 * @return $this the query object itself
 * @see filterHaving()
 * @see orFilterHaving()
 * @since 2.0.11
 */',
        'startLine' => 1220,
        'endLine' => 1228,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'currentClassName' => 'yii\\db\\Query',
        'aliasName' => NULL,
      ),
      'orFilterHaving' => 
      array (
        'name' => 'orFilterHaving',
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
            'startLine' => 1245,
            'endLine' => 1245,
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
 * Adds an additional HAVING condition to the existing one but ignores [[isEmpty()|empty operands]].
 * The new condition and the existing one will be joined using the `OR` operator.
 *
 * This method is similar to [[orHaving()]]. The main difference is that this method will
 * remove [[isEmpty()|empty query operands]]. As a result, this method is best suited
 * for building query conditions based on filter values entered by users.
 *
 * @param array $condition the new HAVING condition. Please refer to [[having()]]
 * on how to specify this parameter.
 * @return $this the query object itself
 * @see filterHaving()
 * @see andFilterHaving()
 * @since 2.0.11
 */',
        'startLine' => 1245,
        'endLine' => 1253,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'currentClassName' => 'yii\\db\\Query',
        'aliasName' => NULL,
      ),
      'union' => 
      array (
        'name' => 'union',
        'parameters' => 
        array (
          'sql' => 
          array (
            'name' => 'sql',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1261,
            'endLine' => 1261,
            'startColumn' => 27,
            'endColumn' => 30,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'all' => 
          array (
            'name' => 'all',
            'default' => 
            array (
              'code' => 'false',
              'attributes' => 
              array (
                'startLine' => 1261,
                'endLine' => 1261,
                'startTokenPos' => 4282,
                'startFilePos' => 49748,
                'endTokenPos' => 4282,
                'endFilePos' => 49752,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1261,
            'endLine' => 1261,
            'startColumn' => 33,
            'endColumn' => 44,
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
 * Appends a SQL statement using UNION operator.
 * @param string|Query $sql the SQL statement to be appended using UNION
 * @param bool $all TRUE if using UNION ALL and FALSE if using UNION
 * @return $this the query object itself
 */',
        'startLine' => 1261,
        'endLine' => 1265,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'currentClassName' => 'yii\\db\\Query',
        'aliasName' => NULL,
      ),
      'withQuery' => 
      array (
        'name' => 'withQuery',
        'parameters' => 
        array (
          'query' => 
          array (
            'name' => 'query',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1275,
            'endLine' => 1275,
            'startColumn' => 31,
            'endColumn' => 36,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'alias' => 
          array (
            'name' => 'alias',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1275,
            'endLine' => 1275,
            'startColumn' => 39,
            'endColumn' => 44,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
          'recursive' => 
          array (
            'name' => 'recursive',
            'default' => 
            array (
              'code' => 'false',
              'attributes' => 
              array (
                'startLine' => 1275,
                'endLine' => 1275,
                'startTokenPos' => 4336,
                'startFilePos' => 50278,
                'endTokenPos' => 4336,
                'endFilePos' => 50282,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1275,
            'endLine' => 1275,
            'startColumn' => 47,
            'endColumn' => 64,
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
 * Prepends a SQL statement using WITH syntax.
 * @param string|Query $query the SQL statement to be prepended using WITH
 * @param string $alias query alias in WITH construction
 * @param bool $recursive TRUE if using WITH RECURSIVE and FALSE if using WITH
 * @return $this the query object itself
 * @since 2.0.35
 */',
        'startLine' => 1275,
        'endLine' => 1279,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'currentClassName' => 'yii\\db\\Query',
        'aliasName' => NULL,
      ),
      'params' => 
      array (
        'name' => 'params',
        'parameters' => 
        array (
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
            'startLine' => 1288,
            'endLine' => 1288,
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
 * Sets the parameters to be bound to the query.
 * @param array $params list of query parameter values indexed by parameter placeholders.
 * For example, `[\':name\' => \'Dan\', \':age\' => 31]`.
 * @return $this the query object itself
 * @see addParams()
 */',
        'startLine' => 1288,
        'endLine' => 1292,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'currentClassName' => 'yii\\db\\Query',
        'aliasName' => NULL,
      ),
      'addParams' => 
      array (
        'name' => 'addParams',
        'parameters' => 
        array (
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
            'startLine' => 1301,
            'endLine' => 1301,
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
        ),
        'docComment' => '/**
 * Adds additional parameters to be bound to the query.
 * @param array $params list of query parameter values indexed by parameter placeholders.
 * For example, `[\':name\' => \'Dan\', \':age\' => 31]`.
 * @return $this the query object itself
 * @see params()
 */',
        'startLine' => 1301,
        'endLine' => 1318,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'currentClassName' => 'yii\\db\\Query',
        'aliasName' => NULL,
      ),
      'cache' => 
      array (
        'name' => 'cache',
        'parameters' => 
        array (
          'duration' => 
          array (
            'name' => 'duration',
            'default' => 
            array (
              'code' => 'true',
              'attributes' => 
              array (
                'startLine' => 1331,
                'endLine' => 1331,
                'startTokenPos' => 4544,
                'startFilePos' => 52299,
                'endTokenPos' => 4544,
                'endFilePos' => 52302,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1331,
            'endLine' => 1331,
            'startColumn' => 27,
            'endColumn' => 42,
            'parameterIndex' => 0,
            'isOptional' => true,
          ),
          'dependency' => 
          array (
            'name' => 'dependency',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 1331,
                'endLine' => 1331,
                'startTokenPos' => 4551,
                'startFilePos' => 52319,
                'endTokenPos' => 4551,
                'endFilePos' => 52322,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1331,
            'endLine' => 1331,
            'startColumn' => 45,
            'endColumn' => 62,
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
 * Enables query cache for this Query.
 * @param int|true $duration the number of seconds that query results can remain valid in cache.
 * Use 0 to indicate that the cached data will never expire.
 * Use a negative number to indicate that query cache should not be used.
 * Use boolean `true` to indicate that [[Connection::queryCacheDuration]] should be used.
 * Defaults to `true`.
 * @param \\yii\\caching\\Dependency|null $dependency the cache dependency associated with the cached result.
 * @return $this the Query object itself
 * @since 2.0.14
 */',
        'startLine' => 1331,
        'endLine' => 1336,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'currentClassName' => 'yii\\db\\Query',
        'aliasName' => NULL,
      ),
      'noCache' => 
      array (
        'name' => 'noCache',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Disables query cache for this Query.
 * @return $this the Query object itself
 * @since 2.0.14
 */',
        'startLine' => 1343,
        'endLine' => 1347,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'currentClassName' => 'yii\\db\\Query',
        'aliasName' => NULL,
      ),
      'setCommandCache' => 
      array (
        'name' => 'setCommandCache',
        'parameters' => 
        array (
          'command' => 
          array (
            'name' => 'command',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1356,
            'endLine' => 1356,
            'startColumn' => 40,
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
 * Sets $command cache, if this query has enabled caching.
 *
 * @param Command $command
 * @return Command
 * @since 2.0.14
 */',
        'startLine' => 1356,
        'endLine' => 1364,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'currentClassName' => 'yii\\db\\Query',
        'aliasName' => NULL,
      ),
      'create' => 
      array (
        'name' => 'create',
        'parameters' => 
        array (
          'from' => 
          array (
            'name' => 'from',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1372,
            'endLine' => 1372,
            'startColumn' => 35,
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
 * Creates a new Query object and copies its property values from an existing one.
 * The properties being copies are the ones to be used by query builders.
 * @param Query $from the source query object
 * @return Query the new Query object
 */',
        'startLine' => 1372,
        'endLine' => 1391,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'currentClassName' => 'yii\\db\\Query',
        'aliasName' => NULL,
      ),
      '__toString' => 
      array (
        'name' => '__toString',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the SQL representation of Query
 * @return string
 */',
        'startLine' => 1397,
        'endLine' => 1400,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\Query',
        'implementingClassName' => 'yii\\db\\Query',
        'currentClassName' => 'yii\\db\\Query',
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