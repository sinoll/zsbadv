<?php declare(strict_types = 1);

// osfsl-D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2-bootstrap5/src/NavBar.php-PHPStan\BetterReflection\Reflection\ReflectionClass-yii\bootstrap5\NavBar
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-cb342e4de2e65259ba39ebcf08c45c7ce175d87705ebe45c79aacf94a132f2f4-8.3.29-6.70.0.0',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'yii\\bootstrap5\\NavBar',
        'filename' => 'D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2-bootstrap5/src/NavBar.php',
      ),
    ),
    'namespace' => 'yii\\bootstrap5',
    'name' => 'yii\\bootstrap5\\NavBar',
    'shortName' => 'NavBar',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => '/**
 * NavBar renders a navbar HTML component.
 *
 * Any content enclosed between the [[begin()]] and [[end()]] calls of NavBar
 * is treated as the content of the navbar. You may use widgets such as [[Nav]]
 * or [[\\yii\\widgets\\Menu]] to build up such content. For example,
 *
 * ```php
 * use yii\\bootstrap5\\NavBar;
 * use yii\\bootstrap5\\Nav;
 *
 * NavBar::begin([\'brandLabel\' => \'NavBar Test\']);
 * echo Nav::widget([
 *     \'items\' => [
 *         [\'label\' => \'Home\', \'url\' => [\'/site/index\']],
 *         [\'label\' => \'About\', \'url\' => [\'/site/about\']],
 *     ],
 *     \'options\' => [\'class\' => \'navbar-nav\'],
 * ]);
 * NavBar::end();
 * ```
 *
 * @property-write array $containerOptions
 *
 * @see https://getbootstrap.com/docs/5.1/components/navbar/
 * @author Antonio Ramirez <amigo.cobos@gmail.com>
 * @author Alexander Kochetov <creocoder@gmail.com>
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 44,
    'endLine' => 262,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => 'yii\\bootstrap5\\Widget',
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
      'options' => 
      array (
        'declaringClassName' => 'yii\\bootstrap5\\NavBar',
        'implementingClassName' => 'yii\\bootstrap5\\NavBar',
        'name' => 'options',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[]',
          'attributes' => 
          array (
            'startLine' => 53,
            'endLine' => 53,
            'startTokenPos' => 47,
            'startFilePos' => 1534,
            'endTokenPos' => 48,
            'endFilePos' => 1535,
          ),
        ),
        'docComment' => '/**
 * @var array the HTML attributes for the widget container tag. The following special options are recognized:
 *
 * - tag: string, defaults to "nav", the name of the container tag.
 *
 * @see \\yii\\helpers\\Html::renderTagAttributes() for details on how attributes are being rendered.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 53,
        'endLine' => 53,
        'startColumn' => 5,
        'endColumn' => 25,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'collapseOptions' => 
      array (
        'declaringClassName' => 'yii\\bootstrap5\\NavBar',
        'implementingClassName' => 'yii\\bootstrap5\\NavBar',
        'name' => 'collapseOptions',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[]',
          'attributes' => 
          array (
            'startLine' => 61,
            'endLine' => 61,
            'startTokenPos' => 59,
            'startFilePos' => 1902,
            'endTokenPos' => 60,
            'endFilePos' => 1903,
          ),
        ),
        'docComment' => '/**
 * @var array|bool the HTML attributes for the collapse container tag. The following special options are recognized:
 *
 * - tag: string, defaults to "div", the name of the container tag.
 *
 * @see \\yii\\helpers\\Html::renderTagAttributes() for details on how attributes are being rendered.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 61,
        'endLine' => 61,
        'startColumn' => 5,
        'endColumn' => 33,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'offcanvasOptions' => 
      array (
        'declaringClassName' => 'yii\\bootstrap5\\NavBar',
        'implementingClassName' => 'yii\\bootstrap5\\NavBar',
        'name' => 'offcanvasOptions',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => 'false',
          'attributes' => 
          array (
            'startLine' => 67,
            'endLine' => 67,
            'startTokenPos' => 71,
            'startFilePos' => 2145,
            'endTokenPos' => 71,
            'endFilePos' => 2149,
          ),
        ),
        'docComment' => '/**
 * @var array|bool the HTML attributes for the offcanvas container tag.
 *
 * @see \\yii\\helpers\\Html::renderTagAttributes() for details on how attributes are being rendered.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 67,
        'endLine' => 67,
        'startColumn' => 5,
        'endColumn' => 37,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'brandLabel' => 
      array (
        'declaringClassName' => 'yii\\bootstrap5\\NavBar',
        'implementingClassName' => 'yii\\bootstrap5\\NavBar',
        'name' => 'brandLabel',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => 'false',
          'attributes' => 
          array (
            'startLine' => 72,
            'endLine' => 72,
            'startTokenPos' => 82,
            'startFilePos' => 2372,
            'endTokenPos' => 82,
            'endFilePos' => 2376,
          ),
        ),
        'docComment' => '/**
 * @var string|bool the text of the brand or false if it\'s not used. Note that this is not HTML-encoded.
 * @see https://getbootstrap.com/docs/5.1/components/navbar/
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 72,
        'endLine' => 72,
        'startColumn' => 5,
        'endColumn' => 31,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'brandImage' => 
      array (
        'declaringClassName' => 'yii\\bootstrap5\\NavBar',
        'implementingClassName' => 'yii\\bootstrap5\\NavBar',
        'name' => 'brandImage',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => 'false',
          'attributes' => 
          array (
            'startLine' => 78,
            'endLine' => 78,
            'startTokenPos' => 93,
            'startFilePos' => 2647,
            'endTokenPos' => 93,
            'endFilePos' => 2651,
          ),
        ),
        'docComment' => '/**
 * @var string|bool src of the brand image or false if it\'s not used. Note that this param will override `$this->brandLabel` param.
 * @see https://getbootstrap.com/docs/5.1/components/navbar/
 * @since 2.0.8
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 78,
        'endLine' => 78,
        'startColumn' => 5,
        'endColumn' => 31,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'brandImageOptions' => 
      array (
        'declaringClassName' => 'yii\\bootstrap5\\NavBar',
        'implementingClassName' => 'yii\\bootstrap5\\NavBar',
        'name' => 'brandImageOptions',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[]',
          'attributes' => 
          array (
            'startLine' => 84,
            'endLine' => 84,
            'startTokenPos' => 104,
            'startFilePos' => 2870,
            'endTokenPos' => 105,
            'endFilePos' => 2871,
          ),
        ),
        'docComment' => '/**
 * @var array the HTML attributes of the brand image.
 * @see \\yii\\helpers\\Html::renderTagAttributes() for details on how attributes are being rendered.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 84,
        'endLine' => 84,
        'startColumn' => 5,
        'endColumn' => 35,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'brandUrl' => 
      array (
        'declaringClassName' => 'yii\\bootstrap5\\NavBar',
        'implementingClassName' => 'yii\\bootstrap5\\NavBar',
        'name' => 'brandUrl',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => 'false',
          'attributes' => 
          array (
            'startLine' => 91,
            'endLine' => 91,
            'startTokenPos' => 116,
            'startFilePos' => 3277,
            'endTokenPos' => 116,
            'endFilePos' => 3281,
          ),
        ),
        'docComment' => '/**
 * @var array|string|bool the URL for the brand\'s hyperlink tag. This parameter will be processed by [[\\yii\\helpers\\Url::to()]]
 * and will be used for the "href" attribute of the brand link. Default value is false that means
 * [[\\yii\\web\\Application::homeUrl]] will be used.
 * You may set it to `null` if you want to have no link at all.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 91,
        'endLine' => 91,
        'startColumn' => 5,
        'endColumn' => 29,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'brandOptions' => 
      array (
        'declaringClassName' => 'yii\\bootstrap5\\NavBar',
        'implementingClassName' => 'yii\\bootstrap5\\NavBar',
        'name' => 'brandOptions',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[]',
          'attributes' => 
          array (
            'startLine' => 96,
            'endLine' => 96,
            'startTokenPos' => 127,
            'startFilePos' => 3492,
            'endTokenPos' => 128,
            'endFilePos' => 3493,
          ),
        ),
        'docComment' => '/**
 * @var array the HTML attributes of the brand link.
 * @see \\yii\\helpers\\Html::renderTagAttributes() for details on how attributes are being rendered.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 96,
        'endLine' => 96,
        'startColumn' => 5,
        'endColumn' => 30,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'screenReaderToggleText' => 
      array (
        'declaringClassName' => 'yii\\bootstrap5\\NavBar',
        'implementingClassName' => 'yii\\bootstrap5\\NavBar',
        'name' => 'screenReaderToggleText',
        'modifiers' => 1,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var string text to show for screen readers for the button to toggle the navbar.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 100,
        'endLine' => 100,
        'startColumn' => 5,
        'endColumn' => 35,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'togglerContent' => 
      array (
        'declaringClassName' => 'yii\\bootstrap5\\NavBar',
        'implementingClassName' => 'yii\\bootstrap5\\NavBar',
        'name' => 'togglerContent',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\'<span class="navbar-toggler-icon"></span>\'',
          'attributes' => 
          array (
            'startLine' => 104,
            'endLine' => 104,
            'startTokenPos' => 146,
            'startFilePos' => 3811,
            'endTokenPos' => 146,
            'endFilePos' => 3853,
          ),
        ),
        'docComment' => '/**
 * @var string the toggle button content. Defaults to bootstrap 5 default `<span class="navbar-toggler-icon"></span>`
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 104,
        'endLine' => 104,
        'startColumn' => 5,
        'endColumn' => 73,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'togglerOptions' => 
      array (
        'declaringClassName' => 'yii\\bootstrap5\\NavBar',
        'implementingClassName' => 'yii\\bootstrap5\\NavBar',
        'name' => 'togglerOptions',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[]',
          'attributes' => 
          array (
            'startLine' => 109,
            'endLine' => 109,
            'startTokenPos' => 157,
            'startFilePos' => 4077,
            'endTokenPos' => 158,
            'endFilePos' => 4078,
          ),
        ),
        'docComment' => '/**
 * @var array the HTML attributes of the navbar toggler button.
 * @see \\yii\\helpers\\Html::renderTagAttributes() for details on how attributes are being rendered.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 109,
        'endLine' => 109,
        'startColumn' => 5,
        'endColumn' => 32,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'renderInnerContainer' => 
      array (
        'declaringClassName' => 'yii\\bootstrap5\\NavBar',
        'implementingClassName' => 'yii\\bootstrap5\\NavBar',
        'name' => 'renderInnerContainer',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => 'true',
          'attributes' => 
          array (
            'startLine' => 114,
            'endLine' => 114,
            'startTokenPos' => 169,
            'startFilePos' => 4322,
            'endTokenPos' => 169,
            'endFilePos' => 4325,
          ),
        ),
        'docComment' => '/**
 * @var bool whether the navbar content should be included in an inner div container which by default
 * adds left and right padding. Set this to false for a 100% width navbar.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 114,
        'endLine' => 114,
        'startColumn' => 5,
        'endColumn' => 40,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'innerContainerOptions' => 
      array (
        'declaringClassName' => 'yii\\bootstrap5\\NavBar',
        'implementingClassName' => 'yii\\bootstrap5\\NavBar',
        'name' => 'innerContainerOptions',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[]',
          'attributes' => 
          array (
            'startLine' => 119,
            'endLine' => 119,
            'startTokenPos' => 180,
            'startFilePos' => 4550,
            'endTokenPos' => 181,
            'endFilePos' => 4551,
          ),
        ),
        'docComment' => '/**
 * @var array the HTML attributes of the inner container.
 * @see \\yii\\helpers\\Html::renderTagAttributes() for details on how attributes are being rendered.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 119,
        'endLine' => 119,
        'startColumn' => 5,
        'endColumn' => 39,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'clientOptions' => 
      array (
        'declaringClassName' => 'yii\\bootstrap5\\NavBar',
        'implementingClassName' => 'yii\\bootstrap5\\NavBar',
        'name' => 'clientOptions',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[]',
          'attributes' => 
          array (
            'startLine' => 120,
            'endLine' => 120,
            'startTokenPos' => 190,
            'startFilePos' => 4583,
            'endTokenPos' => 191,
            'endFilePos' => 4584,
          ),
        ),
        'docComment' => NULL,
        'attributes' => 
        array (
        ),
        'startLine' => 120,
        'endLine' => 120,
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
        'docComment' => NULL,
        'startLine' => 123,
        'endLine' => 188,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\bootstrap5',
        'declaringClassName' => 'yii\\bootstrap5\\NavBar',
        'implementingClassName' => 'yii\\bootstrap5\\NavBar',
        'currentClassName' => 'yii\\bootstrap5\\NavBar',
        'aliasName' => NULL,
      ),
      'run' => 
      array (
        'name' => 'run',
        'parameters' => 
        array (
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
        'docComment' => '/**
 * Renders the widget.
 */',
        'startLine' => 193,
        'endLine' => 210,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\bootstrap5',
        'declaringClassName' => 'yii\\bootstrap5\\NavBar',
        'implementingClassName' => 'yii\\bootstrap5\\NavBar',
        'currentClassName' => 'yii\\bootstrap5\\NavBar',
        'aliasName' => NULL,
      ),
      'setContainerOptions' => 
      array (
        'name' => 'setContainerOptions',
        'parameters' => 
        array (
          'collapseOptions' => 
          array (
            'name' => 'collapseOptions',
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
            'startLine' => 216,
            'endLine' => 216,
            'startColumn' => 41,
            'endColumn' => 62,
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
            'name' => 'void',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Container options setter for backwards compatibility
 * @deprecated
 */',
        'startLine' => 216,
        'endLine' => 219,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\bootstrap5',
        'declaringClassName' => 'yii\\bootstrap5\\NavBar',
        'implementingClassName' => 'yii\\bootstrap5\\NavBar',
        'currentClassName' => 'yii\\bootstrap5\\NavBar',
        'aliasName' => NULL,
      ),
      'renderToggleButton' => 
      array (
        'name' => 'renderToggleButton',
        'parameters' => 
        array (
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
        'docComment' => '/**
 * Renders collapsible toggle button.
 * @return string the rendering toggle button.
 */',
        'startLine' => 225,
        'endLine' => 261,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'yii\\bootstrap5',
        'declaringClassName' => 'yii\\bootstrap5\\NavBar',
        'implementingClassName' => 'yii\\bootstrap5\\NavBar',
        'currentClassName' => 'yii\\bootstrap5\\NavBar',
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