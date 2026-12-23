<?php declare(strict_types = 1);

// osfsl-D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2-bootstrap5/src/ActiveForm.php-PHPStan\BetterReflection\Reflection\ReflectionClass-yii\bootstrap5\ActiveForm
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-583b1c38902caf620299b2198077d59f82160c227a60263ea7eeac637c9df06e-8.3.29-6.70.0.0',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'yii\\bootstrap5\\ActiveForm',
        'filename' => 'D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2-bootstrap5/src/ActiveForm.php',
      ),
    ),
    'namespace' => 'yii\\bootstrap5',
    'name' => 'yii\\bootstrap5\\ActiveForm',
    'shortName' => 'ActiveForm',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => '/**
 * A Bootstrap 5 enhanced version of [[\\yii\\widgets\\ActiveForm]].
 *
 * This class mainly adds the [[layout]] property to choose a Bootstrap 5 form layout.
 * So for example to render a horizontal form you would:
 *
 * ```php
 * use yii\\bootstrap5\\ActiveForm;
 *
 * $form = ActiveForm::begin([\'layout\' => \'horizontal\'])
 * ```
 *
 * This will set default values for the [[ActiveField]]
 * to render horizontal form fields. In particular the [[ActiveField::template|template]]
 * is set to `{label} {beginWrapper} {input} {error} {endWrapper} {hint}` and the
 * [[ActiveField::horizontalCssClasses|horizontalCssClasses]] are set to:
 *
 * ```php
 * [
 *     \'offset\' => \'offset-sm-3\',
 *     \'label\' => \'col-sm-3\',
 *     \'wrapper\' => \'col-sm-6\',
 *     \'error\' => \'\',
 *     \'hint\' => \'col-sm-3\',
 * ]
 * ```
 *
 * To get a different column layout in horizontal mode you can modify those options
 * through [[fieldConfig]]:
 *
 * ```php
 * $form = ActiveForm::begin([
 *     \'layout\' => \'horizontal\',
 *     \'fieldConfig\' => [
 *         \'template\' => "{label}\\n{beginWrapper}\\n{input}\\n{hint}\\n{error}\\n{endWrapper}",
 *         \'horizontalCssClasses\' => [
 *             \'label\' => \'col-sm-4\',
 *             \'offset\' => \'offset-sm-4\',
 *             \'wrapper\' => \'col-sm-8\',
 *             \'error\' => \'\',
 *             \'hint\' => \'\',
 *         ],
 *     ],
 * ]);
 * ```
 *
 * @see ActiveField for details on the [[fieldConfig]] options
 * @see https://getbootstrap.com/docs/5.1/components/forms/
 *
 * @author Michael Härtl <haertl.mike@gmail.com>
 * @author Simon Karlen <simi.albi@outlook.com>
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 67,
    'endLine' => 136,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => 'yii\\widgets\\ActiveForm',
    'implementsClassNames' => 
    array (
    ),
    'traitClassNames' => 
    array (
    ),
    'immediateConstants' => 
    array (
      'LAYOUT_DEFAULT' => 
      array (
        'declaringClassName' => 'yii\\bootstrap5\\ActiveForm',
        'implementingClassName' => 'yii\\bootstrap5\\ActiveForm',
        'name' => 'LAYOUT_DEFAULT',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '\'default\'',
          'attributes' => 
          array (
            'startLine' => 72,
            'endLine' => 72,
            'startTokenPos' => 44,
            'startFilePos' => 2055,
            'endTokenPos' => 44,
            'endFilePos' => 2063,
          ),
        ),
        'docComment' => '/**
 * Default form layout
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 72,
        'endLine' => 72,
        'startColumn' => 5,
        'endColumn' => 44,
      ),
      'LAYOUT_HORIZONTAL' => 
      array (
        'declaringClassName' => 'yii\\bootstrap5\\ActiveForm',
        'implementingClassName' => 'yii\\bootstrap5\\ActiveForm',
        'name' => 'LAYOUT_HORIZONTAL',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '\'horizontal\'',
          'attributes' => 
          array (
            'startLine' => 76,
            'endLine' => 76,
            'startTokenPos' => 57,
            'startFilePos' => 2153,
            'endTokenPos' => 57,
            'endFilePos' => 2164,
          ),
        ),
        'docComment' => '/**
 * Horizontal form layout
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 76,
        'endLine' => 76,
        'startColumn' => 5,
        'endColumn' => 50,
      ),
      'LAYOUT_INLINE' => 
      array (
        'declaringClassName' => 'yii\\bootstrap5\\ActiveForm',
        'implementingClassName' => 'yii\\bootstrap5\\ActiveForm',
        'name' => 'LAYOUT_INLINE',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '\'inline\'',
          'attributes' => 
          array (
            'startLine' => 80,
            'endLine' => 80,
            'startTokenPos' => 70,
            'startFilePos' => 2246,
            'endTokenPos' => 70,
            'endFilePos' => 2253,
          ),
        ),
        'docComment' => '/**
 * Inline form layout
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 80,
        'endLine' => 80,
        'startColumn' => 5,
        'endColumn' => 42,
      ),
      'LAYOUT_FLOATING' => 
      array (
        'declaringClassName' => 'yii\\bootstrap5\\ActiveForm',
        'implementingClassName' => 'yii\\bootstrap5\\ActiveForm',
        'name' => 'LAYOUT_FLOATING',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '\'floating\'',
          'attributes' => 
          array (
            'startLine' => 84,
            'endLine' => 84,
            'startTokenPos' => 83,
            'startFilePos' => 2346,
            'endTokenPos' => 83,
            'endFilePos' => 2355,
          ),
        ),
        'docComment' => '/**
 * Floating labels form layout
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 84,
        'endLine' => 84,
        'startColumn' => 5,
        'endColumn' => 46,
      ),
    ),
    'immediateProperties' => 
    array (
      'fieldClass' => 
      array (
        'declaringClassName' => 'yii\\bootstrap5\\ActiveForm',
        'implementingClassName' => 'yii\\bootstrap5\\ActiveForm',
        'name' => 'fieldClass',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\yii\\bootstrap5\\ActiveField::class',
          'attributes' => 
          array (
            'startLine' => 90,
            'endLine' => 90,
            'startTokenPos' => 94,
            'startFilePos' => 2526,
            'endTokenPos' => 96,
            'endFilePos' => 2543,
          ),
        ),
        'docComment' => '/**
 * @var string the default field class name when calling [[field()]] to create a new field.
 * @see fieldConfig
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 90,
        'endLine' => 90,
        'startColumn' => 5,
        'endColumn' => 44,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'options' => 
      array (
        'declaringClassName' => 'yii\\bootstrap5\\ActiveForm',
        'implementingClassName' => 'yii\\bootstrap5\\ActiveForm',
        'name' => 'options',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[]',
          'attributes' => 
          array (
            'startLine' => 94,
            'endLine' => 94,
            'startTokenPos' => 107,
            'startFilePos' => 2657,
            'endTokenPos' => 108,
            'endFilePos' => 2658,
          ),
        ),
        'docComment' => '/**
 * @var array HTML attributes for the form tag. Default is `[]`.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 94,
        'endLine' => 94,
        'startColumn' => 5,
        'endColumn' => 25,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'layout' => 
      array (
        'declaringClassName' => 'yii\\bootstrap5\\ActiveForm',
        'implementingClassName' => 'yii\\bootstrap5\\ActiveForm',
        'name' => 'layout',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => 'self::LAYOUT_DEFAULT',
          'attributes' => 
          array (
            'startLine' => 102,
            'endLine' => 102,
            'startTokenPos' => 119,
            'startFilePos' => 3120,
            'endTokenPos' => 121,
            'endFilePos' => 3139,
          ),
        ),
        'docComment' => '/**
 * @var string the form layout. Either [[LAYOUT_DEFAULT]], [[LAYOUT_HORIZONTAL]] or [[LAYOUT_INLINE]].
 * By choosing a layout, an appropriate default field configuration is applied. This will
 * render the form fields with slightly different markup for each layout. You can
 * override these defaults through [[fieldConfig]].
 * @see ActiveField for details on Bootstrap 5 field configuration
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 102,
        'endLine' => 102,
        'startColumn' => 5,
        'endColumn' => 42,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'errorCssClass' => 
      array (
        'declaringClassName' => 'yii\\bootstrap5\\ActiveForm',
        'implementingClassName' => 'yii\\bootstrap5\\ActiveForm',
        'name' => 'errorCssClass',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\'is-invalid\'',
          'attributes' => 
          array (
            'startLine' => 106,
            'endLine' => 106,
            'startTokenPos' => 132,
            'startFilePos' => 3310,
            'endTokenPos' => 132,
            'endFilePos' => 3321,
          ),
        ),
        'docComment' => '/**
 * @var string the CSS class that is added to a field container when the associated attribute has validation error.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 106,
        'endLine' => 106,
        'startColumn' => 5,
        'endColumn' => 41,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'successCssClass' => 
      array (
        'declaringClassName' => 'yii\\bootstrap5\\ActiveForm',
        'implementingClassName' => 'yii\\bootstrap5\\ActiveForm',
        'name' => 'successCssClass',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\'is-valid\'',
          'attributes' => 
          array (
            'startLine' => 107,
            'endLine' => 107,
            'startTokenPos' => 141,
            'startFilePos' => 3355,
            'endTokenPos' => 141,
            'endFilePos' => 3364,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 107,
        'endLine' => 107,
        'startColumn' => 5,
        'endColumn' => 41,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'errorSummaryCssClass' => 
      array (
        'declaringClassName' => 'yii\\bootstrap5\\ActiveForm',
        'implementingClassName' => 'yii\\bootstrap5\\ActiveForm',
        'name' => 'errorSummaryCssClass',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\'alert alert-danger\'',
          'attributes' => 
          array (
            'startLine' => 108,
            'endLine' => 108,
            'startTokenPos' => 150,
            'startFilePos' => 3403,
            'endTokenPos' => 150,
            'endFilePos' => 3422,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 108,
        'endLine' => 108,
        'startColumn' => 5,
        'endColumn' => 56,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'validationStateOn' => 
      array (
        'declaringClassName' => 'yii\\bootstrap5\\ActiveForm',
        'implementingClassName' => 'yii\\bootstrap5\\ActiveForm',
        'name' => 'validationStateOn',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => 'self::VALIDATION_STATE_ON_INPUT',
          'attributes' => 
          array (
            'startLine' => 109,
            'endLine' => 109,
            'startTokenPos' => 159,
            'startFilePos' => 3458,
            'endTokenPos' => 161,
            'endFilePos' => 3488,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 109,
        'endLine' => 109,
        'startColumn' => 5,
        'endColumn' => 64,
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
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'void',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @throws InvalidConfigException
 */',
        'startLine' => 115,
        'endLine' => 127,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\bootstrap5',
        'declaringClassName' => 'yii\\bootstrap5\\ActiveForm',
        'implementingClassName' => 'yii\\bootstrap5\\ActiveForm',
        'currentClassName' => 'yii\\bootstrap5\\ActiveForm',
        'aliasName' => NULL,
      ),
      'field' => 
      array (
        'name' => 'field',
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
            'startLine' => 132,
            'endLine' => 132,
            'startColumn' => 27,
            'endColumn' => 32,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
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
            'startLine' => 132,
            'endLine' => 132,
            'startColumn' => 35,
            'endColumn' => 44,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
          'options' => 
          array (
            'name' => 'options',
            'default' => 
            array (
              'code' => '[]',
              'attributes' => 
              array (
                'startLine' => 132,
                'endLine' => 132,
                'startTokenPos' => 303,
                'startFilePos' => 4172,
                'endTokenPos' => 304,
                'endFilePos' => 4173,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 132,
            'endLine' => 132,
            'startColumn' => 47,
            'endColumn' => 59,
            'parameterIndex' => 2,
            'isOptional' => true,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'yii\\bootstrap5\\ActiveField',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @return ActiveField|\\yii\\widgets\\ActiveField
 */',
        'startLine' => 132,
        'endLine' => 135,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\bootstrap5',
        'declaringClassName' => 'yii\\bootstrap5\\ActiveForm',
        'implementingClassName' => 'yii\\bootstrap5\\ActiveForm',
        'currentClassName' => 'yii\\bootstrap5\\ActiveForm',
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