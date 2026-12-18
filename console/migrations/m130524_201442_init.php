<?php

declare(strict_types=1);

use yii\db\Migration;

class m130524_201442_init extends Migration
{
    public function safeUp(): void
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            // https://stackoverflow.com/questions/766809/whats-the-difference-between-utf8-general-ci-and-utf8-unicode-ci
            $tableOptions = 'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%user}}', [
            'id' => $this->primaryKey(),
            'username' => $this->string()->notNull()->unique(),
            'auth_key' => $this->string(32)->notNull(),
            'password_hash' => $this->string()->notNull(),
            'password_reset_token' => $this->string()->unique(),
            'email' => $this->string()->notNull()->unique(),

            'status' => $this->smallInteger()->notNull()->defaultValue(10),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),

            'verification_token' => $this->string()->defaultValue(null),

            'last_login_ip' => $this->string(45)->defaultValue(null),
            'last_login_at' => $this->integer()->defaultValue(null),
            'last_login_ua' => $this->string(255)->defaultValue(null),
            'login_count' => $this->smallInteger()->notNull()->defaultValue(0),
        ], $tableOptions);

        $now = time();
        $this->insert('{{%user}}', [
            'username' => 'default',
            'auth_key' => Yii::$app->security->generateRandomString(),
            'password_hash' => Yii::$app->security->generatePasswordHash('default'),
            'email' => 'default@zsb.net', 
            'status' => 10,            
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $this->insert('{{%user}}', [
            'username' => 'zk',
            'auth_key' => Yii::$app->security->generateRandomString(),
            'password_hash' => Yii::$app->security->generatePasswordHash('zk@01'),
            'email' => 'zk@zsb.net', 
            'status' => 10,            
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $this->insert('{{%user}}', [
            'username' => 'gk',
            'auth_key' => Yii::$app->security->generateRandomString(),
            'password_hash' => Yii::$app->security->generatePasswordHash('gk@01'),
            'email' => 'gk@zsb.net', 
            'status' => 10,            
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $this->insert('{{%user}}', [
            'username' => 'xk',
            'auth_key' => Yii::$app->security->generateRandomString(),
            'password_hash' => Yii::$app->security->generatePasswordHash('xk@01'),
            'email' => 'xk@zsb.net', 
            'status' => 10,            
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $this->insert('{{%user}}', [
            'username' => 'gl',
            'auth_key' => Yii::$app->security->generateRandomString(),
            'password_hash' => Yii::$app->security->generatePasswordHash('gl@01'),
            'email' => 'gl@zsb.net', 
            'status' => 10,            
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    public function safeDown(): void
    {
        $this->dropTable('{{%user}}');
    }
}
