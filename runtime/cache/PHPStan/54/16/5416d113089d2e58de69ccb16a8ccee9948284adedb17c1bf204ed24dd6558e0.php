<?php declare(strict_types = 1);

// osfsl-D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2/db/BaseActiveRecord.php-PHPStan\BetterReflection\Reflection\ReflectionClass-yii\db\BaseActiveRecord
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-1e2daf3eca27646bacf2efbbb2071feb4755906c5dd038c060382d91bfe9439c-8.3.29-6.70.0.0',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'yii\\db\\BaseActiveRecord',
        'filename' => 'D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2/db/BaseActiveRecord.php',
      ),
    ),
    'namespace' => 'yii\\db',
    'name' => 'yii\\db\\BaseActiveRecord',
    'shortName' => 'BaseActiveRecord',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 64,
    'docComment' => '/**
 * ActiveRecord is the base class for classes representing relational data in terms of objects.
 *
 * See [[\\yii\\db\\ActiveRecord]] for a concrete implementation.
 *
 * @property-read array $dirtyAttributes The changed attribute values (name-value pairs).
 * @property bool $isNewRecord Whether the record is new and should be inserted when calling [[save()]].
 * @property array $oldAttributes The old attribute values (name-value pairs). Note that the type of this
 * property differs in getter and setter. See [[getOldAttributes()]] and [[setOldAttributes()]] for details.
 * @property-read mixed $oldPrimaryKey The old primary key value. An array (column name => column value) is
 * returned if the primary key is composite or `$asArray` is `true`. A string is returned otherwise (null will be
 * returned if the key value is null).
 * @property-read mixed $primaryKey The primary key value. An array (column name => column value) is returned
 * if the primary key is composite or `$asArray` is `true`. A string is returned otherwise (null will be returned
 * if the key value is null).
 * @property-read array $relatedRecords An array of related records indexed by relation names.
 *
 * @author Qiang Xue <qiang.xue@gmail.com>
 * @author Carsten Brandt <mail@cebe.cc>
 * @since 2.0
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 42,
    'endLine' => 1858,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => 'yii\\base\\Model',
    'implementsClassNames' => 
    array (
      0 => 'yii\\db\\ActiveRecordInterface',
    ),
    'traitClassNames' => 
    array (
    ),
    'immediateConstants' => 
    array (
      'EVENT_INIT' => 
      array (
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'name' => 'EVENT_INIT',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '\'init\'',
          'attributes' => 
          array (
            'startLine' => 47,
            'endLine' => 47,
            'startTokenPos' => 86,
            'startFilePos' => 2038,
            'endTokenPos' => 86,
            'endFilePos' => 2043,
          ),
        ),
        'docComment' => '/**
 * @event Event an event that is triggered when the record is initialized via [[init()]].
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 47,
        'endLine' => 47,
        'startColumn' => 5,
        'endColumn' => 37,
      ),
      'EVENT_AFTER_FIND' => 
      array (
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'name' => 'EVENT_AFTER_FIND',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '\'afterFind\'',
          'attributes' => 
          array (
            'startLine' => 51,
            'endLine' => 51,
            'startTokenPos' => 99,
            'startFilePos' => 2210,
            'endTokenPos' => 99,
            'endFilePos' => 2220,
          ),
        ),
        'docComment' => '/**
 * @event Event an event that is triggered after the record is created and populated with query result.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 51,
        'endLine' => 51,
        'startColumn' => 5,
        'endColumn' => 48,
      ),
      'EVENT_BEFORE_INSERT' => 
      array (
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'name' => 'EVENT_BEFORE_INSERT',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '\'beforeInsert\'',
          'attributes' => 
          array (
            'startLine' => 56,
            'endLine' => 56,
            'startTokenPos' => 112,
            'startFilePos' => 2442,
            'endTokenPos' => 112,
            'endFilePos' => 2455,
          ),
        ),
        'docComment' => '/**
 * @event ModelEvent an event that is triggered before inserting a record.
 * You may set [[ModelEvent::isValid]] to be `false` to stop the insertion.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 56,
        'endLine' => 56,
        'startColumn' => 5,
        'endColumn' => 54,
      ),
      'EVENT_AFTER_INSERT' => 
      array (
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'name' => 'EVENT_AFTER_INSERT',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '\'afterInsert\'',
          'attributes' => 
          array (
            'startLine' => 60,
            'endLine' => 60,
            'startTokenPos' => 125,
            'startFilePos' => 2600,
            'endTokenPos' => 125,
            'endFilePos' => 2612,
          ),
        ),
        'docComment' => '/**
 * @event AfterSaveEvent an event that is triggered after a record is inserted.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 60,
        'endLine' => 60,
        'startColumn' => 5,
        'endColumn' => 52,
      ),
      'EVENT_BEFORE_UPDATE' => 
      array (
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'name' => 'EVENT_BEFORE_UPDATE',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '\'beforeUpdate\'',
          'attributes' => 
          array (
            'startLine' => 65,
            'endLine' => 65,
            'startTokenPos' => 138,
            'startFilePos' => 2830,
            'endTokenPos' => 138,
            'endFilePos' => 2843,
          ),
        ),
        'docComment' => '/**
 * @event ModelEvent an event that is triggered before updating a record.
 * You may set [[ModelEvent::isValid]] to be `false` to stop the update.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 65,
        'endLine' => 65,
        'startColumn' => 5,
        'endColumn' => 54,
      ),
      'EVENT_AFTER_UPDATE' => 
      array (
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'name' => 'EVENT_AFTER_UPDATE',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '\'afterUpdate\'',
          'attributes' => 
          array (
            'startLine' => 69,
            'endLine' => 69,
            'startTokenPos' => 151,
            'startFilePos' => 2987,
            'endTokenPos' => 151,
            'endFilePos' => 2999,
          ),
        ),
        'docComment' => '/**
 * @event AfterSaveEvent an event that is triggered after a record is updated.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 69,
        'endLine' => 69,
        'startColumn' => 5,
        'endColumn' => 52,
      ),
      'EVENT_BEFORE_DELETE' => 
      array (
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'name' => 'EVENT_BEFORE_DELETE',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '\'beforeDelete\'',
          'attributes' => 
          array (
            'startLine' => 74,
            'endLine' => 74,
            'startTokenPos' => 164,
            'startFilePos' => 3219,
            'endTokenPos' => 164,
            'endFilePos' => 3232,
          ),
        ),
        'docComment' => '/**
 * @event ModelEvent an event that is triggered before deleting a record.
 * You may set [[ModelEvent::isValid]] to be `false` to stop the deletion.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 74,
        'endLine' => 74,
        'startColumn' => 5,
        'endColumn' => 54,
      ),
      'EVENT_AFTER_DELETE' => 
      array (
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'name' => 'EVENT_AFTER_DELETE',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '\'afterDelete\'',
          'attributes' => 
          array (
            'startLine' => 78,
            'endLine' => 78,
            'startTokenPos' => 177,
            'startFilePos' => 3367,
            'endTokenPos' => 177,
            'endFilePos' => 3379,
          ),
        ),
        'docComment' => '/**
 * @event Event an event that is triggered after a record is deleted.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 78,
        'endLine' => 78,
        'startColumn' => 5,
        'endColumn' => 52,
      ),
      'EVENT_AFTER_REFRESH' => 
      array (
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'name' => 'EVENT_AFTER_REFRESH',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '\'afterRefresh\'',
          'attributes' => 
          array (
            'startLine' => 83,
            'endLine' => 83,
            'startTokenPos' => 190,
            'startFilePos' => 3538,
            'endTokenPos' => 190,
            'endFilePos' => 3551,
          ),
        ),
        'docComment' => '/**
 * @event Event an event that is triggered after a record is refreshed.
 * @since 2.0.8
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 83,
        'endLine' => 83,
        'startColumn' => 5,
        'endColumn' => 54,
      ),
    ),
    'immediateProperties' => 
    array (
      '_attributes' => 
      array (
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'name' => '_attributes',
        'modifiers' => 4,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[]',
          'attributes' => 
          array (
            'startLine' => 87,
            'endLine' => 87,
            'startTokenPos' => 201,
            'startFilePos' => 3663,
            'endTokenPos' => 202,
            'endFilePos' => 3664,
          ),
        ),
        'docComment' => '/**
 * @var array attribute values indexed by attribute names
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 87,
        'endLine' => 87,
        'startColumn' => 5,
        'endColumn' => 30,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      '_oldAttributes' => 
      array (
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'name' => '_oldAttributes',
        'modifiers' => 4,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var array|null old attribute values indexed by attribute names.
 * This is `null` if the record [[isNewRecord|is new]].
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 92,
        'endLine' => 92,
        'startColumn' => 5,
        'endColumn' => 28,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      '_related' => 
      array (
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'name' => '_related',
        'modifiers' => 4,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[]',
          'attributes' => 
          array (
            'startLine' => 96,
            'endLine' => 96,
            'startTokenPos' => 220,
            'startFilePos' => 3956,
            'endTokenPos' => 221,
            'endFilePos' => 3957,
          ),
        ),
        'docComment' => '/**
 * @var array related models indexed by the relation names
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 96,
        'endLine' => 96,
        'startColumn' => 5,
        'endColumn' => 27,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      '_relationsDependencies' => 
      array (
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'name' => '_relationsDependencies',
        'modifiers' => 4,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[]',
          'attributes' => 
          array (
            'startLine' => 100,
            'endLine' => 100,
            'startTokenPos' => 232,
            'startFilePos' => 4084,
            'endTokenPos' => 233,
            'endFilePos' => 4085,
          ),
        ),
        'docComment' => '/**
 * @var array relation names indexed by their link attributes
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 100,
        'endLine' => 100,
        'startColumn' => 5,
        'endColumn' => 41,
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
      'findOne' => 
      array (
        'name' => 'findOne',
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
            'startLine' => 107,
            'endLine' => 107,
            'startColumn' => 36,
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
 * {@inheritdoc}
 * @return static|null ActiveRecord instance matching the condition, or `null` if nothing matches.
 */',
        'startLine' => 107,
        'endLine' => 110,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
        'aliasName' => NULL,
      ),
      'findAll' => 
      array (
        'name' => 'findAll',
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
            'startLine' => 116,
            'endLine' => 116,
            'startColumn' => 36,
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
 * {@inheritdoc}
 * @return static[] an array of ActiveRecord instances, or an empty array if nothing matches.
 */',
        'startLine' => 116,
        'endLine' => 119,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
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
            'startLine' => 129,
            'endLine' => 129,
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
 * @throws InvalidConfigException if there is no primary key defined
 * @internal
 */',
        'startLine' => 129,
        'endLine' => 145,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 18,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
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
            'startLine' => 162,
            'endLine' => 162,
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
                'startLine' => 162,
                'endLine' => 162,
                'startTokenPos' => 465,
                'startFilePos' => 6609,
                'endTokenPos' => 465,
                'endFilePos' => 6610,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 162,
            'endLine' => 162,
            'startColumn' => 51,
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
 * Updates the whole table using the provided attribute values and conditions.
 *
 * For example, to change the status to be 1 for all customers whose status is 2:
 *
 * ```
 * Customer::updateAll([\'status\' => 1], \'status = 2\');
 * ```
 *
 * @param array $attributes attribute values (name-value pairs) to be saved into the table
 * @param string|array $condition the conditions that will be put in the WHERE part of the UPDATE SQL.
 * Please refer to [[Query::where()]] on how to specify this parameter.
 * @return int the number of rows updated
 * @throws NotSupportedException if not overridden
 */',
        'startLine' => 162,
        'endLine' => 165,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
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
            'startLine' => 183,
            'endLine' => 183,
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
                'startLine' => 183,
                'endLine' => 183,
                'startTokenPos' => 503,
                'startFilePos' => 7484,
                'endTokenPos' => 503,
                'endFilePos' => 7485,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 183,
            'endLine' => 183,
            'startColumn' => 57,
            'endColumn' => 71,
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
 * Updates the whole table using the provided counter changes and conditions.
 *
 * For example, to increment all customers\' age by 1,
 *
 * ```
 * Customer::updateAllCounters([\'age\' => 1]);
 * ```
 *
 * @param array $counters the counters to be updated (attribute name => increment value).
 * Use negative values if you want to decrement the counters.
 * @param string|array $condition the conditions that will be put in the WHERE part of the UPDATE SQL.
 * Please refer to [[Query::where()]] on how to specify this parameter.
 * @return int the number of rows updated
 * @throws NotSupportedException if not overrided
 */',
        'startLine' => 183,
        'endLine' => 186,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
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
                'startLine' => 203,
                'endLine' => 203,
                'startTokenPos' => 538,
                'startFilePos' => 8265,
                'endTokenPos' => 538,
                'endFilePos' => 8268,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 203,
            'endLine' => 203,
            'startColumn' => 38,
            'endColumn' => 54,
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
 * Deletes rows in the table using the provided conditions.
 * WARNING: If you do not specify any condition, this method will delete ALL rows in the table.
 *
 * For example, to delete all customers whose status is 3:
 *
 * ```
 * Customer::deleteAll(\'status = 3\');
 * ```
 *
 * @param string|array|null $condition the conditions that will be put in the WHERE part of the DELETE SQL.
 * Please refer to [[Query::where()]] on how to specify this parameter.
 * @return int the number of rows deleted
 * @throws NotSupportedException if not overridden.
 */',
        'startLine' => 203,
        'endLine' => 206,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
        'aliasName' => NULL,
      ),
      'optimisticLock' => 
      array (
        'name' => 'optimisticLock',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the name of the column that stores the lock version for implementing optimistic locking.
 *
 * Optimistic locking allows multiple users to access the same record for edits and avoids
 * potential conflicts. In case when a user attempts to save the record upon some staled data
 * (because another user has modified the data), a [[StaleObjectException]] exception will be thrown,
 * and the update or deletion is skipped.
 *
 * Optimistic locking is only supported by [[update()]] and [[delete()]].
 *
 * To use Optimistic locking:
 *
 * 1. Create a column to store the version number of each row. The column type should be `BIGINT DEFAULT 0`.
 *    Override this method to return the name of this column.
 * 2. Ensure the version value is submitted and loaded to your model before any update or delete.
 *    Or add [[\\yii\\behaviors\\OptimisticLockBehavior|OptimisticLockBehavior]] to your model
 *    class in order to automate the process.
 * 3. In the Web form that collects the user input, add a hidden field that stores
 *    the lock version of the record being updated.
 * 4. In the controller action that does the data updating, try to catch the [[StaleObjectException]]
 *    and implement necessary business logic (e.g. merging the changes, prompting stated data)
 *    to resolve the conflict.
 *
 * @return string|null the column name that stores the lock version of a table row.
 * If `null` is returned (default implemented), optimistic locking will not be supported.
 */',
        'startLine' => 234,
        'endLine' => 237,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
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
            'startLine' => 242,
            'endLine' => 242,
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
                'startLine' => 242,
                'endLine' => 242,
                'startTokenPos' => 593,
                'startFilePos' => 10166,
                'endTokenPos' => 593,
                'endFilePos' => 10169,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 242,
            'endLine' => 242,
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
                'startLine' => 242,
                'endLine' => 242,
                'startTokenPos' => 600,
                'startFilePos' => 10190,
                'endTokenPos' => 600,
                'endFilePos' => 10193,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 242,
            'endLine' => 242,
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
 * {@inheritdoc}
 */',
        'startLine' => 242,
        'endLine' => 254,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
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
            'startLine' => 259,
            'endLine' => 259,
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
                'startLine' => 259,
                'endLine' => 259,
                'startTokenPos' => 683,
                'startFilePos' => 10672,
                'endTokenPos' => 683,
                'endFilePos' => 10675,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 259,
            'endLine' => 259,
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
                'startLine' => 259,
                'endLine' => 259,
                'startTokenPos' => 690,
                'startFilePos' => 10696,
                'endTokenPos' => 690,
                'endFilePos' => 10699,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 259,
            'endLine' => 259,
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
 * {@inheritdoc}
 */',
        'startLine' => 259,
        'endLine' => 271,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
        'aliasName' => NULL,
      ),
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
            'startLine' => 282,
            'endLine' => 282,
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
 * PHP getter magic method.
 * This method is overridden so that attributes and related objects can be accessed like properties.
 *
 * @param string $name property name
 * @throws InvalidArgumentException if relation name is wrong
 * @return mixed property value
 * @see getAttribute()
 */',
        'startLine' => 282,
        'endLine' => 302,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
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
            'startLine' => 310,
            'endLine' => 310,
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
            'startLine' => 310,
            'endLine' => 310,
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
 * PHP setter magic method.
 * This method is overridden so that AR attributes can be accessed like properties.
 * @param string $name property name
 * @param mixed $value property value
 */',
        'startLine' => 310,
        'endLine' => 323,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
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
            'startLine' => 331,
            'endLine' => 331,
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
 * Checks if a property value is null.
 * This method overrides the parent implementation by checking if the named attribute is `null` or not.
 * @param string $name the property name or the event name
 * @return bool whether the property value is null
 */',
        'startLine' => 331,
        'endLine' => 340,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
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
            'startLine' => 348,
            'endLine' => 348,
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
 * This method overrides the parent implementation by clearing
 * the specified attribute value.
 * @param string $name the property name or the event name
 */',
        'startLine' => 348,
        'endLine' => 360,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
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
            'startLine' => 392,
            'endLine' => 392,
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
            'startLine' => 392,
            'endLine' => 392,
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
 * Declares a `has-one` relation.
 * The declaration is returned in terms of a relational [[ActiveQuery]] instance
 * through which the related record can be queried and retrieved back.
 *
 * A `has-one` relation means that there is at most one related record matching
 * the criteria set by this relation, e.g., a customer has one country.
 *
 * For example, to declare the `country` relation for `Customer` class, we can write
 * the following code in the `Customer` class:
 *
 * ```
 * public function getCountry()
 * {
 *     return $this->hasOne(Country::class, [\'id\' => \'country_id\']);
 * }
 * ```
 *
 * Note that in the above, the \'id\' key in the `$link` parameter refers to an attribute name
 * in the related class `Country`, while the \'country_id\' value refers to an attribute name
 * in the current AR class.
 *
 * Call methods declared in [[ActiveQuery]] to further customize the relation.
 *
 * @param class-string $class the class name of the related record
 * @param array<string, string> $link the primary-foreign key constraint. The keys of the array refer to
 * the attributes of the record associated with the `$class` model, while the values of the
 * array refer to the corresponding attributes in **this** AR class.
 * @return ActiveQueryInterface the relational query object.
 */',
        'startLine' => 392,
        'endLine' => 395,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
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
            'startLine' => 427,
            'endLine' => 427,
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
            'startLine' => 427,
            'endLine' => 427,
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
 * Declares a `has-many` relation.
 * The declaration is returned in terms of a relational [[ActiveQuery]] instance
 * through which the related record can be queried and retrieved back.
 *
 * A `has-many` relation means that there are multiple related records matching
 * the criteria set by this relation, e.g., a customer has many orders.
 *
 * For example, to declare the `orders` relation for `Customer` class, we can write
 * the following code in the `Customer` class:
 *
 * ```
 * public function getOrders()
 * {
 *     return $this->hasMany(Order::class, [\'customer_id\' => \'id\']);
 * }
 * ```
 *
 * Note that in the above, the \'customer_id\' key in the `$link` parameter refers to
 * an attribute name in the related class `Order`, while the \'id\' value refers to
 * an attribute name in the current AR class.
 *
 * Call methods declared in [[ActiveQuery]] to further customize the relation.
 *
 * @param class-string $class the class name of the related record
 * @param array<string, string> $link the primary-foreign key constraint. The keys of the array refer to
 * the attributes of the record associated with the `$class` model, while the values of the
 * array refer to the corresponding attributes in **this** AR class.
 * @return ActiveQueryInterface the relational query object.
 */',
        'startLine' => 427,
        'endLine' => 430,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
        'aliasName' => NULL,
      ),
      'createRelationQuery' => 
      array (
        'name' => 'createRelationQuery',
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
            'startLine' => 442,
            'endLine' => 442,
            'startColumn' => 44,
            'endColumn' => 49,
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
            'startLine' => 442,
            'endLine' => 442,
            'startColumn' => 52,
            'endColumn' => 56,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
          'multiple' => 
          array (
            'name' => 'multiple',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 442,
            'endLine' => 442,
            'startColumn' => 59,
            'endColumn' => 67,
            'parameterIndex' => 2,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Creates a query instance for `has-one` or `has-many` relation.
 * @param string $class the class name of the related record.
 * @param array $link the primary-foreign key constraint.
 * @param bool $multiple whether this query represents a relation to more than one record.
 * @return ActiveQueryInterface the relational query object.
 * @since 2.0.12
 * @see hasOne()
 * @see hasMany()
 */',
        'startLine' => 442,
        'endLine' => 454,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
        'aliasName' => NULL,
      ),
      'populateRelation' => 
      array (
        'name' => 'populateRelation',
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
            'startLine' => 463,
            'endLine' => 463,
            'startColumn' => 38,
            'endColumn' => 42,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'records' => 
          array (
            'name' => 'records',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 463,
            'endLine' => 463,
            'startColumn' => 45,
            'endColumn' => 52,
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
 * Populates the named relation with the related records.
 * Note that this method does not check if the relation exists or not.
 * @param string $name the relation name, e.g. `orders` for a relation defined via `getOrders()` method (case-sensitive).
 * @param ActiveRecordInterface|array|null $records the related records to be populated into the relation.
 * @see getRelation()
 */',
        'startLine' => 463,
        'endLine' => 470,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
        'aliasName' => NULL,
      ),
      'isRelationPopulated' => 
      array (
        'name' => 'isRelationPopulated',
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
            'startColumn' => 41,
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
 * Check whether the named relation has been populated with records.
 * @param string $name the relation name, e.g. `orders` for a relation defined via `getOrders()` method (case-sensitive).
 * @return bool whether relation has been populated with records.
 * @see getRelation()
 */',
        'startLine' => 478,
        'endLine' => 481,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
        'aliasName' => NULL,
      ),
      'getRelatedRecords' => 
      array (
        'name' => 'getRelatedRecords',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns all populated related records.
 * @return array an array of related records indexed by relation names.
 * @see getRelation()
 */',
        'startLine' => 488,
        'endLine' => 491,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
        'aliasName' => NULL,
      ),
      'hasAttribute' => 
      array (
        'name' => 'hasAttribute',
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
            'startLine' => 498,
            'endLine' => 498,
            'startColumn' => 34,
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
 * Returns a value indicating whether the model has an attribute with the specified name.
 * @param string $name the name of the attribute
 * @return bool whether the model has an attribute with the specified name.
 */',
        'startLine' => 498,
        'endLine' => 506,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
        'aliasName' => NULL,
      ),
      'getAttribute' => 
      array (
        'name' => 'getAttribute',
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
            'startLine' => 516,
            'endLine' => 516,
            'startColumn' => 34,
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
 * Returns the named attribute value.
 * If this record is the result of a query and the attribute is not loaded,
 * `null` will be returned.
 * @param string $name the attribute name
 * @return mixed the attribute value. `null` if the attribute is not set or does not exist.
 * @see hasAttribute()
 */',
        'startLine' => 516,
        'endLine' => 519,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
        'aliasName' => NULL,
      ),
      'setAttribute' => 
      array (
        'name' => 'setAttribute',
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
            'startLine' => 528,
            'endLine' => 528,
            'startColumn' => 34,
            'endColumn' => 38,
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
            'startLine' => 528,
            'endLine' => 528,
            'startColumn' => 41,
            'endColumn' => 46,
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
 * Sets the named attribute value.
 * @param string $name the attribute name
 * @param mixed $value the attribute value.
 * @throws InvalidArgumentException if the named attribute does not exist.
 * @see hasAttribute()
 */',
        'startLine' => 528,
        'endLine' => 541,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
        'aliasName' => NULL,
      ),
      'getOldAttributes' => 
      array (
        'name' => 'getOldAttributes',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the old attribute values.
 * @return array the old attribute values (name-value pairs)
 */',
        'startLine' => 547,
        'endLine' => 550,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
        'aliasName' => NULL,
      ),
      'setOldAttributes' => 
      array (
        'name' => 'setOldAttributes',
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
            'startLine' => 558,
            'endLine' => 558,
            'startColumn' => 38,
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
 * Sets the old attribute values.
 * All existing old attribute values will be discarded.
 * @param array|null $values old attribute values to be set.
 * If set to `null` this record is considered to be [[isNewRecord|new]].
 */',
        'startLine' => 558,
        'endLine' => 561,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
        'aliasName' => NULL,
      ),
      'getOldAttribute' => 
      array (
        'name' => 'getOldAttribute',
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
            'startLine' => 572,
            'endLine' => 572,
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
 * Returns the old value of the named attribute.
 * If this record is the result of a query and the attribute is not loaded,
 * `null` will be returned.
 * @param string $name the attribute name
 * @return mixed the old attribute value. `null` if the attribute is not loaded before
 * or does not exist.
 * @see hasAttribute()
 */',
        'startLine' => 572,
        'endLine' => 575,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
        'aliasName' => NULL,
      ),
      'setOldAttribute' => 
      array (
        'name' => 'setOldAttribute',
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
            'startLine' => 584,
            'endLine' => 584,
            'startColumn' => 37,
            'endColumn' => 41,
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
            'startLine' => 584,
            'endLine' => 584,
            'startColumn' => 44,
            'endColumn' => 49,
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
 * Sets the old value of the named attribute.
 * @param string $name the attribute name
 * @param mixed $value the old attribute value.
 * @throws InvalidArgumentException if the named attribute does not exist.
 * @see hasAttribute()
 */',
        'startLine' => 584,
        'endLine' => 591,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
        'aliasName' => NULL,
      ),
      'canSetOldAttribute' => 
      array (
        'name' => 'canSetOldAttribute',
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
            'startLine' => 599,
            'endLine' => 599,
            'startColumn' => 40,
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
 * Returns if the old named attribute can be set.
 * @param string $name the attribute name
 * @return bool whether the old attribute can be set
 * @see setOldAttribute()
 */',
        'startLine' => 599,
        'endLine' => 602,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
        'aliasName' => NULL,
      ),
      'markAttributeDirty' => 
      array (
        'name' => 'markAttributeDirty',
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
            'startLine' => 610,
            'endLine' => 610,
            'startColumn' => 40,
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
 * Marks an attribute dirty.
 * This method may be called to force updating a record when calling [[update()]],
 * even if there is no change being made to the record.
 * @param string $name the attribute name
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
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
        'aliasName' => NULL,
      ),
      'isAttributeChanged' => 
      array (
        'name' => 'isAttributeChanged',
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
            'startLine' => 623,
            'endLine' => 623,
            'startColumn' => 40,
            'endColumn' => 44,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'identical' => 
          array (
            'name' => 'identical',
            'default' => 
            array (
              'code' => 'true',
              'attributes' => 
              array (
                'startLine' => 623,
                'endLine' => 623,
                'startTokenPos' => 1972,
                'startFilePos' => 24251,
                'endTokenPos' => 1972,
                'endFilePos' => 24254,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 623,
            'endLine' => 623,
            'startColumn' => 47,
            'endColumn' => 63,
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
 * Returns a value indicating whether the named attribute has been changed.
 * @param string $name the name of the attribute.
 * @param bool $identical whether the comparison of new and old value is made for
 * identical values using `===`, defaults to `true`. Otherwise `==` is used for comparison.
 * This parameter is available since version 2.0.4.
 * @return bool whether the attribute has been changed
 */',
        'startLine' => 623,
        'endLine' => 634,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
        'aliasName' => NULL,
      ),
      'getDirtyAttributes' => 
      array (
        'name' => 'getDirtyAttributes',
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
                'startLine' => 645,
                'endLine' => 645,
                'startTokenPos' => 2090,
                'startFilePos' => 25183,
                'endTokenPos' => 2090,
                'endFilePos' => 25186,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 645,
            'endLine' => 645,
            'startColumn' => 40,
            'endColumn' => 52,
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
 * Returns the attribute values that have been modified since they are loaded or saved most recently.
 *
 * The comparison of new and old values is made for identical values using `===`.
 *
 * @param string[]|null $names the names of the attributes whose values may be returned if they are
 * changed recently. If null, [[attributes()]] will be used.
 * @return array the changed attribute values (name-value pairs)
 */',
        'startLine' => 645,
        'endLine' => 667,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
        'aliasName' => NULL,
      ),
      'save' => 
      array (
        'name' => 'save',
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
                'startLine' => 692,
                'endLine' => 692,
                'startTokenPos' => 2303,
                'startFilePos' => 27050,
                'endTokenPos' => 2303,
                'endFilePos' => 27053,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 692,
            'endLine' => 692,
            'startColumn' => 26,
            'endColumn' => 46,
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
                'startLine' => 692,
                'endLine' => 692,
                'startTokenPos' => 2310,
                'startFilePos' => 27074,
                'endTokenPos' => 2310,
                'endFilePos' => 27077,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 692,
            'endLine' => 692,
            'startColumn' => 49,
            'endColumn' => 70,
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
 * Saves the current record.
 *
 * This method will call [[insert()]] when [[isNewRecord]] is `true`, or [[update()]]
 * when [[isNewRecord]] is `false`.
 *
 * For example, to save a customer record:
 *
 * ```
 * $customer = new Customer; // or $customer = Customer::findOne($id);
 * $customer->name = $name;
 * $customer->email = $email;
 * $customer->save();
 * ```
 *
 * @param bool $runValidation whether to perform validation (calling [[validate()]])
 * before saving the record. Defaults to `true`. If the validation fails, the record
 * will not be saved to the database and this method will return `false`.
 * @param array|null $attributeNames list of attribute names that need to be saved. Defaults to null,
 * meaning all attributes that are loaded from DB will be saved.
 * @return bool whether the saving succeeded (i.e. no validation errors occurred).
 * @throws Exception in case update or insert failed.
 */',
        'startLine' => 692,
        'endLine' => 699,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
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
                'startLine' => 753,
                'endLine' => 753,
                'startTokenPos' => 2373,
                'startFilePos' => 29793,
                'endTokenPos' => 2373,
                'endFilePos' => 29796,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 753,
            'endLine' => 753,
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
                'startLine' => 753,
                'endLine' => 753,
                'startTokenPos' => 2380,
                'startFilePos' => 29817,
                'endTokenPos' => 2380,
                'endFilePos' => 29820,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 753,
            'endLine' => 753,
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
 * @param array|null $attributeNames list of attribute names that need to be saved. Defaults to null,
 * meaning all attributes that are loaded from DB will be saved.
 * @return int|false the number of rows affected, or `false` if validation fails
 * or [[beforeSave()]] stops the updating process.
 * @throws StaleObjectException if [[optimisticLock|optimistic locking]] is enabled and the data
 * being updated is outdated.
 * @throws Exception in case update failed.
 */',
        'startLine' => 753,
        'endLine' => 760,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
        'aliasName' => NULL,
      ),
      'updateAttributes' => 
      array (
        'name' => 'updateAttributes',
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
            'startLine' => 777,
            'endLine' => 777,
            'startColumn' => 38,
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
 * Updates the specified attributes.
 *
 * This method is a shortcut to [[update()]] when data validation is not needed
 * and only a small set attributes need to be updated.
 *
 * You may specify the attributes to be updated as name list or name-value pairs.
 * If the latter, the corresponding attribute values will be modified accordingly.
 * The method will then save the specified attributes into database.
 *
 * Note that this method will **not** perform data validation and will **not** trigger events.
 *
 * @param array $attributes the attributes (names or name-value pairs) to be updated
 * @return int the number of rows affected.
 */',
        'startLine' => 777,
        'endLine' => 801,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
        'aliasName' => NULL,
      ),
      'updateInternal' => 
      array (
        'name' => 'updateInternal',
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
                'startLine' => 809,
                'endLine' => 809,
                'startTokenPos' => 2619,
                'startFilePos' => 31746,
                'endTokenPos' => 2619,
                'endFilePos' => 31749,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 809,
            'endLine' => 809,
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
 * @see update()
 * @param array|null $attributes attributes to update
 * @return int|false the number of rows affected, or false if [[beforeSave()]] stops the updating process.
 * @throws StaleObjectException
 */',
        'startLine' => 809,
        'endLine' => 846,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
        'aliasName' => NULL,
      ),
      'updateCounters' => 
      array (
        'name' => 'updateCounters',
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
            'startLine' => 865,
            'endLine' => 865,
            'startColumn' => 36,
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
 * Updates one or several counter columns for the current AR object.
 * Note that this method differs from [[updateAllCounters()]] in that it only
 * saves counters for the current AR object.
 *
 * An example usage is as follows:
 *
 * ```
 * $post = Post::findOne($id);
 * $post->updateCounters([\'view_count\' => 1]);
 * ```
 *
 * @param array $counters the counters to be updated (attribute name => increment value)
 * Use negative values if you want to decrement the counters.
 * @return bool whether the saving is successful
 * @see updateAllCounters()
 */',
        'startLine' => 865,
        'endLine' => 881,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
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
 * @throws Exception in case delete failed.
 */',
        'startLine' => 902,
        'endLine' => 922,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
        'aliasName' => NULL,
      ),
      'getIsNewRecord' => 
      array (
        'name' => 'getIsNewRecord',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns a value indicating whether the current record is new.
 * @return bool whether the record is new and should be inserted when calling [[save()]].
 */',
        'startLine' => 928,
        'endLine' => 931,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
        'aliasName' => NULL,
      ),
      'setIsNewRecord' => 
      array (
        'name' => 'setIsNewRecord',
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
            'startLine' => 938,
            'endLine' => 938,
            'startColumn' => 36,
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
 * Sets the value indicating whether the record is new.
 * @param bool $value whether the record is new and should be inserted when calling [[save()]].
 * @see getIsNewRecord()
 */',
        'startLine' => 938,
        'endLine' => 941,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
        'aliasName' => NULL,
      ),
      'init' => 
      array (
        'name' => 'init',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Initializes the object.
 * This method is called at the end of the constructor.
 * The default implementation will trigger an [[EVENT_INIT]] event.
 */',
        'startLine' => 948,
        'endLine' => 952,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
        'aliasName' => NULL,
      ),
      'afterFind' => 
      array (
        'name' => 'afterFind',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * This method is called when the AR object is created and populated with the query result.
 * The default implementation will trigger an [[EVENT_AFTER_FIND]] event.
 * When overriding this method, make sure you call the parent implementation to ensure the
 * event is triggered.
 */',
        'startLine' => 960,
        'endLine' => 963,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
        'aliasName' => NULL,
      ),
      'beforeSave' => 
      array (
        'name' => 'beforeSave',
        'parameters' => 
        array (
          'insert' => 
          array (
            'name' => 'insert',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 989,
            'endLine' => 989,
            'startColumn' => 32,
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
 * This method is called at the beginning of inserting or updating a record.
 *
 * The default implementation will trigger an [[EVENT_BEFORE_INSERT]] event when `$insert` is `true`,
 * or an [[EVENT_BEFORE_UPDATE]] event if `$insert` is `false`.
 * When overriding this method, make sure you call the parent implementation like the following:
 *
 * ```
 * public function beforeSave($insert)
 * {
 *     if (!parent::beforeSave($insert)) {
 *         return false;
 *     }
 *
 *     // ...custom code here...
 *     return true;
 * }
 * ```
 *
 * @param bool $insert whether this method called while inserting a record.
 * If `false`, it means the method is called while updating a record.
 * @return bool whether the insertion or updating should continue.
 * If `false`, the insertion or updating will be cancelled.
 */',
        'startLine' => 989,
        'endLine' => 995,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
        'aliasName' => NULL,
      ),
      'afterSave' => 
      array (
        'name' => 'afterSave',
        'parameters' => 
        array (
          'insert' => 
          array (
            'name' => 'insert',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1015,
            'endLine' => 1015,
            'startColumn' => 31,
            'endColumn' => 37,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'changedAttributes' => 
          array (
            'name' => 'changedAttributes',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1015,
            'endLine' => 1015,
            'startColumn' => 40,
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
 * This method is called at the end of inserting or updating a record.
 * The default implementation will trigger an [[EVENT_AFTER_INSERT]] event when `$insert` is `true`,
 * or an [[EVENT_AFTER_UPDATE]] event if `$insert` is `false`. The event class used is [[AfterSaveEvent]].
 * When overriding this method, make sure you call the parent implementation so that
 * the event is triggered.
 * @param bool $insert whether this method called while inserting a record.
 * If `false`, it means the method is called while updating a record.
 * @param array $changedAttributes The old values of attributes that had changed and were saved.
 * You can use this parameter to take action based on the changes made for example send an email
 * when the password had changed or implement audit trail that tracks all the changes.
 * `$changedAttributes` gives you the old attribute values while the active record (`$this`) has
 * already the new, updated values.
 *
 * Note that no automatic type conversion performed by default. You may use
 * [[\\yii\\behaviors\\AttributeTypecastBehavior]] to facilitate attribute typecasting.
 * See https://www.yiiframework.com/doc-2.0/guide-db-active-record.html#attributes-typecasting.
 */',
        'startLine' => 1015,
        'endLine' => 1020,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
        'aliasName' => NULL,
      ),
      'beforeDelete' => 
      array (
        'name' => 'beforeDelete',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * This method is invoked before deleting a record.
 *
 * The default implementation raises the [[EVENT_BEFORE_DELETE]] event.
 * When overriding this method, make sure you call the parent implementation like the following:
 *
 * ```
 * public function beforeDelete()
 * {
 *     if (!parent::beforeDelete()) {
 *         return false;
 *     }
 *
 *     // ...custom code here...
 *     return true;
 * }
 * ```
 *
 * @return bool whether the record should be deleted. Defaults to `true`.
 */',
        'startLine' => 1042,
        'endLine' => 1048,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
        'aliasName' => NULL,
      ),
      'afterDelete' => 
      array (
        'name' => 'afterDelete',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * This method is invoked after deleting a record.
 * The default implementation raises the [[EVENT_AFTER_DELETE]] event.
 * You may override this method to do postprocessing after the record is deleted.
 * Make sure you call the parent implementation so that the event is raised properly.
 */',
        'startLine' => 1056,
        'endLine' => 1059,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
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
 * Repopulates this active record with the latest data.
 *
 * If the refresh is successful, an [[EVENT_AFTER_REFRESH]] event will be triggered.
 * This event is available since version 2.0.8.
 *
 * @return bool whether the row still exists in the database. If `true`, the latest data
 * will be populated to this active record. Otherwise, this record will remain unchanged.
 */',
        'startLine' => 1070,
        'endLine' => 1075,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
        'aliasName' => NULL,
      ),
      'refreshInternal' => 
      array (
        'name' => 'refreshInternal',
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
            'startLine' => 1084,
            'endLine' => 1084,
            'startColumn' => 40,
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
 * Repopulates this active record with the latest data from a newly fetched instance.
 * @param BaseActiveRecord $record the record to take attributes from.
 * @return bool whether refresh was successful.
 * @see refresh()
 * @since 2.0.13
 */',
        'startLine' => 1084,
        'endLine' => 1098,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
        'aliasName' => NULL,
      ),
      'afterRefresh' => 
      array (
        'name' => 'afterRefresh',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * This method is called when the AR object is refreshed.
 * The default implementation will trigger an [[EVENT_AFTER_REFRESH]] event.
 * When overriding this method, make sure you call the parent implementation to ensure the
 * event is triggered.
 * @since 2.0.8
 */',
        'startLine' => 1107,
        'endLine' => 1110,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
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
            'startLine' => 1119,
            'endLine' => 1119,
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
 * @param ActiveRecordInterface $record record to compare to
 * @return bool whether the two active records refer to the same row in the same database table.
 */',
        'startLine' => 1119,
        'endLine' => 1126,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
        'aliasName' => NULL,
      ),
      'getPrimaryKey' => 
      array (
        'name' => 'getPrimaryKey',
        'parameters' => 
        array (
          'asArray' => 
          array (
            'name' => 'asArray',
            'default' => 
            array (
              'code' => 'false',
              'attributes' => 
              array (
                'startLine' => 1137,
                'endLine' => 1137,
                'startTokenPos' => 3784,
                'startFilePos' => 44643,
                'endTokenPos' => 3784,
                'endFilePos' => 44647,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1137,
            'endLine' => 1137,
            'startColumn' => 35,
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
 * Returns the primary key value(s).
 * @param bool $asArray whether to return the primary key value as an array. If `true`,
 * the return value will be an array with column names as keys and column values as values.
 * Note that for composite primary keys, an array will always be returned regardless of this parameter value.
 * @return mixed the primary key value. An array (column name => column value) is returned if the primary key
 * is composite or `$asArray` is `true`. A string is returned otherwise (null will be returned if
 * the key value is null).
 */',
        'startLine' => 1137,
        'endLine' => 1150,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
        'aliasName' => NULL,
      ),
      'getOldPrimaryKey' => 
      array (
        'name' => 'getOldPrimaryKey',
        'parameters' => 
        array (
          'asArray' => 
          array (
            'name' => 'asArray',
            'default' => 
            array (
              'code' => 'false',
              'attributes' => 
              array (
                'startLine' => 1165,
                'endLine' => 1165,
                'startTokenPos' => 3926,
                'startFilePos' => 46039,
                'endTokenPos' => 3926,
                'endFilePos' => 46043,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1165,
            'endLine' => 1165,
            'startColumn' => 38,
            'endColumn' => 53,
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
 * Returns the old primary key value(s).
 * This refers to the primary key value that is populated into the record
 * after executing a find method (e.g. find(), findOne()).
 * The value remains unchanged even if the primary key attribute is manually assigned with a different value.
 * @param bool $asArray whether to return the primary key value as an array. If `true`,
 * the return value will be an array with column name as key and column value as value.
 * If this is `false` (default), a scalar value will be returned for non-composite primary key.
 * @return mixed the old primary key value. An array (column name => column value) is returned if the primary key
 * is composite or `$asArray` is `true`. A string is returned otherwise (null will be returned if
 * the key value is null).
 * @throws Exception if the AR model does not have a primary key
 */',
        'startLine' => 1165,
        'endLine' => 1181,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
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
            'startLine' => 1197,
            'endLine' => 1197,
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
            'startLine' => 1197,
            'endLine' => 1197,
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
 * Populates an active record object using a row of data from the database/storage.
 *
 * This is an internal method meant to be called to create active record objects after
 * fetching data from the database. It is mainly used by [[ActiveQuery]] to populate
 * the query results into active records.
 *
 * When calling this method manually you should call [[afterFind()]] on the created
 * record to trigger the [[EVENT_AFTER_FIND|afterFind Event]].
 *
 * @param BaseActiveRecord $record the record to be populated. In most cases this will be an instance
 * created by [[instantiate()]] beforehand.
 * @param array $row attribute values (name => value)
 */',
        'startLine' => 1197,
        'endLine' => 1210,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
        'aliasName' => NULL,
      ),
      'instantiate' => 
      array (
        'name' => 'instantiate',
        'parameters' => 
        array (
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
            'startLine' => 1225,
            'endLine' => 1225,
            'startColumn' => 40,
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
 * Creates an active record instance.
 *
 * This method is called together with [[populateRecord()]] by [[ActiveQuery]].
 * It is not meant to be used for creating new records directly.
 *
 * You may override this method if the instance being created
 * depends on the row data to be populated into the record.
 * For example, by creating a record based on the value of a column,
 * you may implement the so-called single-table inheritance mapping.
 * @param array $row row data to be populated into the record.
 * @return static the newly created active record
 */',
        'startLine' => 1225,
        'endLine' => 1228,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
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
            'startLine' => 1237,
            'endLine' => 1237,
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
 * This method is required by the interface [[\\ArrayAccess]].
 * @param mixed $offset the offset to check on
 * @return bool whether there is an element at the specified offset.
 */',
        'startLine' => 1236,
        'endLine' => 1240,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
        'aliasName' => NULL,
      ),
      'getRelation' => 
      array (
        'name' => 'getRelation',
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
            'startLine' => 1252,
            'endLine' => 1252,
            'startColumn' => 33,
            'endColumn' => 37,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'throwException' => 
          array (
            'name' => 'throwException',
            'default' => 
            array (
              'code' => 'true',
              'attributes' => 
              array (
                'startLine' => 1252,
                'endLine' => 1252,
                'startTokenPos' => 4291,
                'startFilePos' => 49909,
                'endTokenPos' => 4291,
                'endFilePos' => 49912,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1252,
            'endLine' => 1252,
            'startColumn' => 40,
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
 * Returns the relation object with the specified name.
 * A relation is defined by a getter method which returns an [[ActiveQueryInterface]] object.
 * It can be declared in either the Active Record class itself or one of its behaviors.
 * @param string $name the relation name, e.g. `orders` for a relation defined via `getOrders()` method (case-sensitive).
 * @param bool $throwException whether to throw exception if the relation does not exist.
 * @return ActiveQueryInterface|ActiveQuery|null the relational query object. If the relation does not exist
 * and `$throwException` is `false`, `null` will be returned.
 * @throws InvalidArgumentException if the named relation does not exist.
 */',
        'startLine' => 1252,
        'endLine' => 1287,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
        'aliasName' => NULL,
      ),
      'link' => 
      array (
        'name' => 'link',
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
            'startLine' => 1309,
            'endLine' => 1309,
            'startColumn' => 26,
            'endColumn' => 30,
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
            'startLine' => 1309,
            'endLine' => 1309,
            'startColumn' => 33,
            'endColumn' => 38,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
          'extraColumns' => 
          array (
            'name' => 'extraColumns',
            'default' => 
            array (
              'code' => '[]',
              'attributes' => 
              array (
                'startLine' => 1309,
                'endLine' => 1309,
                'startTokenPos' => 4573,
                'startFilePos' => 52570,
                'endTokenPos' => 4574,
                'endFilePos' => 52571,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1309,
            'endLine' => 1309,
            'startColumn' => 41,
            'endColumn' => 58,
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
 * Establishes the relationship between two models.
 *
 * The relationship is established by setting the foreign key value(s) in one model
 * to be the corresponding primary key value(s) in the other model.
 * The model with the foreign key will be saved into database **without** performing validation
 * and **without** events/behaviors.
 *
 * If the relationship involves a junction table, a new row will be inserted into the
 * junction table which contains the primary key values from both models.
 *
 * Note that this method requires that the primary key value is not null.
 *
 * @param string $name the case sensitive name of the relationship, e.g. `orders` for a relation defined via `getOrders()` method.
 * @param ActiveRecordInterface $model the model to be linked with the current one.
 * @param array $extraColumns additional column values to be saved into the junction table.
 * This parameter is only meaningful for a relationship involving a junction table
 * (i.e., a relation set with [[ActiveRelationTrait::via()]] or [[ActiveQuery::viaTable()]].)
 * @throws InvalidCallException if the method is unable to link two models.
 */',
        'startLine' => 1309,
        'endLine' => 1386,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
        'aliasName' => NULL,
      ),
      'unlink' => 
      array (
        'name' => 'unlink',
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
            'startLine' => 1405,
            'endLine' => 1405,
            'startColumn' => 28,
            'endColumn' => 32,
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
            'startLine' => 1405,
            'endLine' => 1405,
            'startColumn' => 35,
            'endColumn' => 40,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
          'delete' => 
          array (
            'name' => 'delete',
            'default' => 
            array (
              'code' => 'false',
              'attributes' => 
              array (
                'startLine' => 1405,
                'endLine' => 1405,
                'startTokenPos' => 5291,
                'startFilePos' => 57105,
                'endTokenPos' => 5291,
                'endFilePos' => 57109,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1405,
            'endLine' => 1405,
            'startColumn' => 43,
            'endColumn' => 57,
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
 * Destroys the relationship between two models.
 *
 * The model with the foreign key of the relationship will be deleted if `$delete` is `true`.
 * Otherwise, the foreign key will be set `null` and the model will be saved without validation.
 *
 * @param string $name the case sensitive name of the relationship, e.g. `orders` for a relation defined via `getOrders()` method.
 * @param ActiveRecordInterface $model the model to be unlinked from the current one.
 * You have to make sure that the model is really related with the current model as this method
 * does not check this.
 * @param bool $delete whether to delete the model that contains the foreign key.
 * If `false`, the model\'s foreign key will be set `null` and saved.
 * If `true`, the model containing the foreign key will be deleted.
 * @throws InvalidCallException if the models cannot be unlinked
 * @throws Exception
 * @throws StaleObjectException
 */',
        'startLine' => 1405,
        'endLine' => 1491,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
        'aliasName' => NULL,
      ),
      'unlinkAll' => 
      array (
        'name' => 'unlinkAll',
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
            'startLine' => 1508,
            'endLine' => 1508,
            'startColumn' => 31,
            'endColumn' => 35,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'delete' => 
          array (
            'name' => 'delete',
            'default' => 
            array (
              'code' => 'false',
              'attributes' => 
              array (
                'startLine' => 1508,
                'endLine' => 1508,
                'startTokenPos' => 6074,
                'startFilePos' => 61664,
                'endTokenPos' => 6074,
                'endFilePos' => 61668,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1508,
            'endLine' => 1508,
            'startColumn' => 38,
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
 * Destroys the relationship in current model.
 *
 * The model with the foreign key of the relationship will be deleted if `$delete` is `true`.
 * Otherwise, the foreign key will be set `null` and the model will be saved without validation.
 *
 * Note that to destroy the relationship without removing records make sure your keys can be set to null
 *
 * @param string $name the case sensitive name of the relationship, e.g. `orders` for a relation defined via `getOrders()` method.
 * @param bool $delete whether to delete the model that contains the foreign key.
 *
 * Note that the deletion will be performed using [[deleteAll()]], which will not trigger any events on the related models.
 * If you need [[EVENT_BEFORE_DELETE]] or [[EVENT_AFTER_DELETE]] to be triggered, you need to [[find()|find]] the models first
 * and then call [[delete()]] on each of them.
 */',
        'startLine' => 1508,
        'endLine' => 1581,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
        'aliasName' => NULL,
      ),
      'bindModels' => 
      array (
        'name' => 'bindModels',
        'parameters' => 
        array (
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
            'startLine' => 1589,
            'endLine' => 1589,
            'startColumn' => 33,
            'endColumn' => 37,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'foreignModel' => 
          array (
            'name' => 'foreignModel',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1589,
            'endLine' => 1589,
            'startColumn' => 40,
            'endColumn' => 52,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
          'primaryModel' => 
          array (
            'name' => 'primaryModel',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1589,
            'endLine' => 1589,
            'startColumn' => 55,
            'endColumn' => 67,
            'parameterIndex' => 2,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @param array $link
 * @param ActiveRecordInterface $foreignModel
 * @param ActiveRecordInterface $primaryModel
 * @throws InvalidCallException
 */',
        'startLine' => 1589,
        'endLine' => 1603,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
        'aliasName' => NULL,
      ),
      'isPrimaryKey' => 
      array (
        'name' => 'isPrimaryKey',
        'parameters' => 
        array (
          'keys' => 
          array (
            'name' => 'keys',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1610,
            'endLine' => 1610,
            'startColumn' => 41,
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
 * Returns a value indicating whether the given set of attributes represents the primary key for this model.
 * @param array $keys the set of attributes to check
 * @return bool whether the given set of attributes represents the primary key for this model
 */',
        'startLine' => 1610,
        'endLine' => 1618,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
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
            'startLine' => 1634,
            'endLine' => 1634,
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
 * The attribute may be specified in a dot format to retrieve the label from related model or allow this model to override the label defined in related model.
 * For example, if the attribute is specified as \'relatedModel1.relatedModel2.attr\' the function will return the first label definition it can find
 * in the following order:
 * - the label for \'relatedModel1.relatedModel2.attr\' defined in [[attributeLabels()]] of this model;
 * - the label for \'relatedModel2.attr\' defined in related model represented by relation \'relatedModel1\' of this model;
 * - the label for \'attr\' defined in related model represented by relation \'relatedModel2\' of relation \'relatedModel1\'.
 *   If no label definition was found then the value of $this->generateAttributeLabel(\'relatedModel1.relatedModel2.attr\') will be returned.
 * @param string $attribute the attribute name
 * @return string the attribute label
 * @see attributeLabels()
 * @see generateAttributeLabel()
 */',
        'startLine' => 1634,
        'endLine' => 1666,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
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
            'startLine' => 1676,
            'endLine' => 1676,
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
 * If the attribute looks like `relatedModel.attribute`, then the attribute will be received from the related model.
 * @param string $attribute the attribute name
 * @return string the attribute hint
 * @see attributeHints()
 * @since 2.0.4
 */',
        'startLine' => 1676,
        'endLine' => 1708,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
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
 * {@inheritdoc}
 *
 * The default implementation returns the names of the columns whose values have been populated into this record.
 */',
        'startLine' => 1715,
        'endLine' => 1720,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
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
 * {@inheritdoc}
 *
 * The default implementation returns the names of the relations that have been populated into this record.
 */',
        'startLine' => 1727,
        'endLine' => 1732,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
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
            'startLine' => 1740,
            'endLine' => 1740,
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
        ),
        'docComment' => '/**
 * Sets the element value at the specified offset to null.
 * This method is required by the SPL interface [[\\ArrayAccess]].
 * It is implicitly called when you use something like `unset($model[$offset])`.
 * @param mixed $offset the offset to unset element
 */',
        'startLine' => 1740,
        'endLine' => 1747,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
        'aliasName' => NULL,
      ),
      'resetDependentRelations' => 
      array (
        'name' => 'resetDependentRelations',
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
            'startLine' => 1753,
            'endLine' => 1753,
            'startColumn' => 46,
            'endColumn' => 55,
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
 * Resets dependent related models checking if their links contain specific attribute.
 * @param string $attribute The changed attribute name.
 */',
        'startLine' => 1753,
        'endLine' => 1759,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
        'aliasName' => NULL,
      ),
      'setRelationDependencies' => 
      array (
        'name' => 'setRelationDependencies',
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
            'startLine' => 1767,
            'endLine' => 1767,
            'startColumn' => 46,
            'endColumn' => 50,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'relation' => 
          array (
            'name' => 'relation',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1767,
            'endLine' => 1767,
            'startColumn' => 53,
            'endColumn' => 61,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
          'viaRelationName' => 
          array (
            'name' => 'viaRelationName',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 1767,
                'endLine' => 1767,
                'startTokenPos' => 7612,
                'startFilePos' => 71845,
                'endTokenPos' => 7612,
                'endFilePos' => 71848,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1767,
            'endLine' => 1767,
            'startColumn' => 64,
            'endColumn' => 86,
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
 * Sets relation dependencies for a property
 * @param string $name property name
 * @param ActiveQueryInterface $relation relation instance
 * @param string|null $viaRelationName intermediate relation
 */',
        'startLine' => 1767,
        'endLine' => 1782,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
        'aliasName' => NULL,
      ),
      'isValueDifferent' => 
      array (
        'name' => 'isValueDifferent',
        'parameters' => 
        array (
          'newValue' => 
          array (
            'name' => 'newValue',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1790,
            'endLine' => 1790,
            'startColumn' => 39,
            'endColumn' => 47,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'oldValue' => 
          array (
            'name' => 'oldValue',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1790,
            'endLine' => 1790,
            'startColumn' => 50,
            'endColumn' => 58,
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
 * @param mixed $newValue
 * @param mixed $oldValue
 * @return bool
 * @since 2.0.48
 */',
        'startLine' => 1790,
        'endLine' => 1804,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
        'aliasName' => NULL,
      ),
      'loadRelationsFor' => 
      array (
        'name' => 'loadRelationsFor',
        'parameters' => 
        array (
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
            'startLine' => 1826,
            'endLine' => 1826,
            'startColumn' => 45,
            'endColumn' => 52,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'relationNames' => 
          array (
            'name' => 'relationNames',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1826,
            'endLine' => 1826,
            'startColumn' => 55,
            'endColumn' => 68,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
          'asArray' => 
          array (
            'name' => 'asArray',
            'default' => 
            array (
              'code' => 'false',
              'attributes' => 
              array (
                'startLine' => 1826,
                'endLine' => 1826,
                'startTokenPos' => 7909,
                'startFilePos' => 74482,
                'endTokenPos' => 7909,
                'endFilePos' => 74486,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1826,
            'endLine' => 1826,
            'startColumn' => 71,
            'endColumn' => 86,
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
 * Eager loads related models for the already loaded primary models.
 *
 * Helps to reduce the number of queries performed against database if some related models are only used
 * when a specific condition is met. For example:
 *
 * ```
 * $customers = Customer::find()->where([\'country_id\' => 123])->all();
 * if (Yii:app()->getUser()->getIdentity()->canAccessOrders()) {
 *     Customer::loadRelationsFor($customers, \'orders.items\');
 * }
 * ```
 *
 * @param array|ActiveRecordInterface[] $models array of primary models. Each model should have the same type and can be:
 * - an active record instance;
 * - active record instance represented by array (i.e. active record was loaded using [[ActiveQuery::asArray()]]).
 * @param string|array $relationNames the names of the relations of primary models to be loaded from database. See [[ActiveQueryInterface::with()]] on how to specify this argument.
 * @param bool $asArray whether to load each related model as an array or an object (if the relation itself does not specify that).
 * @since 2.0.50
 */',
        'startLine' => 1826,
        'endLine' => 1834,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
        'aliasName' => NULL,
      ),
      'loadRelations' => 
      array (
        'name' => 'loadRelations',
        'parameters' => 
        array (
          'relationNames' => 
          array (
            'name' => 'relationNames',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1853,
            'endLine' => 1853,
            'startColumn' => 35,
            'endColumn' => 48,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'asArray' => 
          array (
            'name' => 'asArray',
            'default' => 
            array (
              'code' => 'false',
              'attributes' => 
              array (
                'startLine' => 1853,
                'endLine' => 1853,
                'startTokenPos' => 7970,
                'startFilePos' => 75649,
                'endTokenPos' => 7970,
                'endFilePos' => 75653,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 1853,
            'endLine' => 1853,
            'startColumn' => 51,
            'endColumn' => 66,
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
 * Eager loads related models for the already loaded primary model.
 *
 * Helps to reduce the number of queries performed against database if some related models are only used
 * when a specific condition is met. For example:
 *
 * ```
 * $customer = Customer::find()->where([\'id\' => 123])->one();
 * if (Yii:app()->getUser()->getIdentity()->canAccessOrders()) {
 *     $customer->loadRelations(\'orders.items\');
 * }
 * ```
 *
 * @param string|array $relationNames the names of the relations of this model to be loaded from database. See [[ActiveQueryInterface::with()]] on how to specify this argument.
 * @param bool $asArray whether to load each relation as an array or an object (if the relation itself does not specify that).
 * @since 2.0.50
 */',
        'startLine' => 1853,
        'endLine' => 1857,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\BaseActiveRecord',
        'implementingClassName' => 'yii\\db\\BaseActiveRecord',
        'currentClassName' => 'yii\\db\\BaseActiveRecord',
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