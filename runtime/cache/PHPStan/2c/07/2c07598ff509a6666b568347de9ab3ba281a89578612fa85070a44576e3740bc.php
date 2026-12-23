<?php declare(strict_types = 1);

// osfsl-D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2/web/IdentityInterface.php-PHPStan\BetterReflection\Reflection\ReflectionClass-yii\web\IdentityInterface
return \PHPStan\Cache\CacheItem::__set_state(array(
   'variableKey' => 'v2-32628d8bf42e01ed8a62b167d13a2d848271efce47cd4ec75ab5497635576c10-8.3.29-6.70.0.0',
   'data' => 
  array (
    'locatedSource' => 
    array (
      'class' => 'PHPStan\\BetterReflection\\SourceLocator\\Located\\LocatedSource',
      'data' => 
      array (
        'name' => 'yii\\web\\IdentityInterface',
        'filename' => 'D:/ser/htdocs/zsb-adv/vendor/composer/../yiisoft/yii2/web/IdentityInterface.php',
      ),
    ),
    'namespace' => 'yii\\web',
    'name' => 'yii\\web\\IdentityInterface',
    'shortName' => 'IdentityInterface',
    'isInterface' => true,
    'isTrait' => false,
    'isEnum' => false,
    'isBackedEnum' => false,
    'modifiers' => 0,
    'docComment' => '/**
 * IdentityInterface is the interface that should be implemented by a class providing identity information.
 *
 * This interface can typically be implemented by a user model class. For example, the following
 * code shows how to implement this interface by a User ActiveRecord class:
 *
 * ```
 * class User extends ActiveRecord implements IdentityInterface
 * {
 *     public static function findIdentity($id)
 *     {
 *         return static::findOne($id);
 *     }
 *
 *     public static function findIdentityByAccessToken($token, $type = null)
 *     {
 *         return static::findOne([\'access_token\' => $token]);
 *     }
 *
 *     public function getId()
 *     {
 *         return $this->id;
 *     }
 *
 *     public function getAuthKey()
 *     {
 *         return $this->authKey;
 *     }
 *
 *     public function validateAuthKey($authKey)
 *     {
 *         return $this->authKey === $authKey;
 *     }
 * }
 * ```
 *
 * In some situations not all of these methods are required to be implemented.
 * For example, if your application is a pure stateless RESTful application,
 * you would only need to implement [[yii\\web\\IdentityInterface::findIdentityByAccessToken()|findIdentityByAccessToken()]]
 * and [[yii\\web\\IdentityInterface::getId()|getId()]] while leaving all other methods with an empty body.
 * Or if your application uses session only authentication, you would need to implement all the methods
 * except [[yii\\web\\IdentityInterface::findIdentityByAccessToken()|findIdentityByAccessToken()]].
 *
 * @author Qiang Xue <qiang.xue@gmail.com>
 * @since 2.0
 */',
    'attributes' => 
    array (
    ),
    'startLine' => 56,
    'endLine' => 110,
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
    ),
    'immediateMethods' => 
    array (
      'findIdentity' => 
      array (
        'name' => 'findIdentity',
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
            'startLine' => 65,
            'endLine' => 65,
            'startColumn' => 41,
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
 * Finds an identity by the given ID.
 * @param string|int $id the ID to be looked for
 * @return IdentityInterface|null the identity object that matches the given ID.
 * Null should be returned if such an identity cannot be found
 * or the identity is not in an active state (disabled, deleted, etc.)
 */',
        'startLine' => 65,
        'endLine' => 65,
        'startColumn' => 5,
        'endColumn' => 45,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'yii\\web',
        'declaringClassName' => 'yii\\web\\IdentityInterface',
        'implementingClassName' => 'yii\\web\\IdentityInterface',
        'currentClassName' => 'yii\\web\\IdentityInterface',
        'aliasName' => NULL,
      ),
      'findIdentityByAccessToken' => 
      array (
        'name' => 'findIdentityByAccessToken',
        'parameters' => 
        array (
          'token' => 
          array (
            'name' => 'token',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 76,
            'endLine' => 76,
            'startColumn' => 54,
            'endColumn' => 59,
            'parameterIndex' => 0,
            'isOptional' => false,
          ),
          'type' => 
          array (
            'name' => 'type',
            'default' => 
            array (
              'code' => 'null',
              'attributes' => 
              array (
                'startLine' => 76,
                'endLine' => 76,
                'startTokenPos' => 47,
                'startFilePos' => 2898,
                'endTokenPos' => 47,
                'endFilePos' => 2901,
              ),
            ),
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 76,
            'endLine' => 76,
            'startColumn' => 62,
            'endColumn' => 73,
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
 * Finds an identity by the given token.
 * @param mixed $token the token to be looked for
 * @param mixed $type the type of the token. The value of this parameter depends on the implementation.
 * For example, [[\\yii\\filters\\auth\\HttpBearerAuth]] will set this parameter to be `yii\\filters\\auth\\HttpBearerAuth`.
 * @return IdentityInterface|null the identity object that matches the given token.
 * Null should be returned if such an identity cannot be found
 * or the identity is not in an active state (disabled, deleted, etc.)
 */',
        'startLine' => 76,
        'endLine' => 76,
        'startColumn' => 5,
        'endColumn' => 75,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 17,
        'namespace' => 'yii\\web',
        'declaringClassName' => 'yii\\web\\IdentityInterface',
        'implementingClassName' => 'yii\\web\\IdentityInterface',
        'currentClassName' => 'yii\\web\\IdentityInterface',
        'aliasName' => NULL,
      ),
      'getId' => 
      array (
        'name' => 'getId',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns an ID that can uniquely identify a user identity.
 * @return string|int an ID that uniquely identifies a user identity.
 */',
        'startLine' => 82,
        'endLine' => 82,
        'startColumn' => 5,
        'endColumn' => 28,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\web',
        'declaringClassName' => 'yii\\web\\IdentityInterface',
        'implementingClassName' => 'yii\\web\\IdentityInterface',
        'currentClassName' => 'yii\\web\\IdentityInterface',
        'aliasName' => NULL,
      ),
      'getAuthKey' => 
      array (
        'name' => 'getAuthKey',
        'parameters' => 
        array (
        ),
        'returnsReference' => false,
        'returnType' => NULL,
        'attributes' => 
        array (
        ),
        'docComment' => '/**
 * Returns a key that can be used to check the validity of a given identity ID.
 *
 * The key should be unique for each individual user, and should be persistent
 * so that it can be used to check the validity of the user identity.
 *
 * The space of such keys should be big enough to defeat potential identity attacks.
 *
 * The returned key is used to validate session and auto-login (if [[User::enableAutoLogin]] is enabled).
 *
 * Make sure to invalidate earlier issued authKeys when you implement force user logout, password change and
 * other scenarios, that require forceful access revocation for old sessions.
 *
 * @return string|null a key that is used to check the validity of a given identity ID.
 * @see validateAuthKey()
 */',
        'startLine' => 100,
        'endLine' => 100,
        'startColumn' => 5,
        'endColumn' => 33,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\web',
        'declaringClassName' => 'yii\\web\\IdentityInterface',
        'implementingClassName' => 'yii\\web\\IdentityInterface',
        'currentClassName' => 'yii\\web\\IdentityInterface',
        'aliasName' => NULL,
      ),
      'validateAuthKey' => 
      array (
        'name' => 'validateAuthKey',
        'parameters' => 
        array (
          'authKey' => 
          array (
            'name' => 'authKey',
            'default' => NULL,
            'type' => NULL,
            'isVariadic' => false,
            'byRef' => false,
            'isPromoted' => false,
            'attributes' => 
            array (
            ),
            'startLine' => 109,
            'endLine' => 109,
            'startColumn' => 37,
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
 * Validates the given auth key.
 *
 * @param string $authKey the given auth key
 * @return bool|null whether the given auth key is valid.
 * @see getAuthKey()
 */',
        'startLine' => 109,
        'endLine' => 109,
        'startColumn' => 5,
        'endColumn' => 46,
        'couldThrow' => false,
        'isClosure' => false,
        'isGenerator' => false,
        'isVariadic' => false,
        'modifiers' => 1,
        'namespace' => 'yii\\web',
        'declaringClassName' => 'yii\\web\\IdentityInterface',
        'implementingClassName' => 'yii\\web\\IdentityInterface',
        'currentClassName' => 'yii\\web\\IdentityInterface',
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