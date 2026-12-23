<?php declare(strict_types = 1);

// osfsl-D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2-bootstrap5/src/ActiveField.php-PHPStan\BetterReflection\Reflection\ReflectionClass-yii\bootstrap5\ActiveField
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-0ea9810612705330852925ac451f0ec0618c74d308a5be19e2f58b79e868d2c4-8.3.29-6.70.0.0',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'yii\\bootstrap5\\ActiveField',
        'filename' => 'D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2-bootstrap5/src/ActiveField.php',
      ),
    ),
    'namespace' => 'yii\\bootstrap5',
    'name' => 'yii\\bootstrap5\\ActiveField',
    'shortName' => 'ActiveField',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => '/**
 * A Bootstrap 5 enhanced version of [[\\yii\\widgets\\ActiveField]].
 *
 * This class adds some useful features to [[\\yii\\widgets\\ActiveField|ActiveField]] to render all
 * sorts of Bootstrap 5 form fields in different form layouts:
 *
 * - [[inputTemplate]] is an optional template to render complex inputs, for example input groups
 * - [[horizontalCssClasses]] defines the CSS grid classes to add to label, wrapper, error and hint
 *   in horizontal forms
 * - [[inline]]/[[inline()]] is used to render inline [[checkboxList()]] and [[radioList()]]
 * - [[enableError]] can be set to `false` to disable to the error
 * - [[enableLabel]] can be set to `false` to disable to the label
 * - [[label()]] can be used with a `bool` argument to enable/disable the label
 *
 * There are also some new placeholders that you can use in the [[template]] configuration:
 *
 * - `{beginLabel}`: the opening label tag
 * - `{labelTitle}`: the label title for use with `{beginLabel}`/`{endLabel}`
 * - `{endLabel}`: the closing label tag
 * - `{beginWrapper}`: the opening wrapper tag
 * - `{endWrapper}`: the closing wrapper tag
 *
 * The wrapper tag is only used for some layouts and form elements.
 *
 * Note that some elements use slightly different defaults for [[template]] and other options.
 * You may want to override those predefined templates for checkboxes, radio buttons, checkboxLists
 * and radioLists in the [[\\yii\\widgets\\ActiveForm::fieldConfig|fieldConfig]] of the
 * [[\\yii\\widgets\\ActiveForm]]:
 *
 * - [[checkTemplate]] the default template for checkboxes and radios
 * - [[radioTemplate]] the template for radio buttons in default layout
 * - [[checkHorizontalTemplate]] the template for checkboxes in horizontal layout
 * - [[radioHorizontalTemplate]] the template for radio buttons in horizontal layout
 * - [[checkEnclosedTemplate]] the template for checkboxes and radios enclosed by label
 *
 * Example:
 *
 * ```php
 * use yii\\bootstrap5\\ActiveForm;
 *
 * $form = ActiveForm::begin([\'layout\' => \'horizontal\']);
 *
 * // Form field without label
 * echo $form->field($model, \'demo\', [
 *     \'inputOptions\' => [
 *         \'placeholder\' => $model->getAttributeLabel(\'demo\'),
 *     ],
 * ])->label(false);
 *
 * // Inline radio list
 * echo $form->field($model, \'demo\')->inline()->radioList($items);
 *
 * // Control sizing in horizontal mode
 * echo $form->field($model, \'demo\', [
 *     \'horizontalCssClasses\' => [
 *         \'wrapper\' => \'col-sm-2\',
 *     ]
 * ]);
 *
 * // With \'default\' layout you would use \'template\' to size a specific field:
 * echo $form->field($model, \'demo\', [
 *     \'template\' => \'{label} <div class="row"><div class="col-sm-4">{input}{error}{hint}</div></div>\'
 * ]);
 *
 * // Input group
 * echo $form->field($model, \'demo\', [
 *     \'inputTemplate\' => \'<div class="input-group"><div class="input-group-prepend">
 *         <span class="input-group-text">@</span>
 *     </div>{input}</div>\',
 * ]);
 *
 * ActiveForm::end();
 * ```
 *
 * @see ActiveForm
 * @see https://getbootstrap.com/docs/5.1/components/forms/
 *
 * @author Michael Härtl <haertl.mike@gmail.com>
 * @author Simon Karlen <simi.albi@outlook.com>
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 94,
    'endLine' => 659,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => 'yii\\widgets\\ActiveField',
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
      'inline' => 
      array (
        'declaringClassName' => 'yii\\bootstrap5\\ActiveField',
        'implementingClassName' => 'yii\\bootstrap5\\ActiveField',
        'name' => 'inline',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => 'false',
          'attributes' => 
          array (
            'startLine' => 99,
            'endLine' => 99,
            'startTokenPos' => 42,
            'startFilePos' => 3676,
            'endTokenPos' => 42,
            'endFilePos' => 3680,
          ),
        ),
        'docComment' => '/**
 * @var bool whether to render [[checkboxList()]] and [[radioList()]] inline.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 99,
        'endLine' => 99,
        'startColumn' => 5,
        'endColumn' => 27,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'inputTemplate' => 
      array (
        'declaringClassName' => 'yii\\bootstrap5\\ActiveField',
        'implementingClassName' => 'yii\\bootstrap5\\ActiveField',
        'name' => 'inputTemplate',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => 'null',
          'attributes' => 
          array (
            'startLine' => 103,
            'endLine' => 103,
            'startTokenPos' => 53,
            'startFilePos' => 3817,
            'endTokenPos' => 53,
            'endFilePos' => 3820,
          ),
        ),
        'docComment' => '/**
 * @var string|null optional template to render the `{input}` placeholder content
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 103,
        'endLine' => 103,
        'startColumn' => 5,
        'endColumn' => 33,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'wrapperOptions' => 
      array (
        'declaringClassName' => 'yii\\bootstrap5\\ActiveField',
        'implementingClassName' => 'yii\\bootstrap5\\ActiveField',
        'name' => 'wrapperOptions',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[]',
          'attributes' => 
          array (
            'startLine' => 107,
            'endLine' => 107,
            'startTokenPos' => 64,
            'startFilePos' => 3960,
            'endTokenPos' => 65,
            'endFilePos' => 3961,
          ),
        ),
        'docComment' => '/**
 * @var array options for the wrapper tag, used in the `{beginWrapper}` placeholder
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 107,
        'endLine' => 107,
        'startColumn' => 5,
        'endColumn' => 32,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'options' => 
      array (
        'declaringClassName' => 'yii\\bootstrap5\\ActiveField',
        'implementingClassName' => 'yii\\bootstrap5\\ActiveField',
        'name' => 'options',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[\'class\' => [\'widget\' => \'mb-3\']]',
          'attributes' => 
          array (
            'startLine' => 108,
            'endLine' => 112,
            'startTokenPos' => 74,
            'startFilePos' => 3987,
            'endTokenPos' => 92,
            'endFilePos' => 4061,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 108,
        'endLine' => 112,
        'startColumn' => 5,
        'endColumn' => 6,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'inputOptions' => 
      array (
        'declaringClassName' => 'yii\\bootstrap5\\ActiveField',
        'implementingClassName' => 'yii\\bootstrap5\\ActiveField',
        'name' => 'inputOptions',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[\'class\' => [\'widget\' => \'form-control\']]',
          'attributes' => 
          array (
            'startLine' => 113,
            'endLine' => 117,
            'startTokenPos' => 101,
            'startFilePos' => 4092,
            'endTokenPos' => 119,
            'endFilePos' => 4174,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 113,
        'endLine' => 117,
        'startColumn' => 5,
        'endColumn' => 6,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'checkOptions' => 
      array (
        'declaringClassName' => 'yii\\bootstrap5\\ActiveField',
        'implementingClassName' => 'yii\\bootstrap5\\ActiveField',
        'name' => 'checkOptions',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[\'class\' => [\'widget\' => \'form-check-input\'], \'labelOptions\' => [\'class\' => [\'widget\' => \'form-check-label\']]]',
          'attributes' => 
          array (
            'startLine' => 127,
            'endLine' => 136,
            'startTokenPos' => 130,
            'startFilePos' => 4683,
            'endTokenPos' => 173,
            'endFilePos' => 4901,
          ),
        ),
        'docComment' => '/**
 * @var array the default options for the input checkboxes. The parameter passed to individual
 * input methods (e.g. [[checkbox()]]) will be merged with this property when rendering the input tag.
 *
 * If you set a custom `id` for the input element, you may need to adjust the [[$selectors]] accordingly.
 *
 * @see \\yii\\helpers\\Html::renderTagAttributes() for details on how attributes are being rendered.
 * @since 2.0.7
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 127,
        'endLine' => 136,
        'startColumn' => 5,
        'endColumn' => 6,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'radioOptions' => 
      array (
        'declaringClassName' => 'yii\\bootstrap5\\ActiveField',
        'implementingClassName' => 'yii\\bootstrap5\\ActiveField',
        'name' => 'radioOptions',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[\'class\' => [\'widget\' => \'form-check-input\'], \'labelOptions\' => [\'class\' => [\'widget\' => \'form-check-label\']]]',
          'attributes' => 
          array (
            'startLine' => 146,
            'endLine' => 155,
            'startTokenPos' => 184,
            'startFilePos' => 5403,
            'endTokenPos' => 227,
            'endFilePos' => 5621,
          ),
        ),
        'docComment' => '/**
 * @var array the default options for the input radios. The parameter passed to individual
 * input methods (e.g. [[radio()]]) will be merged with this property when rendering the input tag.
 *
 * If you set a custom `id` for the input element, you may need to adjust the [[$selectors]] accordingly.
 *
 * @see \\yii\\helpers\\Html::renderTagAttributes() for details on how attributes are being rendered.
 * @since 2.0.7
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 146,
        'endLine' => 155,
        'startColumn' => 5,
        'endColumn' => 6,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'errorOptions' => 
      array (
        'declaringClassName' => 'yii\\bootstrap5\\ActiveField',
        'implementingClassName' => 'yii\\bootstrap5\\ActiveField',
        'name' => 'errorOptions',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[\'class\' => \'invalid-feedback\']',
          'attributes' => 
          array (
            'startLine' => 156,
            'endLine' => 158,
            'startTokenPos' => 236,
            'startFilePos' => 5652,
            'endTokenPos' => 245,
            'endFilePos' => 5699,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 156,
        'endLine' => 158,
        'startColumn' => 5,
        'endColumn' => 6,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'labelOptions' => 
      array (
        'declaringClassName' => 'yii\\bootstrap5\\ActiveField',
        'implementingClassName' => 'yii\\bootstrap5\\ActiveField',
        'name' => 'labelOptions',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[\'class\' => [\'widget\' => \'form-label\']]',
          'attributes' => 
          array (
            'startLine' => 159,
            'endLine' => 163,
            'startTokenPos' => 254,
            'startFilePos' => 5730,
            'endTokenPos' => 272,
            'endFilePos' => 5810,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 159,
        'endLine' => 163,
        'startColumn' => 5,
        'endColumn' => 6,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'hintOptions' => 
      array (
        'declaringClassName' => 'yii\\bootstrap5\\ActiveField',
        'implementingClassName' => 'yii\\bootstrap5\\ActiveField',
        'name' => 'hintOptions',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[\'class\' => [\'widget\' => \'form-text\', \'text-muted\'], \'tag\' => \'div\']',
          'attributes' => 
          array (
            'startLine' => 164,
            'endLine' => 170,
            'startTokenPos' => 281,
            'startFilePos' => 5840,
            'endTokenPos' => 309,
            'endFilePos' => 5971,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 164,
        'endLine' => 170,
        'startColumn' => 5,
        'endColumn' => 6,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'horizontalCssClasses' => 
      array (
        'declaringClassName' => 'yii\\bootstrap5\\ActiveField',
        'implementingClassName' => 'yii\\bootstrap5\\ActiveField',
        'name' => 'horizontalCssClasses',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[]',
          'attributes' => 
          array (
            'startLine' => 179,
            'endLine' => 179,
            'startTokenPos' => 320,
            'startFilePos' => 6384,
            'endTokenPos' => 321,
            'endFilePos' => 6385,
          ),
        ),
        'docComment' => '/**
 * @var null|array CSS grid classes for horizontal layout. This must be an array with these keys:
 *  - \'offset\' the offset grid class to append to the wrapper if no label is rendered
 *  - \'label\' the label grid class
 *  - \'wrapper\' the wrapper grid class
 *  - \'error\' the error grid class
 *  - \'hint\' the hint grid class
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 179,
        'endLine' => 179,
        'startColumn' => 5,
        'endColumn' => 38,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'checkTemplate' => 
      array (
        'declaringClassName' => 'yii\\bootstrap5\\ActiveField',
        'implementingClassName' => 'yii\\bootstrap5\\ActiveField',
        'name' => 'checkTemplate',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '"<div class=\\"form-check\\">\\n{input}\\n{label}\\n{error}\\n{hint}\\n</div>"',
          'attributes' => 
          array (
            'startLine' => 183,
            'endLine' => 183,
            'startTokenPos' => 332,
            'startFilePos' => 6501,
            'endTokenPos' => 332,
            'endFilePos' => 6571,
          ),
        ),
        'docComment' => '/**
 * @var string the template for checkboxes in default layout
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 183,
        'endLine' => 183,
        'startColumn' => 5,
        'endColumn' => 100,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'switchTemplate' => 
      array (
        'declaringClassName' => 'yii\\bootstrap5\\ActiveField',
        'implementingClassName' => 'yii\\bootstrap5\\ActiveField',
        'name' => 'switchTemplate',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '"<div class=\\"form-check form-switch\\">\\n{input}\\n{label}\\n{error}\\n{hint}\\n</div>"',
          'attributes' => 
          array (
            'startLine' => 187,
            'endLine' => 187,
            'startTokenPos' => 343,
            'startFilePos' => 6705,
            'endTokenPos' => 343,
            'endFilePos' => 6787,
          ),
        ),
        'docComment' => '/**
 * @var string the template forswitches (custom checkboxes) in default layout
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 187,
        'endLine' => 187,
        'startColumn' => 5,
        'endColumn' => 113,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'radioTemplate' => 
      array (
        'declaringClassName' => 'yii\\bootstrap5\\ActiveField',
        'implementingClassName' => 'yii\\bootstrap5\\ActiveField',
        'name' => 'radioTemplate',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '"<div class=\\"form-check\\">\\n{input}\\n{label}\\n{error}\\n{hint}\\n</div>"',
          'attributes' => 
          array (
            'startLine' => 192,
            'endLine' => 192,
            'startTokenPos' => 354,
            'startFilePos' => 6920,
            'endTokenPos' => 354,
            'endFilePos' => 6990,
          ),
        ),
        'docComment' => '/**
 * @var string the template for radios in default layout
 * @since 2.0.5
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 192,
        'endLine' => 192,
        'startColumn' => 5,
        'endColumn' => 100,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'checkHorizontalTemplate' => 
      array (
        'declaringClassName' => 'yii\\bootstrap5\\ActiveField',
        'implementingClassName' => 'yii\\bootstrap5\\ActiveField',
        'name' => 'checkHorizontalTemplate',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '"{beginWrapper}\\n<div class=\\"form-check\\">\\n{input}\\n{label}\\n{error}\\n{hint}\\n</div>\\n{endWrapper}"',
          'attributes' => 
          array (
            'startLine' => 196,
            'endLine' => 196,
            'startTokenPos' => 365,
            'startFilePos' => 7130,
            'endTokenPos' => 365,
            'endFilePos' => 7230,
          ),
        ),
        'docComment' => '/**
 * @var string the template for checkboxes and radios in horizontal layout
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 196,
        'endLine' => 196,
        'startColumn' => 5,
        'endColumn' => 140,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'switchHorizontalTemplate' => 
      array (
        'declaringClassName' => 'yii\\bootstrap5\\ActiveField',
        'implementingClassName' => 'yii\\bootstrap5\\ActiveField',
        'name' => 'switchHorizontalTemplate',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '"{beginWrapper}\\n<div class=\\"form-check form-switch\\">\\n{input}\\n{label}\\n{error}\\n{hint}\\n</div>\\n{endWrapper}"',
          'attributes' => 
          array (
            'startLine' => 200,
            'endLine' => 200,
            'startTokenPos' => 376,
            'startFilePos' => 7378,
            'endTokenPos' => 376,
            'endFilePos' => 7490,
          ),
        ),
        'docComment' => '/**
 * @var string the template for switches (custom checkboxes) in horizontal layout
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 200,
        'endLine' => 200,
        'startColumn' => 5,
        'endColumn' => 153,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'radioHorizontalTemplate' => 
      array (
        'declaringClassName' => 'yii\\bootstrap5\\ActiveField',
        'implementingClassName' => 'yii\\bootstrap5\\ActiveField',
        'name' => 'radioHorizontalTemplate',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '"{beginWrapper}\\n<div class=\\"form-check\\">\\n{input}\\n{label}\\n{error}\\n{hint}\\n</div>\\n{endWrapper}"',
          'attributes' => 
          array (
            'startLine' => 205,
            'endLine' => 205,
            'startTokenPos' => 387,
            'startFilePos' => 7651,
            'endTokenPos' => 387,
            'endFilePos' => 7751,
          ),
        ),
        'docComment' => '/**
 * @var string the template for checkboxes and radios in horizontal layout
 * @since 2.0.5
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 205,
        'endLine' => 205,
        'startColumn' => 5,
        'endColumn' => 140,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'checkEnclosedTemplate' => 
      array (
        'declaringClassName' => 'yii\\bootstrap5\\ActiveField',
        'implementingClassName' => 'yii\\bootstrap5\\ActiveField',
        'name' => 'checkEnclosedTemplate',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '"<div class=\\"form-check\\">\\n{beginLabel}\\n{input}\\n{labelTitle}\\n{endLabel}\\n{error}\\n{hint}\\n</div>"',
          'attributes' => 
          array (
            'startLine' => 209,
            'endLine' => 209,
            'startTokenPos' => 398,
            'startFilePos' => 7906,
            'endTokenPos' => 398,
            'endFilePos' => 8007,
          ),
        ),
        'docComment' => '/**
 * @var string the `enclosed by label` template for checkboxes and radios in default layout
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 209,
        'endLine' => 209,
        'startColumn' => 5,
        'endColumn' => 139,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'switchEnclosedTemplate' => 
      array (
        'declaringClassName' => 'yii\\bootstrap5\\ActiveField',
        'implementingClassName' => 'yii\\bootstrap5\\ActiveField',
        'name' => 'switchEnclosedTemplate',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '"<div class=\\"form-check form-switch\\">\\n{beginLabel}\\n{input}\\n{labelTitle}\\n{endLabel}\\n{error}\\n{hint}\\n</div>"',
          'attributes' => 
          array (
            'startLine' => 213,
            'endLine' => 213,
            'startTokenPos' => 409,
            'startFilePos' => 8170,
            'endTokenPos' => 409,
            'endFilePos' => 8283,
          ),
        ),
        'docComment' => '/**
 * @var string tthe `enclosed by label` template for switches(custom checkboxes) in default layout
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 213,
        'endLine' => 213,
        'startColumn' => 5,
        'endColumn' => 152,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'enableError' => 
      array (
        'declaringClassName' => 'yii\\bootstrap5\\ActiveField',
        'implementingClassName' => 'yii\\bootstrap5\\ActiveField',
        'name' => 'enableError',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => 'true',
          'attributes' => 
          array (
            'startLine' => 217,
            'endLine' => 217,
            'startTokenPos' => 420,
            'startFilePos' => 8424,
            'endTokenPos' => 420,
            'endFilePos' => 8427,
          ),
        ),
        'docComment' => '/**
 * @var bool whether to render the error. Default is `true` except for layout `inline`.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 217,
        'endLine' => 217,
        'startColumn' => 5,
        'endColumn' => 31,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'enableLabel' => 
      array (
        'declaringClassName' => 'yii\\bootstrap5\\ActiveField',
        'implementingClassName' => 'yii\\bootstrap5\\ActiveField',
        'name' => 'enableLabel',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => 'true',
          'attributes' => 
          array (
            'startLine' => 221,
            'endLine' => 221,
            'startTokenPos' => 431,
            'startFilePos' => 8541,
            'endTokenPos' => 431,
            'endFilePos' => 8544,
          ),
        ),
        'docComment' => '/**
 * @var bool whether to render the label. Default is `true`.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 221,
        'endLine' => 221,
        'startColumn' => 5,
        'endColumn' => 31,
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
      '__construct' => 
      array (
        'name' => '__construct',
        'parameters' => 
        array (
          'config' => 
          array (
            'name' => 'config',
            'default' => 
            array (
              'code' => '[]',
              'attributes' => 
              array (
                'startLine' => 224,
                'endLine' => 224,
                'startTokenPos' => 444,
                'startFilePos' => 8594,
                'endTokenPos' => 445,
                'endFilePos' => 8595,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 224,
            'endLine' => 224,
            'startColumn' => 33,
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
        'docComment' => NULL,
        'startLine' => 224,
        'endLine' => 229,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\bootstrap5',
        'declaringClassName' => 'yii\\bootstrap5\\ActiveField',
        'implementingClassName' => 'yii\\bootstrap5\\ActiveField',
        'currentClassName' => 'yii\\bootstrap5\\ActiveField',
        'aliasName' => NULL,
      ),
      'render' => 
      array (
        'name' => 'render',
        'parameters' => 
        array (
          'content' => 
          array (
            'name' => 'content',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 231,
                'endLine' => 231,
                'startTokenPos' => 497,
                'startFilePos' => 8816,
                'endTokenPos' => 497,
                'endFilePos' => 8819,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 231,
            'endLine' => 231,
            'startColumn' => 28,
            'endColumn' => 42,
            'parameterIndex' => 0,
            'isOptional' => true,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 231,
        'endLine' => 267,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\bootstrap5',
        'declaringClassName' => 'yii\\bootstrap5\\ActiveField',
        'implementingClassName' => 'yii\\bootstrap5\\ActiveField',
        'currentClassName' => 'yii\\bootstrap5\\ActiveField',
        'aliasName' => NULL,
      ),
      'checkbox' => 
      array (
        'name' => 'checkbox',
        'parameters' => 
        array (
          'options' => 
          array (
            'name' => 'options',
            'default' => 
            array (
              'code' => '[]',
              'attributes' => 
              array (
                'startLine' => 274,
                'endLine' => 274,
                'startTokenPos' => 861,
                'startFilePos' => 10572,
                'endTokenPos' => 862,
                'endFilePos' => 10573,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 274,
            'endLine' => 274,
            'startColumn' => 30,
            'endColumn' => 42,
            'parameterIndex' => 0,
            'isOptional' => true,
          ),
          'enclosedByLabel' => 
          array (
            'name' => 'enclosedByLabel',
            'default' => 
            array (
              'code' => 'false',
              'attributes' => 
              array (
                'startLine' => 274,
                'endLine' => 274,
                'startTokenPos' => 869,
                'startFilePos' => 10595,
                'endTokenPos' => 869,
                'endFilePos' => 10599,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 274,
            'endLine' => 274,
            'startColumn' => 45,
            'endColumn' => 68,
            'parameterIndex' => 1,
            'isOptional' => true,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'self',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * {@inheritdoc}
 * Enable option `switch` to render as toggle switch.
 * @see https://getbootstrap.com/docs/5.1/forms/checks-radios/#switches
 */',
        'startLine' => 274,
        'endLine' => 321,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\bootstrap5',
        'declaringClassName' => 'yii\\bootstrap5\\ActiveField',
        'implementingClassName' => 'yii\\bootstrap5\\ActiveField',
        'currentClassName' => 'yii\\bootstrap5\\ActiveField',
        'aliasName' => NULL,
      ),
      'radio' => 
      array (
        'name' => 'radio',
        'parameters' => 
        array (
          'options' => 
          array (
            'name' => 'options',
            'default' => 
            array (
              'code' => '[]',
              'attributes' => 
              array (
                'startLine' => 323,
                'endLine' => 323,
                'startTokenPos' => 1348,
                'startFilePos' => 12746,
                'endTokenPos' => 1349,
                'endFilePos' => 12747,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 323,
            'endLine' => 323,
            'startColumn' => 27,
            'endColumn' => 39,
            'parameterIndex' => 0,
            'isOptional' => true,
          ),
          'enclosedByLabel' => 
          array (
            'name' => 'enclosedByLabel',
            'default' => 
            array (
              'code' => 'false',
              'attributes' => 
              array (
                'startLine' => 323,
                'endLine' => 323,
                'startTokenPos' => 1356,
                'startFilePos' => 12769,
                'endTokenPos' => 1356,
                'endFilePos' => 12773,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 323,
            'endLine' => 323,
            'startColumn' => 42,
            'endColumn' => 65,
            'parameterIndex' => 1,
            'isOptional' => true,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'self',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 323,
        'endLine' => 355,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\bootstrap5',
        'declaringClassName' => 'yii\\bootstrap5\\ActiveField',
        'implementingClassName' => 'yii\\bootstrap5\\ActiveField',
        'currentClassName' => 'yii\\bootstrap5\\ActiveField',
        'aliasName' => NULL,
      ),
      'checkboxList' => 
      array (
        'name' => 'checkboxList',
        'parameters' => 
        array (
          'items' => 
          array (
            'name' => 'items',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 357,
            'endLine' => 357,
            'startColumn' => 34,
            'endColumn' => 39,
            'parameterIndex' => 0,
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
                'startLine' => 357,
                'endLine' => 357,
                'startTokenPos' => 1703,
                'startFilePos' => 14296,
                'endTokenPos' => 1704,
                'endFilePos' => 14297,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 357,
            'endLine' => 357,
            'startColumn' => 42,
            'endColumn' => 54,
            'parameterIndex' => 1,
            'isOptional' => true,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'self',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 357,
        'endLine' => 395,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\bootstrap5',
        'declaringClassName' => 'yii\\bootstrap5\\ActiveField',
        'implementingClassName' => 'yii\\bootstrap5\\ActiveField',
        'currentClassName' => 'yii\\bootstrap5\\ActiveField',
        'aliasName' => NULL,
      ),
      'radioList' => 
      array (
        'name' => 'radioList',
        'parameters' => 
        array (
          'items' => 
          array (
            'name' => 'items',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 397,
            'endLine' => 397,
            'startColumn' => 31,
            'endColumn' => 36,
            'parameterIndex' => 0,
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
                'startLine' => 397,
                'endLine' => 397,
                'startTokenPos' => 2090,
                'startFilePos' => 15926,
                'endTokenPos' => 2091,
                'endFilePos' => 15927,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 397,
            'endLine' => 397,
            'startColumn' => 39,
            'endColumn' => 51,
            'parameterIndex' => 1,
            'isOptional' => true,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'self',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 397,
        'endLine' => 435,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\bootstrap5',
        'declaringClassName' => 'yii\\bootstrap5\\ActiveField',
        'implementingClassName' => 'yii\\bootstrap5\\ActiveField',
        'currentClassName' => 'yii\\bootstrap5\\ActiveField',
        'aliasName' => NULL,
      ),
      'listBox' => 
      array (
        'name' => 'listBox',
        'parameters' => 
        array (
          'items' => 
          array (
            'name' => 'items',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 437,
            'endLine' => 437,
            'startColumn' => 29,
            'endColumn' => 34,
            'parameterIndex' => 0,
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
                'startLine' => 437,
                'endLine' => 437,
                'startTokenPos' => 2477,
                'startFilePos' => 17548,
                'endTokenPos' => 2478,
                'endFilePos' => 17549,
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
            'startColumn' => 37,
            'endColumn' => 49,
            'parameterIndex' => 1,
            'isOptional' => true,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'self',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 437,
        'endLine' => 449,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\bootstrap5',
        'declaringClassName' => 'yii\\bootstrap5\\ActiveField',
        'implementingClassName' => 'yii\\bootstrap5\\ActiveField',
        'currentClassName' => 'yii\\bootstrap5\\ActiveField',
        'aliasName' => NULL,
      ),
      'dropDownList' => 
      array (
        'name' => 'dropDownList',
        'parameters' => 
        array (
          'items' => 
          array (
            'name' => 'items',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 451,
            'endLine' => 451,
            'startColumn' => 34,
            'endColumn' => 39,
            'parameterIndex' => 0,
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
                'startLine' => 451,
                'endLine' => 451,
                'startTokenPos' => 2570,
                'startFilePos' => 17942,
                'endTokenPos' => 2571,
                'endFilePos' => 17943,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 451,
            'endLine' => 451,
            'startColumn' => 42,
            'endColumn' => 54,
            'parameterIndex' => 1,
            'isOptional' => true,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'self',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 451,
        'endLine' => 463,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\bootstrap5',
        'declaringClassName' => 'yii\\bootstrap5\\ActiveField',
        'implementingClassName' => 'yii\\bootstrap5\\ActiveField',
        'currentClassName' => 'yii\\bootstrap5\\ActiveField',
        'aliasName' => NULL,
      ),
      'staticControl' => 
      array (
        'name' => 'staticControl',
        'parameters' => 
        array (
          'options' => 
          array (
            'name' => 'options',
            'default' => 
            array (
              'code' => '[]',
              'attributes' => 
              array (
                'startLine' => 476,
                'endLine' => 476,
                'startTokenPos' => 2664,
                'startFilePos' => 18810,
                'endTokenPos' => 2665,
                'endFilePos' => 18811,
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
            'startLine' => 476,
            'endLine' => 476,
            'startColumn' => 35,
            'endColumn' => 53,
            'parameterIndex' => 0,
            'isOptional' => true,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'self',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Renders Bootstrap static form control.
 *
 * @param array $options the tag options in terms of name-value pairs. These will be rendered as
 * the attributes of the resulting tag. There are also a special options:
 *
 * - encode: bool, whether value should be HTML-encoded or not.
 *
 * @return $this the field object itself
 * @see https://getbootstrap.com/docs/5.1/components/forms/#readonly-plain-text
 */',
        'startLine' => 476,
        'endLine' => 482,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\bootstrap5',
        'declaringClassName' => 'yii\\bootstrap5\\ActiveField',
        'implementingClassName' => 'yii\\bootstrap5\\ActiveField',
        'currentClassName' => 'yii\\bootstrap5\\ActiveField',
        'aliasName' => NULL,
      ),
      'label' => 
      array (
        'name' => 'label',
        'parameters' => 
        array (
          'label' => 
          array (
            'name' => 'label',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 484,
                'endLine' => 484,
                'startTokenPos' => 2725,
                'startFilePos' => 19043,
                'endTokenPos' => 2725,
                'endFilePos' => 19046,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 484,
            'endLine' => 484,
            'startColumn' => 27,
            'endColumn' => 39,
            'parameterIndex' => 0,
            'isOptional' => true,
          ),
          'options' => 
          array (
            'name' => 'options',
            'default' => 
            array (
              'code' => '[]',
              'attributes' => 
              array (
                'startLine' => 484,
                'endLine' => 484,
                'startTokenPos' => 2732,
                'startFilePos' => 19060,
                'endTokenPos' => 2733,
                'endFilePos' => 19061,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 484,
            'endLine' => 484,
            'startColumn' => 42,
            'endColumn' => 54,
            'parameterIndex' => 1,
            'isOptional' => true,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'self',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 484,
        'endLine' => 498,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\bootstrap5',
        'declaringClassName' => 'yii\\bootstrap5\\ActiveField',
        'implementingClassName' => 'yii\\bootstrap5\\ActiveField',
        'currentClassName' => 'yii\\bootstrap5\\ActiveField',
        'aliasName' => NULL,
      ),
      'inline' => 
      array (
        'name' => 'inline',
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
                'startLine' => 508,
                'endLine' => 508,
                'startTokenPos' => 2867,
                'startFilePos' => 19884,
                'endTokenPos' => 2867,
                'endFilePos' => 19887,
              ),
            ),
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'bool',
                'isIdentifier' => true,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 508,
            'endLine' => 508,
            'startColumn' => 28,
            'endColumn' => 45,
            'parameterIndex' => 0,
            'isOptional' => true,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'self',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Set inline to true or false
 *
 * @param bool $value whether to render a inline list
 *
 * @return $this the field object itself
 * Make sure you call this method before [[checkboxList()]] or [[radioList()]] to have any effect.
 */',
        'startLine' => 508,
        'endLine' => 513,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\bootstrap5',
        'declaringClassName' => 'yii\\bootstrap5\\ActiveField',
        'implementingClassName' => 'yii\\bootstrap5\\ActiveField',
        'currentClassName' => 'yii\\bootstrap5\\ActiveField',
        'aliasName' => NULL,
      ),
      'fileInput' => 
      array (
        'name' => 'fileInput',
        'parameters' => 
        array (
          'options' => 
          array (
            'name' => 'options',
            'default' => 
            array (
              'code' => '[]',
              'attributes' => 
              array (
                'startLine' => 515,
                'endLine' => 515,
                'startTokenPos' => 2901,
                'startFilePos' => 20012,
                'endTokenPos' => 2902,
                'endFilePos' => 20013,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 515,
            'endLine' => 515,
            'startColumn' => 31,
            'endColumn' => 43,
            'parameterIndex' => 0,
            'isOptional' => true,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'self',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => NULL,
        'startLine' => 515,
        'endLine' => 524,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\bootstrap5',
        'declaringClassName' => 'yii\\bootstrap5\\ActiveField',
        'implementingClassName' => 'yii\\bootstrap5\\ActiveField',
        'currentClassName' => 'yii\\bootstrap5\\ActiveField',
        'aliasName' => NULL,
      ),
      'rangeInput' => 
      array (
        'name' => 'rangeInput',
        'parameters' => 
        array (
          'options' => 
          array (
            'name' => 'options',
            'default' => 
            array (
              'code' => '[]',
              'attributes' => 
              array (
                'startLine' => 538,
                'endLine' => 538,
                'startTokenPos' => 2959,
                'startFilePos' => 20585,
                'endTokenPos' => 2960,
                'endFilePos' => 20586,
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
            'startLine' => 538,
            'endLine' => 538,
            'startColumn' => 32,
            'endColumn' => 50,
            'parameterIndex' => 0,
            'isOptional' => true,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'self',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Renders a range (custom input).
 *
 * @param array $options the tag options in terms of name-value pairs:
 *
 * - \'min\': min. value
 * - \'max\': max. value
 * - \'step\': range step, by default, 1
 *
 * @return $this
 * @see https://getbootstrap.com/docs/5.1/forms/range/
 */',
        'startLine' => 538,
        'endLine' => 547,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\bootstrap5',
        'declaringClassName' => 'yii\\bootstrap5\\ActiveField',
        'implementingClassName' => 'yii\\bootstrap5\\ActiveField',
        'currentClassName' => 'yii\\bootstrap5\\ActiveField',
        'aliasName' => NULL,
      ),
      'colorInput' => 
      array (
        'name' => 'colorInput',
        'parameters' => 
        array (
          'options' => 
          array (
            'name' => 'options',
            'default' => 
            array (
              'code' => '[]',
              'attributes' => 
              array (
                'startLine' => 557,
                'endLine' => 557,
                'startTokenPos' => 3020,
                'startFilePos' => 21071,
                'endTokenPos' => 3021,
                'endFilePos' => 21072,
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
            'startLine' => 557,
            'endLine' => 557,
            'startColumn' => 32,
            'endColumn' => 50,
            'parameterIndex' => 0,
            'isOptional' => true,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'self',
            'isIdentifier' => false,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Renders a color picker (custom input).
 *
 * @param array $options the tag options in terms of name-value pairs
 *
 * @return $this
 * @see https://getbootstrap.com/docs/5.1/forms/form-control/#color
 */',
        'startLine' => 557,
        'endLine' => 565,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\bootstrap5',
        'declaringClassName' => 'yii\\bootstrap5\\ActiveField',
        'implementingClassName' => 'yii\\bootstrap5\\ActiveField',
        'currentClassName' => 'yii\\bootstrap5\\ActiveField',
        'aliasName' => NULL,
      ),
      'createLayoutConfig' => 
      array (
        'name' => 'createLayoutConfig',
        'parameters' => 
        array (
          'instanceConfig' => 
          array (
            'name' => 'instanceConfig',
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
            'startLine' => 572,
            'endLine' => 572,
            'startColumn' => 43,
            'endColumn' => 63,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
        ),
        'returnsReference' => false,
        'returnType' => 
        array (
          'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
          'data' => 
          array (
            'name' => 'array',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @param array $instanceConfig the configuration passed to this instance\'s constructor
 *
 * @return array the layout specific default configuration for this instance
 */',
        'startLine' => 572,
        'endLine' => 632,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'yii\\bootstrap5',
        'declaringClassName' => 'yii\\bootstrap5\\ActiveField',
        'implementingClassName' => 'yii\\bootstrap5\\ActiveField',
        'currentClassName' => 'yii\\bootstrap5\\ActiveField',
        'aliasName' => NULL,
      ),
      'renderLabelParts' => 
      array (
        'name' => 'renderLabelParts',
        'parameters' => 
        array (
          'label' => 
          array (
            'name' => 'label',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 638,
                'endLine' => 638,
                'startTokenPos' => 3594,
                'startFilePos' => 24229,
                'endTokenPos' => 3594,
                'endFilePos' => 24232,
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
                      'name' => 'string',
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
            'startLine' => 638,
            'endLine' => 638,
            'startColumn' => 41,
            'endColumn' => 61,
            'parameterIndex' => 0,
            'isOptional' => true,
          ),
          'options' => 
          array (
            'name' => 'options',
            'default' => 
            array (
              'code' => '[]',
              'attributes' => 
              array (
                'startLine' => 638,
                'endLine' => 638,
                'startTokenPos' => 3603,
                'startFilePos' => 24252,
                'endTokenPos' => 3604,
                'endFilePos' => 24253,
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
            'startLine' => 638,
            'endLine' => 638,
            'startColumn' => 64,
            'endColumn' => 82,
            'parameterIndex' => 1,
            'isOptional' => true,
          ),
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
 * @param string|null $label the label or null to use model label
 * @param array $options the tag options
 */',
        'startLine' => 638,
        'endLine' => 658,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'yii\\bootstrap5',
        'declaringClassName' => 'yii\\bootstrap5\\ActiveField',
        'implementingClassName' => 'yii\\bootstrap5\\ActiveField',
        'currentClassName' => 'yii\\bootstrap5\\ActiveField',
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