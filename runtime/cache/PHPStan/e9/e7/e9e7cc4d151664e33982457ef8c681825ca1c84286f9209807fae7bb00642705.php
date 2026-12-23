<?php declare(strict_types = 1);

// osfsl-D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2/test/FileFixtureTrait.php-PHPStan\BetterReflection\Reflection\ReflectionClass-yii\test\FileFixtureTrait
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-6c6019d3e0ca9aaf5b1060b56676065c04f22b9092b73ed10263a5de9fffff1a-8.3.29-6.70.0.0',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'yii\\test\\FileFixtureTrait',
        'filename' => 'D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2/test/FileFixtureTrait.php',
      ),
    ),
    'namespace' => 'yii\\test',
    'name' => 'yii\\test\\FileFixtureTrait',
    'shortName' => 'FileFixtureTrait',
    'isInterface' => false,
    'isTrait' => true,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => '/**
 * FileFixtureTrait provides functionalities for loading data fixture from file.
 *
 * @author Leandro Guindani Gehlen <leandrogehlen@gmail.com>
 * @since 2.0.14
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 19,
    'endLine' => 63,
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
      'dataDirectory' => 
      array (
        'declaringClassName' => 'yii\\test\\FileFixtureTrait',
        'implementingClassName' => 'yii\\test\\FileFixtureTrait',
        'name' => 'dataDirectory',
        'modifiers' => 1,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var string the directory path or [path alias](guide:concept-aliases) that contains the fixture data
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 24,
        'endLine' => 24,
        'startColumn' => 5,
        'endColumn' => 26,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'dataFile' => 
      array (
        'declaringClassName' => 'yii\\test\\FileFixtureTrait',
        'implementingClassName' => 'yii\\test\\FileFixtureTrait',
        'name' => 'dataFile',
        'modifiers' => 1,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var string|bool|null the file path or [path alias](guide:concept-aliases) of the data file that contains the fixture data
 * to be returned by [[getData()]]. You can set this property to be false to prevent loading any data.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 29,
        'endLine' => 29,
        'startColumn' => 5,
        'endColumn' => 21,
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
      'loadData' => 
      array (
        'name' => 'loadData',
        'parameters' => 
        array (
          'file' => 
          array (
            'name' => 'file',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 42,
            'endLine' => 42,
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
                'startLine' => 42,
                'endLine' => 42,
                'startTokenPos' => 55,
                'startFilePos' => 1529,
                'endTokenPos' => 55,
                'endFilePos' => 1532,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 42,
            'endLine' => 42,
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
 * Returns the fixture data.
 *
 * The default implementation will try to return the fixture data by including the external file specified by [[dataFile]].
 * The file should return the data array that will be stored in [[data]] after inserting into the database.
 *
 * @param string $file the data file path
 * @param bool $throwException whether to throw exception if fixture data file does not exist.
 * @return array the data to be put into the database
 * @throws InvalidConfigException if the specified data file does not exist.
 */',
        'startLine' => 42,
        'endLine' => 62,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'yii\\test',
        'declaringClassName' => 'yii\\test\\FileFixtureTrait',
        'implementingClassName' => 'yii\\test\\FileFixtureTrait',
        'currentClassName' => 'yii\\test\\FileFixtureTrait',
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