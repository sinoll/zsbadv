<?php declare(strict_types = 1);

// osfsl-D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2/base/View.php-PHPStan\BetterReflection\Reflection\ReflectionClass-yii\base\View
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-3e4b1329a2c5552bef9315a0622b0369233d4f753405d22ff1546d59a6bcf051-8.3.29-6.70.0.0',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'yii\\base\\View',
        'filename' => 'D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2/base/View.php',
      ),
    ),
    'namespace' => 'yii\\base',
    'name' => 'yii\\base\\View',
    'shortName' => 'View',
    'isInterface' => false,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => '/**
 * View represents a view object in the MVC pattern.
 *
 * View provides a set of methods (e.g. [[render()]]) for rendering purpose.
 *
 * For more details and usage information on View, see the [guide article on views](guide:structure-views).
 *
 * @property-read DynamicContentAwareInterface[] $dynamicContents Class instances supporting dynamic contents.
 * @property-read string|bool $viewFile The view file currently being rendered. False if no view file is being
 * rendered.
 *
 * @author Qiang Xue <qiang.xue@gmail.com>
 * @since 2.0
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 30,
    'endLine' => 593,
    'startColumn' => 1,
    'endColumn' => 1,
    'parentClassName' => 'yii\\base\\Component',
    'implementsClassNames' => 
    array (
      0 => 'yii\\base\\DynamicContentAwareInterface',
    ),
    'traitClassNames' => 
    array (
    ),
    'immediateConstants' => 
    array (
      'EVENT_BEGIN_PAGE' => 
      array (
        'declaringClassName' => 'yii\\base\\View',
        'implementingClassName' => 'yii\\base\\View',
        'name' => 'EVENT_BEGIN_PAGE',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '\'beginPage\'',
          'attributes' => 
          array (
            'startLine' => 35,
            'endLine' => 35,
            'startTokenPos' => 59,
            'startFilePos' => 1075,
            'endTokenPos' => 59,
            'endFilePos' => 1085,
          ),
        ),
        'docComment' => '/**
 * @event Event an event that is triggered by [[beginPage()]].
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 35,
        'endLine' => 35,
        'startColumn' => 5,
        'endColumn' => 48,
      ),
      'EVENT_END_PAGE' => 
      array (
        'declaringClassName' => 'yii\\base\\View',
        'implementingClassName' => 'yii\\base\\View',
        'name' => 'EVENT_END_PAGE',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '\'endPage\'',
          'attributes' => 
          array (
            'startLine' => 39,
            'endLine' => 39,
            'startTokenPos' => 72,
            'startFilePos' => 1207,
            'endTokenPos' => 72,
            'endFilePos' => 1215,
          ),
        ),
        'docComment' => '/**
 * @event Event an event that is triggered by [[endPage()]].
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 39,
        'endLine' => 39,
        'startColumn' => 5,
        'endColumn' => 44,
      ),
      'EVENT_BEFORE_RENDER' => 
      array (
        'declaringClassName' => 'yii\\base\\View',
        'implementingClassName' => 'yii\\base\\View',
        'name' => 'EVENT_BEFORE_RENDER',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '\'beforeRender\'',
          'attributes' => 
          array (
            'startLine' => 43,
            'endLine' => 43,
            'startTokenPos' => 85,
            'startFilePos' => 1385,
            'endTokenPos' => 85,
            'endFilePos' => 1398,
          ),
        ),
        'docComment' => '/**
 * @event ViewEvent an event that is triggered by [[renderFile()]] right before it renders a view file.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 43,
        'endLine' => 43,
        'startColumn' => 5,
        'endColumn' => 54,
      ),
      'EVENT_AFTER_RENDER' => 
      array (
        'declaringClassName' => 'yii\\base\\View',
        'implementingClassName' => 'yii\\base\\View',
        'name' => 'EVENT_AFTER_RENDER',
        'modifiers' => 1,
        'type' => NULL,
        'value' => 
        array (
          'code' => '\'afterRender\'',
          'attributes' => 
          array (
            'startLine' => 47,
            'endLine' => 47,
            'startTokenPos' => 98,
            'startFilePos' => 1566,
            'endTokenPos' => 98,
            'endFilePos' => 1578,
          ),
        ),
        'docComment' => '/**
 * @event ViewEvent an event that is triggered by [[renderFile()]] right after it renders a view file.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 47,
        'endLine' => 47,
        'startColumn' => 5,
        'endColumn' => 52,
      ),
    ),
    'immediateProperties' => 
    array (
      'context' => 
      array (
        'declaringClassName' => 'yii\\base\\View',
        'implementingClassName' => 'yii\\base\\View',
        'name' => 'context',
        'modifiers' => 1,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var ViewContextInterface the context under which the [[renderFile()]] method is being invoked.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 51,
        'endLine' => 51,
        'startColumn' => 5,
        'endColumn' => 20,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'params' => 
      array (
        'declaringClassName' => 'yii\\base\\View',
        'implementingClassName' => 'yii\\base\\View',
        'name' => 'params',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[]',
          'attributes' => 
          array (
            'startLine' => 55,
            'endLine' => 55,
            'startTokenPos' => 116,
            'startFilePos' => 1840,
            'endTokenPos' => 117,
            'endFilePos' => 1841,
          ),
        ),
        'docComment' => '/**
 * @var array custom parameters that are shared among view templates.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 55,
        'endLine' => 55,
        'startColumn' => 5,
        'endColumn' => 24,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'renderers' => 
      array (
        'declaringClassName' => 'yii\\base\\View',
        'implementingClassName' => 'yii\\base\\View',
        'name' => 'renderers',
        'modifiers' => 1,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var array|null a list of available renderers indexed by their corresponding supported file extensions.
 * Each renderer may be a view renderer object or the configuration for creating the renderer object.
 * For example, the following configuration enables both Smarty and Twig view renderers:
 *
 * ```
 * [
 *     \'tpl\' => [\'class\' => \'yii\\smarty\\ViewRenderer\'],
 *     \'twig\' => [\'class\' => \'yii\\twig\\ViewRenderer\'],
 * ]
 * ```
 *
 * If no renderer is available for the given view file, the view file will be treated as a normal PHP
 * and rendered via [[renderPhpFile()]].
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 71,
        'endLine' => 71,
        'startColumn' => 5,
        'endColumn' => 22,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'defaultExtension' => 
      array (
        'declaringClassName' => 'yii\\base\\View',
        'implementingClassName' => 'yii\\base\\View',
        'name' => 'defaultExtension',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '\'php\'',
          'attributes' => 
          array (
            'startLine' => 75,
            'endLine' => 75,
            'startTokenPos' => 135,
            'startFilePos' => 2713,
            'endTokenPos' => 135,
            'endFilePos' => 2717,
          ),
        ),
        'docComment' => '/**
 * @var string the default view file extension. This will be appended to view file names if they don\'t have file extensions.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 75,
        'endLine' => 75,
        'startColumn' => 5,
        'endColumn' => 37,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'theme' => 
      array (
        'declaringClassName' => 'yii\\base\\View',
        'implementingClassName' => 'yii\\base\\View',
        'name' => 'theme',
        'modifiers' => 1,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var Theme|array|string|null the theme object or the configuration for creating the theme object.
 * If not set, it means theming is not enabled.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 80,
        'endLine' => 80,
        'startColumn' => 5,
        'endColumn' => 18,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'blocks' => 
      array (
        'declaringClassName' => 'yii\\base\\View',
        'implementingClassName' => 'yii\\base\\View',
        'name' => 'blocks',
        'modifiers' => 1,
        'type' => NULL,
        'default' => NULL,
        'docComment' => '/**
 * @var array a list of named output blocks. The keys are the block names and the values
 * are the corresponding block content. You can call [[beginBlock()]] and [[endBlock()]]
 * to capture small fragments of a view. They can be later accessed somewhere else
 * through this property.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 87,
        'endLine' => 87,
        'startColumn' => 5,
        'endColumn' => 19,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'cacheStack' => 
      array (
        'declaringClassName' => 'yii\\base\\View',
        'implementingClassName' => 'yii\\base\\View',
        'name' => 'cacheStack',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[]',
          'attributes' => 
          array (
            'startLine' => 95,
            'endLine' => 95,
            'startTokenPos' => 160,
            'startFilePos' => 3727,
            'endTokenPos' => 161,
            'endFilePos' => 3728,
          ),
        ),
        'docComment' => '/**
 * @var array|DynamicContentAwareInterface[] a list of currently active dynamic content class instances.
 * This property is used internally to implement the dynamic content caching feature. Do not modify it directly.
 * @internal
 * @deprecated Since 2.0.14. Do not use this property directly. Use methods [[getDynamicContents()]],
 * [[pushDynamicContent()]], [[popDynamicContent()]] instead.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 95,
        'endLine' => 95,
        'startColumn' => 5,
        'endColumn' => 28,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      'dynamicPlaceholders' => 
      array (
        'declaringClassName' => 'yii\\base\\View',
        'implementingClassName' => 'yii\\base\\View',
        'name' => 'dynamicPlaceholders',
        'modifiers' => 1,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[]',
          'attributes' => 
          array (
            'startLine' => 103,
            'endLine' => 103,
            'startTokenPos' => 172,
            'startFilePos' => 4172,
            'endTokenPos' => 173,
            'endFilePos' => 4173,
          ),
        ),
        'docComment' => '/**
 * @var array a list of placeholders for embedding dynamic contents. This property
 * is used internally to implement the content caching feature. Do not modify it directly.
 * @internal
 * @deprecated Since 2.0.14. Do not use this property directly. Use methods [[getDynamicPlaceholders()]],
 * [[setDynamicPlaceholders()]], [[addDynamicPlaceholder()]] instead.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 103,
        'endLine' => 103,
        'startColumn' => 5,
        'endColumn' => 37,
        'isPromoted' => false,
        'declaredAtCompileTime' => true,
        'immediateVirtual' => false,
        'immediateHooks' => 
        array (
        ),
      ),
      '_viewFiles' => 
      array (
        'declaringClassName' => 'yii\\base\\View',
        'implementingClassName' => 'yii\\base\\View',
        'name' => '_viewFiles',
        'modifiers' => 4,
        'type' => NULL,
        'default' => 
        array (
          'code' => '[]',
          'attributes' => 
          array (
            'startLine' => 109,
            'endLine' => 109,
            'startTokenPos' => 184,
            'startFilePos' => 4400,
            'endTokenPos' => 185,
            'endFilePos' => 4401,
          ),
        ),
        'docComment' => '/**
 * @var array the view files currently being rendered. There may be multiple view files being
 * rendered at a moment because one view may be rendered within another.
 */',
        'attributes' => 
        array (
        ),
        'startLine' => 109,
        'endLine' => 109,
        'startColumn' => 5,
        'endColumn' => 29,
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
 * Initializes the view component.
 */',
        'startLine' => 115,
        'endLine' => 126,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\View',
        'implementingClassName' => 'yii\\base\\View',
        'currentClassName' => 'yii\\base\\View',
        'aliasName' => NULL,
      ),
      'render' => 
      array (
        'name' => 'render',
        'parameters' => 
        array (
          'view' => 
          array (
            'name' => 'view',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 153,
            'endLine' => 153,
            'startColumn' => 28,
            'endColumn' => 32,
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
                'startLine' => 153,
                'endLine' => 153,
                'startTokenPos' => 317,
                'startFilePos' => 6702,
                'endTokenPos' => 318,
                'endFilePos' => 6703,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 153,
            'endLine' => 153,
            'startColumn' => 35,
            'endColumn' => 46,
            'parameterIndex' => 1,
            'isOptional' => true,
          ),
          'context' => 
          array (
            'name' => 'context',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 153,
                'endLine' => 153,
                'startTokenPos' => 325,
                'startFilePos' => 6717,
                'endTokenPos' => 325,
                'endFilePos' => 6720,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 153,
            'endLine' => 153,
            'startColumn' => 49,
            'endColumn' => 63,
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
 * Renders a view.
 *
 * The view to be rendered can be specified in one of the following formats:
 *
 * - [path alias](guide:concept-aliases) (e.g. "@app/views/site/index");
 * - absolute path within application (e.g. "//site/index"): the view name starts with double slashes.
 *   The actual view file will be looked for under the [[Application::viewPath|view path]] of the application.
 * - absolute path within current module (e.g. "/site/index"): the view name starts with a single slash.
 *   The actual view file will be looked for under the [[Module::viewPath|view path]] of the [[Controller::module|current module]].
 * - relative view (e.g. "index"): the view name does not start with `@` or `/`. The corresponding view file will be
 *   looked for under the [[ViewContextInterface::getViewPath()|view path]] of the view `$context`.
 *   If `$context` is not given, it will be looked for under the directory containing the view currently
 *   being rendered (i.e., this happens when rendering a view within another view).
 *
 * @param string $view the view name.
 * @param array $params the parameters (name-value pairs) that will be extracted and made available in the view file.
 * @param object|null $context the context to be assigned to the view and can later be accessed via [[context]]
 * in the view. If the context implements [[ViewContextInterface]], it may also be used to locate
 * the view file corresponding to a relative view name.
 * @return string the rendering result
 * @throws ViewNotFoundException if the view file does not exist.
 * @throws InvalidCallException if the view cannot be resolved.
 * @see renderFile()
 */',
        'startLine' => 153,
        'endLine' => 157,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\View',
        'implementingClassName' => 'yii\\base\\View',
        'currentClassName' => 'yii\\base\\View',
        'aliasName' => NULL,
      ),
      'findViewFile' => 
      array (
        'name' => 'findViewFile',
        'parameters' => 
        array (
          'view' => 
          array (
            'name' => 'view',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 170,
            'endLine' => 170,
            'startColumn' => 37,
            'endColumn' => 41,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'context' => 
          array (
            'name' => 'context',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 170,
                'endLine' => 170,
                'startTokenPos' => 378,
                'startFilePos' => 7679,
                'endTokenPos' => 378,
                'endFilePos' => 7682,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 170,
            'endLine' => 170,
            'startColumn' => 44,
            'endColumn' => 58,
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
 * Finds the view file based on the given view name.
 * @param string $view the view name or the [path alias](guide:concept-aliases) of the view file. Please refer to [[render()]]
 * on how to specify this parameter.
 * @param object|null $context the context to be assigned to the view and can later be accessed via [[context]]
 * in the view. If the context implements [[ViewContextInterface]], it may also be used to locate
 * the view file corresponding to a relative view name.
 * @return string the view file path. Note that the file may not exist.
 * @throws InvalidCallException if a relative view name is given while there is no active context to
 * determine the corresponding view file.
 */',
        'startLine' => 170,
        'endLine' => 202,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\View',
        'implementingClassName' => 'yii\\base\\View',
        'currentClassName' => 'yii\\base\\View',
        'aliasName' => NULL,
      ),
      'renderFile' => 
      array (
        'name' => 'renderFile',
        'parameters' => 
        array (
          'viewFile' => 
          array (
            'name' => 'viewFile',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 223,
            'endLine' => 223,
            'startColumn' => 32,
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
                'startLine' => 223,
                'endLine' => 223,
                'startTokenPos' => 760,
                'startFilePos' => 10240,
                'endTokenPos' => 761,
                'endFilePos' => 10241,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 223,
            'endLine' => 223,
            'startColumn' => 43,
            'endColumn' => 54,
            'parameterIndex' => 1,
            'isOptional' => true,
          ),
          'context' => 
          array (
            'name' => 'context',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 223,
                'endLine' => 223,
                'startTokenPos' => 768,
                'startFilePos' => 10255,
                'endTokenPos' => 768,
                'endFilePos' => 10258,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 223,
            'endLine' => 223,
            'startColumn' => 57,
            'endColumn' => 71,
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
 * Renders a view file.
 *
 * If [[theme]] is enabled (not null), it will try to render the themed version of the view file as long
 * as it is available.
 *
 * The method will call [[FileHelper::localize()]] to localize the view file.
 *
 * If [[renderers|renderer]] is enabled (not null), the method will use it to render the view file.
 * Otherwise, it will simply include the view file as a normal PHP file, capture its output and
 * return it as a string.
 *
 * @param string $viewFile the view file. This can be either an absolute file path or an alias of it.
 * @param array $params the parameters (name-value pairs) that will be extracted and made available in the view file.
 * @param object|null $context the context that the view should use for rendering the view. If null,
 * existing [[context]] will be used.
 * @return string the rendering result
 * @throws ViewNotFoundException if the view file does not exist
 */',
        'startLine' => 223,
        'endLine' => 266,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\View',
        'implementingClassName' => 'yii\\base\\View',
        'currentClassName' => 'yii\\base\\View',
        'aliasName' => NULL,
      ),
      'getViewFile' => 
      array (
        'name' => 'getViewFile',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @return string|bool the view file currently being rendered. False if no view file is being rendered.
 */',
        'startLine' => 271,
        'endLine' => 274,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\View',
        'implementingClassName' => 'yii\\base\\View',
        'currentClassName' => 'yii\\base\\View',
        'aliasName' => NULL,
      ),
      'getRequestedViewFile' => 
      array (
        'name' => 'getRequestedViewFile',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * @return string|bool the requested view currently being rendered. False if no view file is being rendered.
 * @since 2.0.16
 */',
        'startLine' => 280,
        'endLine' => 283,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 2,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\View',
        'implementingClassName' => 'yii\\base\\View',
        'currentClassName' => 'yii\\base\\View',
        'aliasName' => NULL,
      ),
      'beforeRender' => 
      array (
        'name' => 'beforeRender',
        'parameters' => 
        array (
          'viewFile' => 
          array (
            'name' => 'viewFile',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 293,
            'endLine' => 293,
            'startColumn' => 34,
            'endColumn' => 42,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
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
            'startLine' => 293,
            'endLine' => 293,
            'startColumn' => 45,
            'endColumn' => 51,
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
 * This method is invoked right before [[renderFile()]] renders a view file.
 * The default implementation will trigger the [[EVENT_BEFORE_RENDER]] event.
 * If you override this method, make sure you call the parent implementation first.
 * @param string $viewFile the view file to be rendered.
 * @param array $params the parameter array passed to the [[render()]] method.
 * @return bool whether to continue rendering the view file.
 */',
        'startLine' => 293,
        'endLine' => 302,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\View',
        'implementingClassName' => 'yii\\base\\View',
        'currentClassName' => 'yii\\base\\View',
        'aliasName' => NULL,
      ),
      'afterRender' => 
      array (
        'name' => 'afterRender',
        'parameters' => 
        array (
          'viewFile' => 
          array (
            'name' => 'viewFile',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 313,
            'endLine' => 313,
            'startColumn' => 33,
            'endColumn' => 41,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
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
            'startLine' => 313,
            'endLine' => 313,
            'startColumn' => 44,
            'endColumn' => 50,
            'parameterIndex' => 1,
            'isOptional' => false,
          ),
          'output' => 
          array (
            'name' => 'output',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => true,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 313,
            'endLine' => 313,
            'startColumn' => 53,
            'endColumn' => 60,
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
 * This method is invoked right after [[renderFile()]] renders a view file.
 * The default implementation will trigger the [[EVENT_AFTER_RENDER]] event.
 * If you override this method, make sure you call the parent implementation first.
 * @param string $viewFile the view file being rendered.
 * @param array $params the parameter array passed to the [[render()]] method.
 * @param string $output the rendering result of the view file. Updates to this parameter
 * will be passed back and returned by [[renderFile()]].
 */',
        'startLine' => 313,
        'endLine' => 324,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\View',
        'implementingClassName' => 'yii\\base\\View',
        'currentClassName' => 'yii\\base\\View',
        'aliasName' => NULL,
      ),
      'renderPhpFile' => 
      array (
        'name' => 'renderPhpFile',
        'parameters' => 
        array (
          '_file_' => 
          array (
            'name' => '_file_',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 340,
            'endLine' => 340,
            'startColumn' => 35,
            'endColumn' => 41,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          '_params_' => 
          array (
            'name' => '_params_',
            'default' => 
            array (
              'code' => '[]',
              'attributes' => 
              array (
                'startLine' => 340,
                'endLine' => 340,
                'startTokenPos' => 1385,
                'startFilePos' => 14873,
                'endTokenPos' => 1386,
                'endFilePos' => 14874,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 340,
            'endLine' => 340,
            'startColumn' => 44,
            'endColumn' => 57,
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
 * Renders a view file as a PHP script.
 *
 * This method treats the view file as a PHP script and includes the file.
 * It extracts the given parameters and makes them available in the view file.
 * The method captures the output of the included view file and returns it as a string.
 *
 * This method should mainly be called by view renderer or [[renderFile()]].
 *
 * @param string $_file_ the view file.
 * @param array $_params_ the parameters (name-value pairs) that will be extracted and made available in the view file.
 * @return string the rendering result
 * @throws \\Throwable
 */',
        'startLine' => 340,
        'endLine' => 367,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => true,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\View',
        'implementingClassName' => 'yii\\base\\View',
        'currentClassName' => 'yii\\base\\View',
        'aliasName' => NULL,
      ),
      'renderDynamic' => 
      array (
        'name' => 'renderDynamic',
        'parameters' => 
        array (
          'statements' => 
          array (
            'name' => 'statements',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 383,
            'endLine' => 383,
            'startColumn' => 35,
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
 * Renders dynamic content returned by the given PHP statements.
 * This method is mainly used together with content caching (fragment caching and page caching)
 * when some portions of the content (called *dynamic content*) should not be cached.
 * The dynamic content must be returned by some PHP statements.
 * @param string $statements the PHP statements for generating the dynamic content.
 * @return string the placeholder of the dynamic content, or the dynamic content if there is no
 * active content cache currently.
 *
 * Note that most methods that indirectly modify layout such as registerJS() or registerJSFile() do not
 * work with dynamic rendering.
 *
 * @see https://github.com/yiisoft/yii2/issues/17673
 */',
        'startLine' => 383,
        'endLine' => 394,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\View',
        'implementingClassName' => 'yii\\base\\View',
        'currentClassName' => 'yii\\base\\View',
        'aliasName' => NULL,
      ),
      'getDynamicPlaceholders' => 
      array (
        'name' => 'getDynamicPlaceholders',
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
        'startLine' => 399,
        'endLine' => 402,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\View',
        'implementingClassName' => 'yii\\base\\View',
        'currentClassName' => 'yii\\base\\View',
        'aliasName' => NULL,
      ),
      'setDynamicPlaceholders' => 
      array (
        'name' => 'setDynamicPlaceholders',
        'parameters' => 
        array (
          'placeholders' => 
          array (
            'name' => 'placeholders',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 407,
            'endLine' => 407,
            'startColumn' => 44,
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
 * {@inheritdoc}
 */',
        'startLine' => 407,
        'endLine' => 410,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\View',
        'implementingClassName' => 'yii\\base\\View',
        'currentClassName' => 'yii\\base\\View',
        'aliasName' => NULL,
      ),
      'addDynamicPlaceholder' => 
      array (
        'name' => 'addDynamicPlaceholder',
        'parameters' => 
        array (
          'placeholder' => 
          array (
            'name' => 'placeholder',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 415,
            'endLine' => 415,
            'startColumn' => 43,
            'endColumn' => 54,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'statements' => 
          array (
            'name' => 'statements',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 415,
            'endLine' => 415,
            'startColumn' => 57,
            'endColumn' => 67,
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
        'startLine' => 415,
        'endLine' => 426,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\View',
        'implementingClassName' => 'yii\\base\\View',
        'currentClassName' => 'yii\\base\\View',
        'aliasName' => NULL,
      ),
      'evaluateDynamicContent' => 
      array (
        'name' => 'evaluateDynamicContent',
        'parameters' => 
        array (
          'statements' => 
          array (
            'name' => 'statements',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 434,
            'endLine' => 434,
            'startColumn' => 44,
            'endColumn' => 54,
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
 * Evaluates the given PHP statements.
 * This method is mainly used internally to implement dynamic content feature.
 * @param string $statements the PHP statements to be evaluated.
 * @return mixed the return value of the PHP statements.
 */',
        'startLine' => 434,
        'endLine' => 437,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\View',
        'implementingClassName' => 'yii\\base\\View',
        'currentClassName' => 'yii\\base\\View',
        'aliasName' => NULL,
      ),
      'getDynamicContents' => 
      array (
        'name' => 'getDynamicContents',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns a list of currently active dynamic content class instances.
 * @return DynamicContentAwareInterface[] class instances supporting dynamic contents.
 * @since 2.0.14
 */',
        'startLine' => 444,
        'endLine' => 447,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\View',
        'implementingClassName' => 'yii\\base\\View',
        'currentClassName' => 'yii\\base\\View',
        'aliasName' => NULL,
      ),
      'pushDynamicContent' => 
      array (
        'name' => 'pushDynamicContent',
        'parameters' => 
        array (
          'instance' => 
          array (
            'name' => 'instance',
            'default' => NULL,
            'type' => 
            array (
              'class' => 'PHPStan\\BetterReflection\\Reflection\\ReflectionNamedType',
              'data' => 
              array (
                'name' => 'yii\\base\\DynamicContentAwareInterface',
                'isIdentifier' => false,
              ),
            ),
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 455,
            'endLine' => 455,
            'startColumn' => 40,
            'endColumn' => 77,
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
 * Adds a class instance supporting dynamic contents to the end of a list of currently active
 * dynamic content class instances.
 * @param DynamicContentAwareInterface $instance class instance supporting dynamic contents.
 * @since 2.0.14
 */',
        'startLine' => 455,
        'endLine' => 458,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\View',
        'implementingClassName' => 'yii\\base\\View',
        'currentClassName' => 'yii\\base\\View',
        'aliasName' => NULL,
      ),
      'popDynamicContent' => 
      array (
        'name' => 'popDynamicContent',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Removes a last class instance supporting dynamic contents from a list of currently active
 * dynamic content class instances.
 * @since 2.0.14
 */',
        'startLine' => 465,
        'endLine' => 468,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\View',
        'implementingClassName' => 'yii\\base\\View',
        'currentClassName' => 'yii\\base\\View',
        'aliasName' => NULL,
      ),
      'beginBlock' => 
      array (
        'name' => 'beginBlock',
        'parameters' => 
        array (
          'id' => 
          array (
            'name' => 'id',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 479,
            'endLine' => 479,
            'startColumn' => 32,
            'endColumn' => 34,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'renderInPlace' => 
          array (
            'name' => 'renderInPlace',
            'default' => 
            array (
              'code' => 'false',
              'attributes' => 
              array (
                'startLine' => 479,
                'endLine' => 479,
                'startTokenPos' => 1903,
                'startFilePos' => 19565,
                'endTokenPos' => 1903,
                'endFilePos' => 19569,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 479,
            'endLine' => 479,
            'startColumn' => 37,
            'endColumn' => 58,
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
 * Begins recording a block.
 *
 * This method is a shortcut to beginning [[Block]].
 * @param string $id the block ID.
 * @param bool $renderInPlace whether to render the block content in place.
 * Defaults to false, meaning the captured block will not be displayed.
 * @return Block the Block widget instance
 */',
        'startLine' => 479,
        'endLine' => 486,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\View',
        'implementingClassName' => 'yii\\base\\View',
        'currentClassName' => 'yii\\base\\View',
        'aliasName' => NULL,
      ),
      'endBlock' => 
      array (
        'name' => 'endBlock',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Ends recording a block.
 */',
        'startLine' => 491,
        'endLine' => 494,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\View',
        'implementingClassName' => 'yii\\base\\View',
        'currentClassName' => 'yii\\base\\View',
        'aliasName' => NULL,
      ),
      'beginContent' => 
      array (
        'name' => 'beginContent',
        'parameters' => 
        array (
          'viewFile' => 
          array (
            'name' => 'viewFile',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 514,
            'endLine' => 514,
            'startColumn' => 34,
            'endColumn' => 42,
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
                'startLine' => 514,
                'endLine' => 514,
                'startTokenPos' => 1979,
                'startFilePos' => 20830,
                'endTokenPos' => 1980,
                'endFilePos' => 20831,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 514,
            'endLine' => 514,
            'startColumn' => 45,
            'endColumn' => 56,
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
 * Begins the rendering of content that is to be decorated by the specified view.
 *
 * This method can be used to implement nested layout. For example, a layout can be embedded
 * in another layout file specified as \'@app/views/layouts/base.php\' like the following:
 *
 * ```
 * <?php $this->beginContent(\'@app/views/layouts/base.php\'); ?>
 * //...layout content here...
 * <?php $this->endContent(); ?>
 * ```
 *
 * @param string $viewFile the view file that will be used to decorate the content enclosed by this widget.
 * This can be specified as either the view file path or [path alias](guide:concept-aliases).
 * @param array $params the variables (name => value) to be extracted and made available in the decorative view.
 * @return ContentDecorator the ContentDecorator widget instance
 * @see ContentDecorator
 */',
        'startLine' => 514,
        'endLine' => 521,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\View',
        'implementingClassName' => 'yii\\base\\View',
        'currentClassName' => 'yii\\base\\View',
        'aliasName' => NULL,
      ),
      'endContent' => 
      array (
        'name' => 'endContent',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Ends the rendering of content.
 */',
        'startLine' => 526,
        'endLine' => 529,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\View',
        'implementingClassName' => 'yii\\base\\View',
        'currentClassName' => 'yii\\base\\View',
        'aliasName' => NULL,
      ),
      'beginCache' => 
      array (
        'name' => 'beginCache',
        'parameters' => 
        array (
          'id' => 
          array (
            'name' => 'id',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 551,
            'endLine' => 551,
            'startColumn' => 32,
            'endColumn' => 34,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'properties' => 
          array (
            'name' => 'properties',
            'default' => 
            array (
              'code' => '[]',
              'attributes' => 
              array (
                'startLine' => 551,
                'endLine' => 551,
                'startTokenPos' => 2056,
                'startFilePos' => 21960,
                'endTokenPos' => 2057,
                'endFilePos' => 21961,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 551,
            'endLine' => 551,
            'startColumn' => 37,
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
 * Begins fragment caching.
 *
 * This method will display cached content if it is available.
 * If not, it will start caching and would expect an [[endCache()]]
 * call to end the cache and save the content into cache.
 * A typical usage of fragment caching is as follows,
 *
 * ```
 * if ($this->beginCache($id)) {
 *     // ...generate content here
 *     $this->endCache();
 * }
 * ```
 *
 * @param string $id a unique ID identifying the fragment to be cached.
 * @param array $properties initial property values for [[FragmentCache]]
 * @return bool whether you should generate the content for caching.
 * False if the cached version is available.
 */',
        'startLine' => 551,
        'endLine' => 564,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\View',
        'implementingClassName' => 'yii\\base\\View',
        'currentClassName' => 'yii\\base\\View',
        'aliasName' => NULL,
      ),
      'endCache' => 
      array (
        'name' => 'endCache',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Ends fragment caching.
 */',
        'startLine' => 569,
        'endLine' => 572,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\View',
        'implementingClassName' => 'yii\\base\\View',
        'currentClassName' => 'yii\\base\\View',
        'aliasName' => NULL,
      ),
      'beginPage' => 
      array (
        'name' => 'beginPage',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Marks the beginning of a page.
 */',
        'startLine' => 577,
        'endLine' => 583,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\View',
        'implementingClassName' => 'yii\\base\\View',
        'currentClassName' => 'yii\\base\\View',
        'aliasName' => NULL,
      ),
      'endPage' => 
      array (
        'name' => 'endPage',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Marks the ending of a page.
 */',
        'startLine' => 588,
        'endLine' => 592,
        'startColumn' => 5,
        'endColumn' => 5,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\base',
        'declaringClassName' => 'yii\\base\\View',
        'implementingClassName' => 'yii\\base\\View',
        'currentClassName' => 'yii\\base\\View',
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