<?php declare(strict_types = 1);

// osfsl-D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2/test/ActiveFixture.php-PHPStan\BetterReflection\Reflection\ReflectionClass-yii\test\ActiveFixture
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-55706266b5cbc7092b1b0d337a367c654bde4edf3dcbca94b3975a0ce430c0ce-8.3.29-6.70.0.0',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'yii\\test\\ActiveFixture',
        'filename' => 'D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2/test/ActiveFixture.php',
      ),
    ),
    'namespace' => 'yii\\test',
    'name' => 'yii\\test\\ActiveFixture',
    'shortName' => 'ActiveFixture',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => '/**
 * ActiveFixture represents a fixture backed up by a [[modelClass|ActiveRecord class]] or a [[tableName|database table]].
 *
 * Either [[modelClass]] or [[tableName]] must be set. You should also provide fixture data in the file
 * specified by [[dataFile]] or overriding [[getData()]] if you want to use code to generate the fixture data.
 *
 * When the fixture is being loaded, it will first call [[resetTable()]] to remove any existing data in the table.
 * It will then populate the table with the data returned by [[getData()]].
 *
 * After the fixture is loaded, you can access the loaded data via the [[data]] property. If you set [[modelClass]],
 * you will also be able to retrieve an instance of [[modelClass]] with the populated data via [[getModel()]].
 *
 * For more details and usage information on ActiveFixture, see the [guide article on fixtures](guide:test-fixtures).
 *
 * @property-read TableSchema $tableSchema The schema information of the database table associated with this
 * fixture.
 *
 * @author Qiang Xue <qiang.xue@gmail.com>
 * @since 2.0
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 34,
    'endLine' => 165,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => 'yii\\test\\BaseActiveFixture',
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
      'tableName' => 
      array (
        'declaringClassName' => 'yii\\test\\ActiveFixture',
        'implementingClassName' => 'yii\\test\\ActiveFixture',
        'name' => 'tableName',
        'modifiers' => 1,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var string|null the name of the database table that this fixture is about. If this property is not set,
 * the table name will be determined via [[modelClass]].
 * @see modelClass
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 41,
        'endLine' => 41,
        'startColumn' => 5,
        'endColumn' => 22,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'dataFile' => 
      array (
        'declaringClassName' => 'yii\\test\\ActiveFixture',
        'implementingClassName' => 'yii\\test\\ActiveFixture',
        'name' => 'dataFile',
        'modifiers' => 1,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var string|bool|null the file path or [path alias](guide:concept-aliases) of the data file that contains the fixture data
 * to be returned by [[getData()]]. If this is not set, it will default to `FixturePath/data/TableName.php`,
 * where `FixturePath` stands for the directory containing this fixture class, and `TableName` stands for the
 * name of the table associated with this fixture. You can set this property to be false to prevent loading any data.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 48,
        'endLine' => 48,
        'startColumn' => 5,
        'endColumn' => 21,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      '_table' => 
      array (
        'declaringClassName' => 'yii\\test\\ActiveFixture',
        'implementingClassName' => 'yii\\test\\ActiveFixture',
        'name' => '_table',
        'modifiers' => 4,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var TableSchema the table schema for the table associated with this fixture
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
    ),
    'immediateMethods' => 
    array (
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
 * {@inheritdoc}
 */',
        'startLine' => 59,
        'endLine' => 70,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\test',
        'declaringClassName' => 'yii\\test\\ActiveFixture',
        'implementingClassName' => 'yii\\test\\ActiveFixture',
        'currentClassName' => 'yii\\test\\ActiveFixture',
        'aliasName' => NULL,
      ),
      'load' => 
      array (
        'name' => 'load',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Loads the fixture.
 *
 * It populate the table with the data returned by [[getData()]].
 *
 * If you override this method, you should consider calling the parent implementation
 * so that the data returned by [[getData()]] can be populated into the table.
 */',
        'startLine' => 80,
        'endLine' => 91,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\test',
        'declaringClassName' => 'yii\\test\\ActiveFixture',
        'implementingClassName' => 'yii\\test\\ActiveFixture',
        'currentClassName' => 'yii\\test\\ActiveFixture',
        'aliasName' => NULL,
      ),
      'getData' => 
      array (
        'name' => 'getData',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns the fixture data.
 *
 * The default implementation will try to return the fixture data by including the external file specified by [[dataFile]].
 * The file should return an array of data rows (column name => column value), each corresponding to a row in the table.
 *
 * If the data file does not exist, an empty array will be returned.
 *
 * @return array the data rows to be inserted into the database table.
 */',
        'startLine' => 103,
        'endLine' => 116,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'yii\\test',
        'declaringClassName' => 'yii\\test\\ActiveFixture',
        'implementingClassName' => 'yii\\test\\ActiveFixture',
        'currentClassName' => 'yii\\test\\ActiveFixture',
        'aliasName' => NULL,
      ),
      'unload' => 
      array (
        'name' => 'unload',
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
        'startLine' => 121,
        'endLine' => 125,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\test',
        'declaringClassName' => 'yii\\test\\ActiveFixture',
        'implementingClassName' => 'yii\\test\\ActiveFixture',
        'currentClassName' => 'yii\\test\\ActiveFixture',
        'aliasName' => NULL,
      ),
      'resetTable' => 
      array (
        'name' => 'resetTable',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Removes all existing data from the specified table and resets sequence number to 1 (if any).
 * This method is called before populating fixture data into the table associated with this fixture.
 */',
        'startLine' => 131,
        'endLine' => 138,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'yii\\test',
        'declaringClassName' => 'yii\\test\\ActiveFixture',
        'implementingClassName' => 'yii\\test\\ActiveFixture',
        'currentClassName' => 'yii\\test\\ActiveFixture',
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
 * @return TableSchema the schema information of the database table associated with this fixture.
 * @throws \\yii\\base\\InvalidConfigException if the table does not exist
 */',
        'startLine' => 144,
        'endLine' => 164,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\test',
        'declaringClassName' => 'yii\\test\\ActiveFixture',
        'implementingClassName' => 'yii\\test\\ActiveFixture',
        'currentClassName' => 'yii\\test\\ActiveFixture',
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