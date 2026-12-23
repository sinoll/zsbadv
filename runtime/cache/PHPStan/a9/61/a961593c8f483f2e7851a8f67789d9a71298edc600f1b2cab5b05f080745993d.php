<?php declare(strict_types = 1);

// osfsl-D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2-bootstrap5/src/Nav.php-PHPStan\BetterReflection\Reflection\ReflectionClass-yii\bootstrap5\Nav
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-fa3bea650d5f81c8aa02798a3d1ec58abece1436e55a4dac2ef7edc5a314e7c8-8.3.29-6.70.0.0',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'yii\\bootstrap5\\Nav',
        'filename' => 'D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2-bootstrap5/src/Nav.php',
      ),
    ),
    'namespace' => 'yii\\bootstrap5',
    'name' => 'yii\\bootstrap5\\Nav',
    'shortName' => 'Nav',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => '/**
 * Nav renders a nav HTML component.
 *
 * For example:
 *
 * ```php
 * echo Nav::widget([
 *     \'items\' => [
 *         [
 *             \'label\' => \'Home\',
 *             \'url\' => [\'site/index\'],
 *             \'linkOptions\' => [...],
 *         ],
 *         [
 *             \'label\' => \'Dropdown\',
 *             \'items\' => [
 *                  [\'label\' => \'Level 1 - Dropdown A\', \'url\' => \'#\'],
 *                  \'<div class="dropdown-divider"></div>\',
 *                  \'<div class="dropdown-header">Dropdown Header</div>\',
 *                  [\'label\' => \'Level 1 - Dropdown B\', \'url\' => \'#\'],
 *             ],
 *         ],
 *         [
 *             \'label\' => \'Login\',
 *             \'url\' => [\'site/login\'],
 *             \'visible\' => Yii::$app->user->isGuest
 *         ],
 *     ],
 *     \'options\' => [\'class\' =>\'nav-pills\'], // set this to nav-tabs to get tab-styled navigation
 * ]);
 * ```
 *
 * Note: Multilevel dropdowns beyond Level 1 are not supported in Bootstrap 5.
 *
 * @see https://getbootstrap.com/docs/5.1/components/navs/
 * @see https://getbootstrap.com/docs/5.1/components/dropdowns/
 *
 * @author Antonio Ramirez <amigo.cobos@gmail.com>
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 58,
    'endLine' => 318,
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
      'items' => 
      array (
        'declaringClassName' => 'yii\\bootstrap5\\Nav',
        'implementingClassName' => 'yii\\bootstrap5\\Nav',
        'name' => 'items',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[]',
          'attributes' => 
          array (
            'startLine' => 78,
            'endLine' => 78,
            'startTokenPos' => 62,
            'startFilePos' => 2904,
            'endTokenPos' => 63,
            'endFilePos' => 2905,
          ),
        ),
        'docComment' => '/**
 * @var array list of items in the nav widget. Each array element represents a single
 * menu item which can be either a string or an array with the following structure:
 *
 * - label: string, required, the nav item label.
 * - url: optional, the item\'s URL. Defaults to "#".
 * - visible: bool, optional, whether this menu item is visible. Defaults to true.
 * - disabled: bool, optional, whether this menu item is disabled. Defaults to false.
 * - linkOptions: array, optional, the HTML attributes of the item\'s link.
 * - options: array, optional, the HTML attributes of the item container (LI).
 * - active: bool, optional, whether the item should be on active state or not.
 * - dropdownOptions: array, optional, the HTML options that will passed to the [[Dropdown]] widget.
 * - items: array|string, optional, the configuration array for creating a [[Dropdown]] widget,
 *   or a string representing the dropdown menu. Note that Bootstrap does not support sub-dropdown menus.
 * - encode: bool, optional, whether the label will be HTML-encoded. If set, supersedes the $encodeLabels option for only this item.
 *
 * If a menu item is a string, it will be rendered directly without HTML encoding.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 78,
        'endLine' => 78,
        'startColumn' => 5,
        'endColumn' => 23,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'encodeLabels' => 
      array (
        'declaringClassName' => 'yii\\bootstrap5\\Nav',
        'implementingClassName' => 'yii\\bootstrap5\\Nav',
        'name' => 'encodeLabels',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => 'true',
          'attributes' => 
          array (
            'startLine' => 82,
            'endLine' => 82,
            'startTokenPos' => 74,
            'startFilePos' => 3025,
            'endTokenPos' => 74,
            'endFilePos' => 3028,
          ),
        ),
        'docComment' => '/**
 * @var bool whether the nav items labels should be HTML-encoded.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 82,
        'endLine' => 82,
        'startColumn' => 5,
        'endColumn' => 32,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'activateItems' => 
      array (
        'declaringClassName' => 'yii\\bootstrap5\\Nav',
        'implementingClassName' => 'yii\\bootstrap5\\Nav',
        'name' => 'activateItems',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => 'true',
          'attributes' => 
          array (
            'startLine' => 88,
            'endLine' => 88,
            'startTokenPos' => 85,
            'startFilePos' => 3250,
            'endTokenPos' => 85,
            'endFilePos' => 3253,
          ),
        ),
        'docComment' => '/**
 * @var bool whether to automatically activate items according to whether their route setting
 * matches the currently requested route.
 * @see isItemActive
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 88,
        'endLine' => 88,
        'startColumn' => 5,
        'endColumn' => 33,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'activateParents' => 
      array (
        'declaringClassName' => 'yii\\bootstrap5\\Nav',
        'implementingClassName' => 'yii\\bootstrap5\\Nav',
        'name' => 'activateParents',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => 'false',
          'attributes' => 
          array (
            'startLine' => 92,
            'endLine' => 92,
            'startTokenPos' => 96,
            'startFilePos' => 3419,
            'endTokenPos' => 96,
            'endFilePos' => 3423,
          ),
        ),
        'docComment' => '/**
 * @var bool whether to activate parent menu items when one of the corresponding child menu items is active.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 92,
        'endLine' => 92,
        'startColumn' => 5,
        'endColumn' => 36,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'route' => 
      array (
        'declaringClassName' => 'yii\\bootstrap5\\Nav',
        'implementingClassName' => 'yii\\bootstrap5\\Nav',
        'name' => 'route',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => 'null',
          'attributes' => 
          array (
            'startLine' => 99,
            'endLine' => 99,
            'startTokenPos' => 107,
            'startFilePos' => 3663,
            'endTokenPos' => 107,
            'endFilePos' => 3666,
          ),
        ),
        'docComment' => '/**
 * @var string|null the route used to determine if a menu item is active or not.
 * If not set, it will use the route of the current request.
 * @see params
 * @see isItemActive
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 99,
        'endLine' => 99,
        'startColumn' => 5,
        'endColumn' => 25,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'params' => 
      array (
        'declaringClassName' => 'yii\\bootstrap5\\Nav',
        'implementingClassName' => 'yii\\bootstrap5\\Nav',
        'name' => 'params',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => 'null',
          'attributes' => 
          array (
            'startLine' => 106,
            'endLine' => 106,
            'startTokenPos' => 118,
            'startFilePos' => 3885,
            'endTokenPos' => 118,
            'endFilePos' => 3888,
          ),
        ),
        'docComment' => '/**
 * @var array|null the parameters used to determine if a menu item is active or not.
 * If not set, it will use `$_GET`.
 * @see route
 * @see isItemActive
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 106,
        'endLine' => 106,
        'startColumn' => 5,
        'endColumn' => 26,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'dropdownClass' => 
      array (
        'declaringClassName' => 'yii\\bootstrap5\\Nav',
        'implementingClassName' => 'yii\\bootstrap5\\Nav',
        'name' => 'dropdownClass',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\\yii\\bootstrap5\\Dropdown::class',
          'attributes' => 
          array (
            'startLine' => 110,
            'endLine' => 110,
            'startTokenPos' => 129,
            'startFilePos' => 4051,
            'endTokenPos' => 131,
            'endFilePos' => 4065,
          ),
        ),
        'docComment' => '/**
 * @var string name of a class to use for rendering dropdowns within this widget. Defaults to [[Dropdown]].
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 110,
        'endLine' => 110,
        'startColumn' => 5,
        'endColumn' => 44,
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
        'startLine' => 113,
        'endLine' => 125,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\bootstrap5',
        'declaringClassName' => 'yii\\bootstrap5\\Nav',
        'implementingClassName' => 'yii\\bootstrap5\\Nav',
        'currentClassName' => 'yii\\bootstrap5\\Nav',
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
 * @throws InvalidConfigException|Throwable
 */',
        'startLine' => 131,
        'endLine' => 136,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\bootstrap5',
        'declaringClassName' => 'yii\\bootstrap5\\Nav',
        'implementingClassName' => 'yii\\bootstrap5\\Nav',
        'currentClassName' => 'yii\\bootstrap5\\Nav',
        'aliasName' => NULL,
      ),
      'renderItems' => 
      array (
        'name' => 'renderItems',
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
 * Renders widget items.
 * @throws InvalidConfigException|Throwable
 */',
        'startLine' => 142,
        'endLine' => 153,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\bootstrap5',
        'declaringClassName' => 'yii\\bootstrap5\\Nav',
        'implementingClassName' => 'yii\\bootstrap5\\Nav',
        'currentClassName' => 'yii\\bootstrap5\\Nav',
        'aliasName' => NULL,
      ),
      'renderItem' => 
      array (
        'name' => 'renderItem',
        'parameters' => 
        array (
          'item' => 
          array (
            'name' => 'item',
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
            'startColumn' => 32,
            'endColumn' => 36,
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
            'name' => 'string',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Renders a widget\'s item.
 * @param string|array $item the item to render.
 * @return string the rendering result.
 * @throws InvalidConfigException
 * @throws Throwable
 */',
        'startLine' => 162,
        'endLine' => 216,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\bootstrap5',
        'declaringClassName' => 'yii\\bootstrap5\\Nav',
        'implementingClassName' => 'yii\\bootstrap5\\Nav',
        'currentClassName' => 'yii\\bootstrap5\\Nav',
        'aliasName' => NULL,
      ),
      'renderDropdown' => 
      array (
        'name' => 'renderDropdown',
        'parameters' => 
        array (
          'items' => 
          array (
            'name' => 'items',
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
            'startLine' => 226,
            'endLine' => 226,
            'startColumn' => 39,
            'endColumn' => 50,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'parentItem' => 
          array (
            'name' => 'parentItem',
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
            'startLine' => 226,
            'endLine' => 226,
            'startColumn' => 53,
            'endColumn' => 69,
            'parameterIndex' => 1,
            'isOptional' => false,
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
        'docComment' => '/**
 * Renders the given items as a dropdown.
 * This method is called to create sub-menus.
 * @param array $items the given items. Please refer to [[Dropdown::items]] for the array structure.
 * @param array $parentItem the parent item information. Please refer to [[items]] for the structure of this array.
 * @return string the rendering result.
 * @throws Throwable
 */',
        'startLine' => 226,
        'endLine' => 238,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'yii\\bootstrap5',
        'declaringClassName' => 'yii\\bootstrap5\\Nav',
        'implementingClassName' => 'yii\\bootstrap5\\Nav',
        'currentClassName' => 'yii\\bootstrap5\\Nav',
        'aliasName' => NULL,
      ),
      'isChildActive' => 
      array (
        'name' => 'isChildActive',
        'parameters' => 
        array (
          'items' => 
          array (
            'name' => 'items',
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
            'startLine' => 247,
            'endLine' => 247,
            'startColumn' => 38,
            'endColumn' => 49,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'active' => 
          array (
            'name' => 'active',
            'default' => NULL,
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
            'byRef' => true,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 247,
            'endLine' => 247,
            'startColumn' => 52,
            'endColumn' => 64,
            'parameterIndex' => 1,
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
 * Check to see if a child item is active optionally activating the parent.
 * @param array $items @see items
 * @param bool $active should the parent be active too
 * @throws Exception
 * @see items
 */',
        'startLine' => 247,
        'endLine' => 273,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'yii\\bootstrap5',
        'declaringClassName' => 'yii\\bootstrap5\\Nav',
        'implementingClassName' => 'yii\\bootstrap5\\Nav',
        'currentClassName' => 'yii\\bootstrap5\\Nav',
        'aliasName' => NULL,
      ),
      'isItemActive' => 
      array (
        'name' => 'isItemActive',
        'parameters' => 
        array (
          'item' => 
          array (
            'name' => 'item',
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
            'startLine' => 286,
            'endLine' => 286,
            'startColumn' => 37,
            'endColumn' => 47,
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
            'name' => 'bool',
            'isIdentifier' => true,
          ),
        ),
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Checks whether a menu item is active.
 * This is done by checking if [[route]] and [[params]] match that specified in the `url` option of the menu item.
 * When the `url` option of a menu item is specified in terms of an array, its first element is treated
 * as the route for the item and the rest of the elements are the associated parameters.
 * Only when its route and parameters match [[route]] and [[params]], respectively, will a menu item
 * be considered active.
 * @param array $item the menu item to be checked
 * @return bool whether the menu item is active
 * @throws Exception
 */',
        'startLine' => 286,
        'endLine' => 317,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'yii\\bootstrap5',
        'declaringClassName' => 'yii\\bootstrap5\\Nav',
        'implementingClassName' => 'yii\\bootstrap5\\Nav',
        'currentClassName' => 'yii\\bootstrap5\\Nav',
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