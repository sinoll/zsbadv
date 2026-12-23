<?php declare(strict_types = 1);

// osfsl-D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2/db/ActiveRecord.php-PHPStan\BetterReflection\Reflection\ReflectionClass-yii\db\ActiveRecord
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-7b914216b608f78d6b038fb0458df55ef7fe8c4bcc06d7be000d926893c0b056-8.3.29-6.70.0.0',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'yii\\db\\ActiveRecord',
        'filename' => 'D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2/db/ActiveRecord.php',
      ),
    ),
    'namespace' => 'yii\\db',
    'name' => 'yii\\db\\ActiveRecord',
    'shortName' => 'ActiveRecord',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => '/**
 * ActiveRecord is the base class for classes representing relational data in terms of objects.
 *
 * Active Record implements the [Active Record design pattern](https://en.wikipedia.org/wiki/Active_record_pattern).
 * The premise behind Active Record is that an individual [[ActiveRecord]] object is associated with a specific
 * row in a database table. The object\'s attributes are mapped to the columns of the corresponding table.
 * Referencing an Active Record attribute is equivalent to accessing the corresponding table column for that record.
 *
 * As an example, say that the `Customer` ActiveRecord class is associated with the `customer` table.
 * This would mean that the class\'s `name` attribute is automatically mapped to the `name` column in `customer` table.
 * Thanks to Active Record, assuming the variable `$customer` is an object of type `Customer`, to get the value of
 * the `name` column for the table row, you can use the expression `$customer->name`.
 * In this example, Active Record is providing an object-oriented interface for accessing data stored in the database.
 * But Active Record provides much more functionality than this.
 *
 * To declare an ActiveRecord class you need to extend [[\\yii\\db\\ActiveRecord]] and
 * implement the `tableName` method:
 *
 * ```
 * <?php
 *
 * class Customer extends \\yii\\db\\ActiveRecord
 * {
 *     public static function tableName()
 *     {
 *         return \'customer\';
 *     }
 * }
 * ```
 *
 * The `tableName` method only has to return the name of the database table associated with the class.
 *
 * > Tip: You may also use the [Gii code generator](guide:start-gii) to generate ActiveRecord classes from your
 * > database tables.
 *
 * Class instances are obtained in one of two ways:
 *
 * * Using the `new` operator to create a new, empty object
 * * Using a method to fetch an existing record (or records) from the database
 *
 * Below is an example showing some typical usage of ActiveRecord:
 *
 * ```
 * $user = new User();
 * $user->name = \'Qiang\';
 * $user->save();  // a new row is inserted into user table
 *
 * // the following will retrieve the user \'CeBe\' from the database
 * $user = User::find()->where([\'name\' => \'CeBe\'])->one();
 *
 * // this will get related records from orders table when relation is defined
 * $orders = $user->orders;
 * ```
 *
 * For more details and usage information on ActiveRecord, see the [guide article on ActiveRecord](guide:db-active-record).
 *
 * @author Qiang Xue <qiang.xue@gmail.com>
 * @author Carsten Brandt <mail@cebe.cc>
 * @since 2.0
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 77,
    'endLine' => 826,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => 'yii\\db\\BaseActiveRecord',
    'implementsClassNames' => 
    array (
    ),
    'traitClassNames' => 
    array (
    ),
    'immediateConstants' => 
    array (
      'OP_INSERT' => 
      array (
        'declaringClassName' => 'yii\\db\\ActiveRecord',
        'implementingClassName' => 'yii\\db\\ActiveRecord',
        'name' => 'OP_INSERT',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '0x1',
          'attributes' => 
          array (
            'startLine' => 82,
            'endLine' => 82,
            'startTokenPos' => 60,
            'startFilePos' => 3220,
            'endTokenPos' => 60,
            'endFilePos' => 3223,
          ),
        ),
        'docComment' => '/**
 * The insert operation. This is mainly used when overriding [[transactions()]] to specify which operations are transactional.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 82,
        'endLine' => 82,
        'startColumn' => 5,
        'endColumn' => 34,
      ),
      'OP_UPDATE' => 
      array (
        'declaringClassName' => 'yii\\db\\ActiveRecord',
        'implementingClassName' => 'yii\\db\\ActiveRecord',
        'name' => 'OP_UPDATE',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '0x2',
          'attributes' => 
          array (
            'startLine' => 86,
            'endLine' => 86,
            'startTokenPos' => 73,
            'startFilePos' => 3406,
            'endTokenPos' => 73,
            'endFilePos' => 3409,
          ),
        ),
        'docComment' => '/**
 * The update operation. This is mainly used when overriding [[transactions()]] to specify which operations are transactional.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 86,
        'endLine' => 86,
        'startColumn' => 5,
        'endColumn' => 34,
      ),
      'OP_DELETE' => 
      array (
        'declaringClassName' => 'yii\\db\\ActiveRecord',
        'implementingClassName' => 'yii\\db\\ActiveRecord',
        'name' => 'OP_DELETE',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '0x4',
          'attributes' => 
          array (
            'startLine' => 90,
            'endLine' => 90,
            'startTokenPos' => 86,
            'startFilePos' => 3592,
            'endTokenPos' => 86,
            'endFilePos' => 3595,
          ),
        ),
        'docComment' => '/**
 * The delete operation. This is mainly used when overriding [[transactions()]] to specify which operations are transactional.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 90,
        'endLine' => 90,
        'startColumn' => 5,
        'endColumn' => 34,
      ),
      'OP_ALL' => 
      array (
        'declaringClassName' => 'yii\\db\\ActiveRecord',
        'implementingClassName' => 'yii\\db\\ActiveRecord',
        'name' => 'OP_ALL',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '0x7',
          'attributes' => 
          array (
            'startLine' => 95,
            'endLine' => 95,
            'startTokenPos' => 99,
            'startFilePos' => 3778,
            'endTokenPos' => 99,
            'endFilePos' => 3781,
          ),
        ),
        'docComment' => '/**
 * All three operations: insert, update, delete.
 * This is a shortcut of the expression: OP_INSERT | OP_UPDATE | OP_DELETE.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 95,
        'endLine' => 95,
        'startColumn' => 5,
        'endColumn' => 31,
      ),
    ),
    'immediateProperties' => 
    array (
    ),
    'immediateMethods' => 
    array (
      'loadDefaultValues' => 
      array (
        'name' => 'loadDefaultValues',
        'parameters' => 
        array (
          'skipIfSet' => 
          array (
            'name' => 'skipIfSet',
            'default' => 
            array (
              'code' => 'true',
              'attributes' => 
              array (
                'startLine' => 111,
                'endLine' => 111,
                'startTokenPos' => 114,
                'startFilePos' => 4369,
                'endTokenPos' => 114,
                'endFilePos' => 4372,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 111,
            'endLine' => 111,
            'startColumn' => 39,
            'endColumn' => 55,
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
 * Loads default values from database table schema.
 *
 * You may call this method to load default values after creating a new instance:
 *
 * ```
 * // class Customer extends \\yii\\db\\ActiveRecord
 * $customer = new Customer();
 * $customer->loadDefaultValues();
 * ```
 *
 * @param bool $skipIfSet whether existing value should be preserved.
 * This will only set defaults for attributes that are `null`.
 * @return $this the model instance itself.
 */',
        'startLine' => 111,
        'endLine' => 124,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\ActiveRecord',
        'implementingClassName' => 'yii\\db\\ActiveRecord',
        'currentClassName' => 'yii\\db\\ActiveRecord',
        'aliasName' => NULL,
      ),
      'getDb' => 
      array (
        'name' => 'getDb',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the database connection used by this AR class.
 * By default, the "db" application component is used as the database connection.
 * You may override this method if you want to use a different database connection.
 * @return Connection the database connection used by this AR class.
 */',
        'startLine' => 132,
        'endLine' => 135,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\ActiveRecord',
        'implementingClassName' => 'yii\\db\\ActiveRecord',
        'currentClassName' => 'yii\\db\\ActiveRecord',
        'aliasName' => NULL,
      ),
      'findBySql' => 
      array (
        'name' => 'findBySql',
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
            'startLine' => 155,
            'endLine' => 155,
            'startColumn' => 38,
            'endColumn' => 41,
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
                'startLine' => 155,
                'endLine' => 155,
                'startTokenPos' => 274,
                'startFilePos' => 6090,
                'endTokenPos' => 275,
                'endFilePos' => 6091,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 155,
            'endLine' => 155,
            'startColumn' => 44,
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
 * Creates an [[ActiveQuery]] instance with a given SQL statement.
 *
 * Note that because the SQL statement is already specified, calling additional
 * query modification methods (such as `where()`, `order()`) on the created [[ActiveQuery]]
 * instance will have no effect. However, calling `with()`, `asArray()` or `indexBy()` is
 * still fine.
 *
 * Below is an example:
 *
 * ```
 * $customers = Customer::findBySql(\'SELECT * FROM customer\')->all();
 * ```
 *
 * @param string $sql the SQL statement to be executed
 * @param array $params parameters to be bound to the SQL statement during execution.
 * @return ActiveQuery<static> the newly created [[ActiveQuery]] instance
 */',
        'startLine' => 155,
        'endLine' => 161,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\ActiveRecord',
        'implementingClassName' => 'yii\\db\\ActiveRecord',
        'currentClassName' => 'yii\\db\\ActiveRecord',
        'aliasName' => NULL,
      ),
      'findByCondition' => 
      array (
        'name' => 'findByCondition',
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
            'startLine' => 171,
            'endLine' => 171,
            'startColumn' => 47,
            'endColumn' => 56,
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
 * Finds ActiveRecord instance(s) by the given condition.
 * This method is internally called by [[findOne()]] and [[findAll()]].
 * @param mixed $condition please refer to [[findOne()]] for the explanation of this parameter
 * @return ActiveQueryInterface the newly created [[ActiveQueryInterface|ActiveQuery]] instance.
 * @throws InvalidConfigException if there is no primary key defined.
 * @internal
 */',
        'startLine' => 171,
        'endLine' => 194,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 18,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\ActiveRecord',
        'implementingClassName' => 'yii\\db\\ActiveRecord',
        'currentClassName' => 'yii\\db\\ActiveRecord',
        'aliasName' => NULL,
      ),
      'filterValidAliases' => 
      array (
        'name' => 'filterValidAliases',
        'parameters' => 
        array (
          'query' => 
          array (
            'name' => 'query',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'yii\\db\\Query',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 205,
            'endLine' => 205,
            'startColumn' => 50,
            'endColumn' => 61,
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
 * Returns table aliases which are not the same as the name of the tables.
 *
 * @param Query $query
 * @return array
 * @throws InvalidConfigException
 * @since 2.0.17
 * @internal
 */',
        'startLine' => 205,
        'endLine' => 214,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 18,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\ActiveRecord',
        'implementingClassName' => 'yii\\db\\ActiveRecord',
        'currentClassName' => 'yii\\db\\ActiveRecord',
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
            'startLine' => 229,
            'endLine' => 229,
            'startColumn' => 47,
            'endColumn' => 62,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'aliases' => 
          array (
            'name' => 'aliases',
            'default' => 
            array (
              'code' => '[]',
              'attributes' => 
              array (
                'startLine' => 229,
                'endLine' => 229,
                'startTokenPos' => 657,
                'startFilePos' => 8958,
                'endTokenPos' => 658,
                'endFilePos' => 8959,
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
            'startLine' => 229,
            'endLine' => 229,
            'startColumn' => 65,
            'endColumn' => 83,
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
 * Filters array condition before it is assiged to a Query filter.
 *
 * This method will ensure that an array condition only filters on existing table columns.
 *
 * @param array $condition condition to filter.
 * @param array $aliases
 * @return array filtered condition.
 * @throws InvalidArgumentException in case array contains unsafe values.
 * @throws InvalidConfigException
 * @since 2.0.15
 * @internal
 */',
        'startLine' => 229,
        'endLine' => 243,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 18,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\ActiveRecord',
        'implementingClassName' => 'yii\\db\\ActiveRecord',
        'currentClassName' => 'yii\\db\\ActiveRecord',
        'aliasName' => NULL,
      ),
      'filterValidColumnNames' => 
      array (
        'name' => 'filterValidColumnNames',
        'parameters' => 
        array (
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
            'startLine' => 255,
            'endLine' => 255,
            'startColumn' => 54,
            'endColumn' => 56,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'aliases' => 
          array (
            'name' => 'aliases',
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
            'startLine' => 255,
            'endLine' => 255,
            'startColumn' => 59,
            'endColumn' => 72,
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
 * Valid column names are table column names or column names prefixed with table name or table alias
 *
 * @param Connection $db
 * @param array $aliases
 * @return array
 * @throws InvalidConfigException
 * @since 2.0.17
 * @internal
 */',
        'startLine' => 255,
        'endLine' => 274,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 18,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\ActiveRecord',
        'implementingClassName' => 'yii\\db\\ActiveRecord',
        'currentClassName' => 'yii\\db\\ActiveRecord',
        'aliasName' => NULL,
      ),
      'refresh' => 
      array (
        'name' => 'refresh',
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
        'startLine' => 279,
        'endLine' => 293,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\ActiveRecord',
        'implementingClassName' => 'yii\\db\\ActiveRecord',
        'currentClassName' => 'yii\\db\\ActiveRecord',
        'aliasName' => NULL,
      ),
      'updateAll' => 
      array (
        'name' => 'updateAll',
        'parameters' => 
        array (
          'attributes' => 
          array (
            'name' => 'attributes',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 326,
            'endLine' => 326,
            'startColumn' => 38,
            'endColumn' => 48,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'condition' => 
          array (
            'name' => 'condition',
            'default' => 
            array (
              'code' => '\'\'',
              'attributes' => 
              array (
                'startLine' => 326,
                'endLine' => 326,
                'startTokenPos' => 1131,
                'startFilePos' => 12829,
                'endTokenPos' => 1131,
                'endFilePos' => 12830,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 326,
            'endLine' => 326,
            'startColumn' => 51,
            'endColumn' => 65,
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
                'startLine' => 326,
                'endLine' => 326,
                'startTokenPos' => 1138,
                'startFilePos' => 12843,
                'endTokenPos' => 1139,
                'endFilePos' => 12844,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 326,
            'endLine' => 326,
            'startColumn' => 68,
            'endColumn' => 79,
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
 * Updates the whole table using the provided attribute values and conditions.
 *
 * For example, to change the status to be 1 for all customers whose status is 2:
 *
 * ```
 * Customer::updateAll([\'status\' => 1], \'status = 2\');
 * ```
 *
 * > Warning: If you do not specify any condition, this method will update **all** rows in the table.
 *
 * Note that this method will not trigger any events. If you need [[EVENT_BEFORE_UPDATE]] or
 * [[EVENT_AFTER_UPDATE]] to be triggered, you need to [[find()|find]] the models first and then
 * call [[update()]] on each of them. For example an equivalent of the example above would be:
 *
 * ```
 * $models = Customer::find()->where(\'status = 2\')->all();
 * foreach ($models as $model) {
 *     $model->status = 1;
 *     $model->update(false); // skipping validation as no user input is involved
 * }
 * ```
 *
 * For a large set of models you might consider using [[ActiveQuery::each()]] to keep memory usage within limits.
 *
 * @param array $attributes attribute values (name-value pairs) to be saved into the table
 * @param string|array $condition the conditions that will be put in the WHERE part of the UPDATE SQL.
 * Please refer to [[Query::where()]] on how to specify this parameter.
 * @param array $params the parameters (name => value) to be bound to the query.
 * @return int the number of rows updated
 */',
        'startLine' => 326,
        'endLine' => 332,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\ActiveRecord',
        'implementingClassName' => 'yii\\db\\ActiveRecord',
        'currentClassName' => 'yii\\db\\ActiveRecord',
        'aliasName' => NULL,
      ),
      'updateAllCounters' => 
      array (
        'name' => 'updateAllCounters',
        'parameters' => 
        array (
          'counters' => 
          array (
            'name' => 'counters',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 353,
            'endLine' => 353,
            'startColumn' => 46,
            'endColumn' => 54,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'condition' => 
          array (
            'name' => 'condition',
            'default' => 
            array (
              'code' => '\'\'',
              'attributes' => 
              array (
                'startLine' => 353,
                'endLine' => 353,
                'startTokenPos' => 1208,
                'startFilePos' => 14023,
                'endTokenPos' => 1208,
                'endFilePos' => 14024,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 353,
            'endLine' => 353,
            'startColumn' => 57,
            'endColumn' => 71,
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
                'startLine' => 353,
                'endLine' => 353,
                'startTokenPos' => 1215,
                'startFilePos' => 14037,
                'endTokenPos' => 1216,
                'endFilePos' => 14038,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 353,
            'endLine' => 353,
            'startColumn' => 74,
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
 * Updates the whole table using the provided counter changes and conditions.
 *
 * For example, to increment all customers\' age by 1,
 *
 * ```
 * Customer::updateAllCounters([\'age\' => 1]);
 * ```
 *
 * Note that this method will not trigger any events.
 *
 * @param array $counters the counters to be updated (attribute name => increment value).
 * Use negative values if you want to decrement the counters.
 * @param string|array $condition the conditions that will be put in the WHERE part of the UPDATE SQL.
 * Please refer to [[Query::where()]] on how to specify this parameter.
 * @param array $params the parameters (name => value) to be bound to the query.
 * Do not name the parameters as `:bp0`, `:bp1`, etc., because they are used internally by this method.
 * @return int the number of rows updated
 */',
        'startLine' => 353,
        'endLine' => 364,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\ActiveRecord',
        'implementingClassName' => 'yii\\db\\ActiveRecord',
        'currentClassName' => 'yii\\db\\ActiveRecord',
        'aliasName' => NULL,
      ),
      'deleteAll' => 
      array (
        'name' => 'deleteAll',
        'parameters' => 
        array (
          'condition' => 
          array (
            'name' => 'condition',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 395,
                'endLine' => 395,
                'startTokenPos' => 1347,
                'startFilePos' => 15755,
                'endTokenPos' => 1347,
                'endFilePos' => 15758,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 395,
            'endLine' => 395,
            'startColumn' => 38,
            'endColumn' => 54,
            'parameterIndex' => 0,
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
                'startLine' => 395,
                'endLine' => 395,
                'startTokenPos' => 1354,
                'startFilePos' => 15771,
                'endTokenPos' => 1355,
                'endFilePos' => 15772,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 395,
            'endLine' => 395,
            'startColumn' => 57,
            'endColumn' => 68,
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
 * Deletes rows in the table using the provided conditions.
 *
 * For example, to delete all customers whose status is 3:
 *
 * ```
 * Customer::deleteAll(\'status = 3\');
 * ```
 *
 * > Warning: If you do not specify any condition, this method will delete **all** rows in the table.
 *
 * Note that this method will not trigger any events. If you need [[EVENT_BEFORE_DELETE]] or
 * [[EVENT_AFTER_DELETE]] to be triggered, you need to [[find()|find]] the models first and then
 * call [[delete()]] on each of them. For example an equivalent of the example above would be:
 *
 * ```
 * $models = Customer::find()->where(\'status = 3\')->all();
 * foreach ($models as $model) {
 *     $model->delete();
 * }
 * ```
 *
 * For a large set of models you might consider using [[ActiveQuery::each()]] to keep memory usage within limits.
 *
 * @param string|array|null $condition the conditions that will be put in the WHERE part of the DELETE SQL.
 * Please refer to [[Query::where()]] on how to specify this parameter.
 * @param array $params the parameters (name => value) to be bound to the query.
 * @return int the number of rows deleted
 */',
        'startLine' => 395,
        'endLine' => 401,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\ActiveRecord',
        'implementingClassName' => 'yii\\db\\ActiveRecord',
        'currentClassName' => 'yii\\db\\ActiveRecord',
        'aliasName' => NULL,
      ),
      'find' => 
      array (
        'name' => 'find',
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
 * @return ActiveQuery<static> the newly created [[ActiveQuery]] instance.
 */',
        'startLine' => 407,
        'endLine' => 410,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\ActiveRecord',
        'implementingClassName' => 'yii\\db\\ActiveRecord',
        'currentClassName' => 'yii\\db\\ActiveRecord',
        'aliasName' => NULL,
      ),
      'tableName' => 
      array (
        'name' => 'tableName',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Declares the name of the database table associated with this AR class.
 * By default this method returns the class name as the table name by calling [[Inflector::camel2id()]]
 * with prefix [[Connection::tablePrefix]]. For example if [[Connection::tablePrefix]] is `tbl_`,
 * `Customer` becomes `tbl_customer`, and `OrderItem` becomes `tbl_order_item`. You may override this method
 * if the table is not named after this convention.
 * @return string the table name
 */',
        'startLine' => 420,
        'endLine' => 423,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\ActiveRecord',
        'implementingClassName' => 'yii\\db\\ActiveRecord',
        'currentClassName' => 'yii\\db\\ActiveRecord',
        'aliasName' => NULL,
      ),
      'getTableSchema' => 
      array (
        'name' => 'getTableSchema',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the schema information of the DB table associated with this AR class.
 * @return TableSchema the schema information of the DB table associated with this AR class.
 * @throws InvalidConfigException if the table for the AR class does not exist.
 */',
        'startLine' => 430,
        'endLine' => 441,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\ActiveRecord',
        'implementingClassName' => 'yii\\db\\ActiveRecord',
        'currentClassName' => 'yii\\db\\ActiveRecord',
        'aliasName' => NULL,
      ),
      'primaryKey' => 
      array (
        'name' => 'primaryKey',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the primary key name(s) for this AR class.
 * The default implementation will return the primary key(s) as declared
 * in the DB table that is associated with this AR class.
 *
 * If the DB table does not declare any primary key, you should override
 * this method to return the attributes that you want to use as primary keys
 * for this AR class.
 *
 * Note that an array should be returned even for a table with single primary key.
 *
 * @return string[] the primary keys of the associated database table.
 */',
        'startLine' => 456,
        'endLine' => 459,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\ActiveRecord',
        'implementingClassName' => 'yii\\db\\ActiveRecord',
        'currentClassName' => 'yii\\db\\ActiveRecord',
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
 * Returns the list of all attribute names of the model.
 * The default implementation will return all column names of the table associated with this AR class.
 * @return array list of attribute names.
 */',
        'startLine' => 466,
        'endLine' => 469,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\ActiveRecord',
        'implementingClassName' => 'yii\\db\\ActiveRecord',
        'currentClassName' => 'yii\\db\\ActiveRecord',
        'aliasName' => NULL,
      ),
      'transactions' => 
      array (
        'name' => 'transactions',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Declares which DB operations should be performed within a transaction in different scenarios.
 * The supported DB operations are: [[OP_INSERT]], [[OP_UPDATE]] and [[OP_DELETE]],
 * which correspond to the [[insert()]], [[update()]] and [[delete()]] methods, respectively.
 * By default, these methods are NOT enclosed in a DB transaction.
 *
 * In some scenarios, to ensure data consistency, you may want to enclose some or all of them
 * in transactions. You can do so by overriding this method and returning the operations
 * that need to be transactional. For example,
 *
 * ```
 * return [
 *     \'admin\' => self::OP_INSERT,
 *     \'api\' => self::OP_INSERT | self::OP_UPDATE | self::OP_DELETE,
 *     // the above is equivalent to the following:
 *     // \'api\' => self::OP_ALL,
 *
 * ];
 * ```
 *
 * The above declaration specifies that in the "admin" scenario, the insert operation ([[insert()]])
 * should be done in a transaction; and in the "api" scenario, all the operations should be done
 * in a transaction.
 *
 * @return array the declarations of transactional operations. The array keys are scenarios names,
 * and the array values are the corresponding transaction operations.
 */',
        'startLine' => 498,
        'endLine' => 501,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\ActiveRecord',
        'implementingClassName' => 'yii\\db\\ActiveRecord',
        'currentClassName' => 'yii\\db\\ActiveRecord',
        'aliasName' => NULL,
      ),
      'populateRecord' => 
      array (
        'name' => 'populateRecord',
        'parameters' => 
        array (
          'record' => 
          array (
            'name' => 'record',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 506,
            'endLine' => 506,
            'startColumn' => 43,
            'endColumn' => 49,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'row' => 
          array (
            'name' => 'row',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 506,
            'endLine' => 506,
            'startColumn' => 52,
            'endColumn' => 55,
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
 * {@inheritdoc}
 */',
        'startLine' => 506,
        'endLine' => 515,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\ActiveRecord',
        'implementingClassName' => 'yii\\db\\ActiveRecord',
        'currentClassName' => 'yii\\db\\ActiveRecord',
        'aliasName' => NULL,
      ),
      'insert' => 
      array (
        'name' => 'insert',
        'parameters' => 
        array (
          'runValidation' => 
          array (
            'name' => 'runValidation',
            'default' => 
            array (
              'code' => 'true',
              'attributes' => 
              array (
                'startLine' => 557,
                'endLine' => 557,
                'startTokenPos' => 1746,
                'startFilePos' => 22470,
                'endTokenPos' => 1746,
                'endFilePos' => 22473,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 557,
            'endLine' => 557,
            'startColumn' => 28,
            'endColumn' => 48,
            'parameterIndex' => 0,
            'isOptional' => true,
          ),
          'attributes' => 
          array (
            'name' => 'attributes',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 557,
                'endLine' => 557,
                'startTokenPos' => 1753,
                'startFilePos' => 22490,
                'endTokenPos' => 1753,
                'endFilePos' => 22493,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 557,
            'endLine' => 557,
            'startColumn' => 51,
            'endColumn' => 68,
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
 * Inserts a row into the associated database table using the attribute values of this record.
 *
 * This method performs the following steps in order:
 *
 * 1. call [[beforeValidate()]] when `$runValidation` is `true`. If [[beforeValidate()]]
 *    returns `false`, the rest of the steps will be skipped;
 * 2. call [[afterValidate()]] when `$runValidation` is `true`. If validation
 *    failed, the rest of the steps will be skipped;
 * 3. call [[beforeSave()]]. If [[beforeSave()]] returns `false`,
 *    the rest of the steps will be skipped;
 * 4. insert the record into database. If this fails, it will skip the rest of the steps;
 * 5. call [[afterSave()]];
 *
 * In the above step 1, 2, 3 and 5, events [[EVENT_BEFORE_VALIDATE]],
 * [[EVENT_AFTER_VALIDATE]], [[EVENT_BEFORE_INSERT]], and [[EVENT_AFTER_INSERT]]
 * will be raised by the corresponding methods.
 *
 * Only the [[dirtyAttributes|changed attribute values]] will be inserted into database.
 *
 * If the table\'s primary key is auto-incremental and is `null` during insertion,
 * it will be populated with the actual value after insertion.
 *
 * For example, to insert a customer record:
 *
 * ```
 * $customer = new Customer;
 * $customer->name = $name;
 * $customer->email = $email;
 * $customer->insert();
 * ```
 *
 * @param bool $runValidation whether to perform validation (calling [[validate()]])
 * before saving the record. Defaults to `true`. If the validation fails, the record
 * will not be saved to the database and this method will return `false`.
 * @param array|null $attributes list of attributes that need to be saved. Defaults to `null`,
 * meaning all attributes that are loaded from DB will be saved.
 * @return bool whether the attributes are valid and the record is inserted successfully.
 * @throws \\Throwable in case insert failed.
 */',
        'startLine' => 557,
        'endLine' => 585,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\ActiveRecord',
        'implementingClassName' => 'yii\\db\\ActiveRecord',
        'currentClassName' => 'yii\\db\\ActiveRecord',
        'aliasName' => NULL,
      ),
      'hasMany' => 
      array (
        'name' => 'hasMany',
        'parameters' => 
        array (
          'class' => 
          array (
            'name' => 'class',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 595,
            'endLine' => 595,
            'startColumn' => 29,
            'endColumn' => 34,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'link' => 
          array (
            'name' => 'link',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 595,
            'endLine' => 595,
            'startColumn' => 37,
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
 * {@inheritdoc}
 *
 * @template T of self
 *
 * @param class-string<T> $class the class name of the related record.
 * @return ActiveQuery<T> the relational query object.
 */',
        'startLine' => 595,
        'endLine' => 598,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\ActiveRecord',
        'implementingClassName' => 'yii\\db\\ActiveRecord',
        'currentClassName' => 'yii\\db\\ActiveRecord',
        'aliasName' => NULL,
      ),
      'hasOne' => 
      array (
        'name' => 'hasOne',
        'parameters' => 
        array (
          'class' => 
          array (
            'name' => 'class',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 610,
            'endLine' => 610,
            'startColumn' => 28,
            'endColumn' => 33,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'link' => 
          array (
            'name' => 'link',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 610,
            'endLine' => 610,
            'startColumn' => 36,
            'endColumn' => 40,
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
 * {@inheritdoc}
 *
 * @return ActiveQuery
 *
 * @template T of self
 *
 * @param class-string<T> $class the class name of the related record.
 * @return ActiveQuery<T> the relational query object.
 */',
        'startLine' => 610,
        'endLine' => 613,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\ActiveRecord',
        'implementingClassName' => 'yii\\db\\ActiveRecord',
        'currentClassName' => 'yii\\db\\ActiveRecord',
        'aliasName' => NULL,
      ),
      'insertInternal' => 
      array (
        'name' => 'insertInternal',
        'parameters' => 
        array (
          'attributes' => 
          array (
            'name' => 'attributes',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 621,
                'endLine' => 621,
                'startTokenPos' => 2018,
                'startFilePos' => 24425,
                'endTokenPos' => 2018,
                'endFilePos' => 24428,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 621,
            'endLine' => 621,
            'startColumn' => 39,
            'endColumn' => 56,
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
 * Inserts an ActiveRecord into DB without considering transaction.
 * @param array|null $attributes list of attributes that need to be saved. Defaults to `null`,
 * meaning all attributes that are loaded from DB will be saved.
 * @return bool whether the record is inserted successfully.
 */',
        'startLine' => 621,
        'endLine' => 641,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\ActiveRecord',
        'implementingClassName' => 'yii\\db\\ActiveRecord',
        'currentClassName' => 'yii\\db\\ActiveRecord',
        'aliasName' => NULL,
      ),
      'update' => 
      array (
        'name' => 'update',
        'parameters' => 
        array (
          'runValidation' => 
          array (
            'name' => 'runValidation',
            'default' => 
            array (
              'code' => 'true',
              'attributes' => 
              array (
                'startLine' => 695,
                'endLine' => 695,
                'startTokenPos' => 2213,
                'startFilePos' => 27649,
                'endTokenPos' => 2213,
                'endFilePos' => 27652,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 695,
            'endLine' => 695,
            'startColumn' => 28,
            'endColumn' => 48,
            'parameterIndex' => 0,
            'isOptional' => true,
          ),
          'attributeNames' => 
          array (
            'name' => 'attributeNames',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 695,
                'endLine' => 695,
                'startTokenPos' => 2220,
                'startFilePos' => 27673,
                'endTokenPos' => 2220,
                'endFilePos' => 27676,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 695,
            'endLine' => 695,
            'startColumn' => 51,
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
 * Saves the changes to this active record into the associated database table.
 *
 * This method performs the following steps in order:
 *
 * 1. call [[beforeValidate()]] when `$runValidation` is `true`. If [[beforeValidate()]]
 *    returns `false`, the rest of the steps will be skipped;
 * 2. call [[afterValidate()]] when `$runValidation` is `true`. If validation
 *    failed, the rest of the steps will be skipped;
 * 3. call [[beforeSave()]]. If [[beforeSave()]] returns `false`,
 *    the rest of the steps will be skipped;
 * 4. save the record into database. If this fails, it will skip the rest of the steps;
 * 5. call [[afterSave()]];
 *
 * In the above step 1, 2, 3 and 5, events [[EVENT_BEFORE_VALIDATE]],
 * [[EVENT_AFTER_VALIDATE]], [[EVENT_BEFORE_UPDATE]], and [[EVENT_AFTER_UPDATE]]
 * will be raised by the corresponding methods.
 *
 * Only the [[dirtyAttributes|changed attribute values]] will be saved into database.
 *
 * For example, to update a customer record:
 *
 * ```
 * $customer = Customer::findOne($id);
 * $customer->name = $name;
 * $customer->email = $email;
 * $customer->update();
 * ```
 *
 * Note that it is possible the update does not affect any row in the table.
 * In this case, this method will return 0. For this reason, you should use the following
 * code to check if update() is successful or not:
 *
 * ```
 * if ($customer->update() !== false) {
 *     // update successful
 * } else {
 *     // update failed
 * }
 * ```
 *
 * @param bool $runValidation whether to perform validation (calling [[validate()]])
 * before saving the record. Defaults to `true`. If the validation fails, the record
 * will not be saved to the database and this method will return `false`.
 * @param array|null $attributeNames list of attributes that need to be saved. Defaults to `null`,
 * meaning all attributes that are loaded from DB will be saved.
 * @return int|false the number of rows affected, or false if validation fails
 * or [[beforeSave()]] stops the updating process.
 * @throws StaleObjectException if [[optimisticLock|optimistic locking]] is enabled and the data
 * being updated is outdated.
 * @throws \\Throwable in case update failed.
 */',
        'startLine' => 695,
        'endLine' => 723,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\ActiveRecord',
        'implementingClassName' => 'yii\\db\\ActiveRecord',
        'currentClassName' => 'yii\\db\\ActiveRecord',
        'aliasName' => NULL,
      ),
      'delete' => 
      array (
        'name' => 'delete',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Deletes the table row corresponding to this active record.
 *
 * This method performs the following steps in order:
 *
 * 1. call [[beforeDelete()]]. If the method returns `false`, it will skip the
 *    rest of the steps;
 * 2. delete the record from the database;
 * 3. call [[afterDelete()]].
 *
 * In the above step 1 and 3, events named [[EVENT_BEFORE_DELETE]] and [[EVENT_AFTER_DELETE]]
 * will be raised by the corresponding methods.
 *
 * @return int|false the number of rows deleted, or `false` if the deletion is unsuccessful for some reason.
 * Note that it is possible the number of rows deleted is 0, even though the deletion execution is successful.
 * @throws StaleObjectException if [[optimisticLock|optimistic locking]] is enabled and the data
 * being deleted is outdated.
 * @throws \\Throwable in case delete failed.
 */',
        'startLine' => 744,
        'endLine' => 767,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\ActiveRecord',
        'implementingClassName' => 'yii\\db\\ActiveRecord',
        'currentClassName' => 'yii\\db\\ActiveRecord',
        'aliasName' => NULL,
      ),
      'deleteInternal' => 
      array (
        'name' => 'deleteInternal',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Deletes an ActiveRecord without considering transaction.
 * @return int|false the number of rows deleted, or `false` if the deletion is unsuccessful for some reason.
 * Note that it is possible the number of rows deleted is 0, even though the deletion execution is successful.
 * @throws StaleObjectException
 */',
        'startLine' => 775,
        'endLine' => 796,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\ActiveRecord',
        'implementingClassName' => 'yii\\db\\ActiveRecord',
        'currentClassName' => 'yii\\db\\ActiveRecord',
        'aliasName' => NULL,
      ),
      'equals' => 
      array (
        'name' => 'equals',
        'parameters' => 
        array (
          'record' => 
          array (
            'name' => 'record',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 805,
            'endLine' => 805,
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
 * Returns a value indicating whether the given active record is the same as the current one.
 * The comparison is made by comparing the table names and the primary key values of the two active records.
 * If one of the records [[isNewRecord|is new]] they are also considered not equal.
 * @param ActiveRecord $record record to compare to
 * @return bool whether the two active records refer to the same row in the same database table.
 */',
        'startLine' => 805,
        'endLine' => 812,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\ActiveRecord',
        'implementingClassName' => 'yii\\db\\ActiveRecord',
        'currentClassName' => 'yii\\db\\ActiveRecord',
        'aliasName' => NULL,
      ),
      'isTransactional' => 
      array (
        'name' => 'isTransactional',
        'parameters' => 
        array (
          'operation' => 
          array (
            'name' => 'operation',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 819,
            'endLine' => 819,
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
 * Returns a value indicating whether the specified operation is transactional in the current [[$scenario]].
 * @param int $operation the operation to check. Possible values are [[OP_INSERT]], [[OP_UPDATE]] and [[OP_DELETE]].
 * @return bool whether the specified operation is transactional in the current [[scenario]].
 */',
        'startLine' => 819,
        'endLine' => 825,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\ActiveRecord',
        'implementingClassName' => 'yii\\db\\ActiveRecord',
        'currentClassName' => 'yii\\db\\ActiveRecord',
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