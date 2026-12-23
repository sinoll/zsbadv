<?php declare(strict_types = 1);

// osfsl-D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2/db/ActiveRelationTrait.php-PHPStan\BetterReflection\Reflection\ReflectionClass-yii\db\ActiveRelationTrait
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6d9e331c1fb55731154fe725402faa1353b831a59daa878da0d45aea63f3ee2e-8.3.29-6.70.0.0',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'yii\\db\\ActiveRelationTrait',
        'filename' => 'D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2/db/ActiveRelationTrait.php',
      ),
    ),
    'namespace' => 'yii\\db',
    'name' => 'yii\\db\\ActiveRelationTrait',
    'shortName' => 'ActiveRelationTrait',
    'isInterface' => false,
    'isTrait' => true,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => '/**
 * ActiveRelationTrait implements the common methods and properties for active record relational queries.
 *
 * @author Qiang Xue <qiang.xue@gmail.com>
 * @author Carsten Brandt <mail@cebe.cc>
 * @since 2.0
 * @phpcs:disable Squiz.NamingConventions.ValidVariableName.PrivateNoUnderscore
 *
 * @method ActiveRecordInterface|array|null one($db = null) See [[ActiveQueryInterface::one()]] for more info.
 * @method ActiveRecordInterface[] all($db = null) See [[ActiveQueryInterface::all()]] for more info.
 * @property class-string<ActiveRecordInterface> $modelClass
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 25,
    'endLine' => 637,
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
      'multiple' => 
      array (
        'declaringClassName' => 'yii\\db\\ActiveRelationTrait',
        'implementingClassName' => 'yii\\db\\ActiveRelationTrait',
        'name' => 'multiple',
        'modifiers' => 1,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var bool whether this query represents a relation to more than one record.
 * This property is only used in relational context. If true, this relation will
 * populate all query results into AR instances using [[Query::all()|all()]].
 * If false, only the first row of the results will be retrieved using [[Query::one()|one()]].
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 33,
        'endLine' => 33,
        'startColumn' => 5,
        'endColumn' => 21,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'primaryModel' => 
      array (
        'declaringClassName' => 'yii\\db\\ActiveRelationTrait',
        'implementingClassName' => 'yii\\db\\ActiveRelationTrait',
        'name' => 'primaryModel',
        'modifiers' => 1,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var ActiveRecord the primary model of a relational query.
 * This is used only in lazy loading with dynamic query options.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 38,
        'endLine' => 38,
        'startColumn' => 5,
        'endColumn' => 25,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'link' => 
      array (
        'declaringClassName' => 'yii\\db\\ActiveRelationTrait',
        'implementingClassName' => 'yii\\db\\ActiveRelationTrait',
        'name' => 'link',
        'modifiers' => 1,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var array the columns of the primary and foreign tables that establish a relation.
 * The array keys must be columns of the table for this relation, and the array values
 * must be the corresponding columns from the primary table.
 * Do not prefix or quote the column names as this will be done automatically by Yii.
 * This property is only used in relational context.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 46,
        'endLine' => 46,
        'startColumn' => 5,
        'endColumn' => 17,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'via' => 
      array (
        'declaringClassName' => 'yii\\db\\ActiveRelationTrait',
        'implementingClassName' => 'yii\\db\\ActiveRelationTrait',
        'name' => 'via',
        'modifiers' => 1,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var array|object|null the query associated with the junction table. Please call [[via()]]
 * to set this property instead of directly setting it.
 * This property is only used in relational context.
 * @see via()
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 53,
        'endLine' => 53,
        'startColumn' => 5,
        'endColumn' => 16,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'inverseOf' => 
      array (
        'declaringClassName' => 'yii\\db\\ActiveRelationTrait',
        'implementingClassName' => 'yii\\db\\ActiveRelationTrait',
        'name' => 'inverseOf',
        'modifiers' => 1,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var string the name of the relation that is the inverse of this relation.
 * For example, an order has a customer, which means the inverse of the "customer" relation
 * is the "orders", and the inverse of the "orders" relation is the "customer".
 * If this property is set, the primary record(s) will be referenced through the specified relation.
 * For example, `$customer->orders[0]->customer` and `$customer` will be the same object,
 * and accessing the customer of an order will not trigger new DB query.
 * This property is only used in relational context.
 * @see inverseOf()
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 64,
        'endLine' => 64,
        'startColumn' => 5,
        'endColumn' => 22,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'viaMap' => 
      array (
        'declaringClassName' => 'yii\\db\\ActiveRelationTrait',
        'implementingClassName' => 'yii\\db\\ActiveRelationTrait',
        'name' => 'viaMap',
        'modifiers' => 4,
        'type' => NULL,
        'default' => NULL,
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 66,
        'endLine' => 66,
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
 * Clones internal objects.
 */',
        'startLine' => 71,
        'endLine' => 80,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\ActiveRelationTrait',
        'implementingClassName' => 'yii\\db\\ActiveRelationTrait',
        'currentClassName' => 'yii\\db\\ActiveRelationTrait',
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
            'startLine' => 106,
            'endLine' => 106,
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
                'startLine' => 106,
                'endLine' => 106,
                'startTokenPos' => 184,
                'startFilePos' => 4359,
                'endTokenPos' => 184,
                'endFilePos' => 4362,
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
            'startLine' => 106,
            'endLine' => 106,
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
 * Specifies the relation associated with the junction table.
 *
 * Use this method to specify a pivot record/table when declaring a relation in the [[ActiveRecord]] class:
 *
 * ```
 * class Order extends ActiveRecord
 * {
 *    public function getOrderItems() {
 *        return $this->hasMany(OrderItem::class, [\'order_id\' => \'id\']);
 *    }
 *
 *    public function getItems() {
 *        return $this->hasMany(Item::class, [\'id\' => \'item_id\'])
 *                    ->via(\'orderItems\');
 *    }
 * }
 * ```
 *
 * @param string $relationName the relation name. This refers to a relation declared in [[primaryModel]].
 * @param callable|null $callable a PHP callback for customizing the relation associated with the junction table.
 * Its signature should be `function($query)`, where `$query` is the query to be customized.
 * @return $this the relation object itself.
 */',
        'startLine' => 106,
        'endLine' => 116,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\ActiveRelationTrait',
        'implementingClassName' => 'yii\\db\\ActiveRelationTrait',
        'currentClassName' => 'yii\\db\\ActiveRelationTrait',
        'aliasName' => NULL,
      ),
      'inverseOf' => 
      array (
        'name' => 'inverseOf',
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
            'startLine' => 163,
            'endLine' => 163,
            'startColumn' => 31,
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
 * Sets the name of the relation that is the inverse of this relation.
 * For example, a customer has orders, which means the inverse of the "orders" relation is the "customer".
 * If this property is set, the primary record(s) will be referenced through the specified relation.
 * For example, `$customer->orders[0]->customer` and `$customer` will be the same object,
 * and accessing the customer of an order will not trigger a new DB query.
 *
 * Use this method when declaring a relation in the [[ActiveRecord]] class, e.g. in Customer model:
 *
 * ```
 * public function getOrders()
 * {
 *     return $this->hasMany(Order::class, [\'customer_id\' => \'id\'])->inverseOf(\'customer\');
 * }
 * ```
 *
 * This also may be used for Order model, but with caution:
 *
 * ```
 * public function getCustomer()
 * {
 *     return $this->hasOne(Customer::class, [\'id\' => \'customer_id\'])->inverseOf(\'orders\');
 * }
 * ```
 *
 * in this case result will depend on how order(s) was loaded.
 * Let\'s suppose customer has several orders. If only one order was loaded:
 *
 * ```
 * $orders = Order::find()->where([\'id\' => 1])->all();
 * $customerOrders = $orders[0]->customer->orders;
 * ```
 *
 * variable `$customerOrders` will contain only one order. If orders was loaded like this:
 *
 * ```
 * $orders = Order::find()->with(\'customer\')->where([\'customer_id\' => 1])->all();
 * $customerOrders = $orders[0]->customer->orders;
 * ```
 *
 * variable `$customerOrders` will contain all orders of the customer.
 *
 * @param string $relationName the name of the relation that is the inverse of this relation.
 * @return $this the relation object itself.
 */',
        'startLine' => 163,
        'endLine' => 167,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\ActiveRelationTrait',
        'implementingClassName' => 'yii\\db\\ActiveRelationTrait',
        'currentClassName' => 'yii\\db\\ActiveRelationTrait',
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
            'startLine' => 177,
            'endLine' => 177,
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
            'startLine' => 177,
            'endLine' => 177,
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
 * This method is invoked when a relation of an ActiveRecord is being accessed lazily.
 * @param string $name the relation name
 * @param ActiveRecordInterface|BaseActiveRecord $model the primary model
 * @return mixed the related record(s)
 * @throws InvalidArgumentException if the relation is invalid
 */',
        'startLine' => 177,
        'endLine' => 188,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\ActiveRelationTrait',
        'implementingClassName' => 'yii\\db\\ActiveRelationTrait',
        'currentClassName' => 'yii\\db\\ActiveRelationTrait',
        'aliasName' => NULL,
      ),
      'addInverseRelations' => 
      array (
        'name' => 'addInverseRelations',
        'parameters' => 
        array (
          'result' => 
          array (
            'name' => 'result',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => true,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 195,
            'endLine' => 195,
            'startColumn' => 42,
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
 * If applicable, populate the query\'s primary model into the related records\' inverse relationship.
 * @param array $result the array of related records as generated by [[populate()]]
 * @since 2.0.9
 */',
        'startLine' => 195,
        'endLine' => 216,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\ActiveRelationTrait',
        'implementingClassName' => 'yii\\db\\ActiveRelationTrait',
        'currentClassName' => 'yii\\db\\ActiveRelationTrait',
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
            'startLine' => 225,
            'endLine' => 225,
            'startColumn' => 38,
            'endColumn' => 42,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'primaryModels' => 
          array (
            'name' => 'primaryModels',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => true,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 225,
            'endLine' => 225,
            'startColumn' => 45,
            'endColumn' => 59,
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
 * Finds the related records and populates them into the primary models.
 * @param string $name the relation name
 * @param array $primaryModels primary models
 * @return array the related models
 * @throws InvalidConfigException if [[link]] is invalid
 */',
        'startLine' => 225,
        'endLine' => 328,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\ActiveRelationTrait',
        'implementingClassName' => 'yii\\db\\ActiveRelationTrait',
        'currentClassName' => 'yii\\db\\ActiveRelationTrait',
        'aliasName' => NULL,
      ),
      'populateInverseRelation' => 
      array (
        'name' => 'populateInverseRelation',
        'parameters' => 
        array (
          'primaryModels' => 
          array (
            'name' => 'primaryModels',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => true,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 336,
            'endLine' => 336,
            'startColumn' => 46,
            'endColumn' => 60,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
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
            'startLine' => 336,
            'endLine' => 336,
            'startColumn' => 63,
            'endColumn' => 69,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
          'primaryName' => 
          array (
            'name' => 'primaryName',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 336,
            'endLine' => 336,
            'startColumn' => 72,
            'endColumn' => 83,
            'parameterIndex' => 2,
            'isOptional' => false,
          ),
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
            'startLine' => 336,
            'endLine' => 336,
            'startColumn' => 86,
            'endColumn' => 90,
            'parameterIndex' => 3,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @param ActiveRecordInterface[]|array<array-key, array<string, mixed>> $primaryModels primary models
 * @param ActiveRecordInterface[] $models models
 * @param string $primaryName the primary relation name
 * @param string $name the relation name
 */',
        'startLine' => 336,
        'endLine' => 390,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\ActiveRelationTrait',
        'implementingClassName' => 'yii\\db\\ActiveRelationTrait',
        'currentClassName' => 'yii\\db\\ActiveRelationTrait',
        'aliasName' => NULL,
      ),
      'buildBuckets' => 
      array (
        'name' => 'buildBuckets',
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
            'startLine' => 400,
            'endLine' => 400,
            'startColumn' => 35,
            'endColumn' => 41,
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
            'startLine' => 400,
            'endLine' => 400,
            'startColumn' => 44,
            'endColumn' => 48,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
          'viaModels' => 
          array (
            'name' => 'viaModels',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 400,
                'endLine' => 400,
                'startTokenPos' => 2184,
                'startFilePos' => 16953,
                'endTokenPos' => 2184,
                'endFilePos' => 16956,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 400,
            'endLine' => 400,
            'startColumn' => 51,
            'endColumn' => 67,
            'parameterIndex' => 2,
            'isOptional' => true,
          ),
          'viaQuery' => 
          array (
            'name' => 'viaQuery',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 400,
                'endLine' => 400,
                'startTokenPos' => 2191,
                'startFilePos' => 16971,
                'endTokenPos' => 2191,
                'endFilePos' => 16974,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 400,
            'endLine' => 400,
            'startColumn' => 70,
            'endColumn' => 85,
            'parameterIndex' => 3,
            'isOptional' => true,
          ),
          'checkMultiple' => 
          array (
            'name' => 'checkMultiple',
            'default' => 
            array (
              'code' => 'true',
              'attributes' => 
              array (
                'startLine' => 400,
                'endLine' => 400,
                'startTokenPos' => 2198,
                'startFilePos' => 16994,
                'endTokenPos' => 2198,
                'endFilePos' => 16997,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 400,
            'endLine' => 400,
            'startColumn' => 88,
            'endColumn' => 108,
            'parameterIndex' => 4,
            'isOptional' => true,
          ),
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @param array $models
 * @param array $link
 * @param array|null $viaModels
 * @param self<ActiveRecord|array<string, mixed>>|null $viaQuery
 * @param bool $checkMultiple
 * @return array
 */',
        'startLine' => 400,
        'endLine' => 450,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\ActiveRelationTrait',
        'implementingClassName' => 'yii\\db\\ActiveRelationTrait',
        'currentClassName' => 'yii\\db\\ActiveRelationTrait',
        'aliasName' => NULL,
      ),
      'mapVia' => 
      array (
        'name' => 'mapVia',
        'parameters' => 
        array (
          'map' => 
          array (
            'name' => 'map',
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
            'startColumn' => 29,
            'endColumn' => 32,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'viaMap' => 
          array (
            'name' => 'viaMap',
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
            'startColumn' => 35,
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
 * @param array $map
 * @param array $viaMap
 * @return array
 */',
        'startLine' => 457,
        'endLine' => 467,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\ActiveRelationTrait',
        'implementingClassName' => 'yii\\db\\ActiveRelationTrait',
        'currentClassName' => 'yii\\db\\ActiveRelationTrait',
        'aliasName' => NULL,
      ),
      'indexBuckets' => 
      array (
        'name' => 'indexBuckets',
        'parameters' => 
        array (
          'buckets' => 
          array (
            'name' => 'buckets',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 477,
            'endLine' => 477,
            'startColumn' => 35,
            'endColumn' => 42,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'indexBy' => 
          array (
            'name' => 'indexBy',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 477,
            'endLine' => 477,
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
 * Indexes buckets by column name.
 *
 * @param array $buckets
 * @param string|callable $indexBy the name of the column by which the query results should be indexed by.
 * This can also be a callable (e.g. anonymous function) that returns the index value based on the given row data.
 * @return array
 */',
        'startLine' => 477,
        'endLine' => 489,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\ActiveRelationTrait',
        'implementingClassName' => 'yii\\db\\ActiveRelationTrait',
        'currentClassName' => 'yii\\db\\ActiveRelationTrait',
        'aliasName' => NULL,
      ),
      'prefixKeyColumns' => 
      array (
        'name' => 'prefixKeyColumns',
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
            'startLine' => 495,
            'endLine' => 495,
            'startColumn' => 39,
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
 * @param array $attributes the attributes to prefix
 * @return array
 */',
        'startLine' => 495,
        'endLine' => 518,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\ActiveRelationTrait',
        'implementingClassName' => 'yii\\db\\ActiveRelationTrait',
        'currentClassName' => 'yii\\db\\ActiveRelationTrait',
        'aliasName' => NULL,
      ),
      'filterByModels' => 
      array (
        'name' => 'filterByModels',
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
            'startLine' => 523,
            'endLine' => 523,
            'startColumn' => 37,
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
 * @param array $models
 */',
        'startLine' => 523,
        'endLine' => 581,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\ActiveRelationTrait',
        'implementingClassName' => 'yii\\db\\ActiveRelationTrait',
        'currentClassName' => 'yii\\db\\ActiveRelationTrait',
        'aliasName' => NULL,
      ),
      'getModelKey' => 
      array (
        'name' => 'getModelKey',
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
            'startLine' => 588,
            'endLine' => 588,
            'startColumn' => 34,
            'endColumn' => 39,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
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
            'startLine' => 588,
            'endLine' => 588,
            'startColumn' => 42,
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
 * @param ActiveRecordInterface|array $model
 * @param array $attributes
 * @return string|false
 */',
        'startLine' => 588,
        'endLine' => 600,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\ActiveRelationTrait',
        'implementingClassName' => 'yii\\db\\ActiveRelationTrait',
        'currentClassName' => 'yii\\db\\ActiveRelationTrait',
        'aliasName' => NULL,
      ),
      'normalizeModelKey' => 
      array (
        'name' => 'normalizeModelKey',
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
            'startLine' => 607,
            'endLine' => 607,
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
 * @param mixed $value raw key value. Since 2.0.40 non-string values must be convertible to string (like special
 * objects for cross-DBMS relations, for example: `|MongoId`).
 * @return string normalized key value.
 */',
        'startLine' => 607,
        'endLine' => 616,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\ActiveRelationTrait',
        'implementingClassName' => 'yii\\db\\ActiveRelationTrait',
        'currentClassName' => 'yii\\db\\ActiveRelationTrait',
        'aliasName' => NULL,
      ),
      'findJunctionRows' => 
      array (
        'name' => 'findJunctionRows',
        'parameters' => 
        array (
          'primaryModels' => 
          array (
            'name' => 'primaryModels',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 622,
            'endLine' => 622,
            'startColumn' => 39,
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
 * @param array $primaryModels either array of AR instances or arrays
 * @return array
 */',
        'startLine' => 622,
        'endLine' => 636,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 4,
        'namespace' => 'yii\\db',
        'declaringClassName' => 'yii\\db\\ActiveRelationTrait',
        'implementingClassName' => 'yii\\db\\ActiveRelationTrait',
        'currentClassName' => 'yii\\db\\ActiveRelationTrait',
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