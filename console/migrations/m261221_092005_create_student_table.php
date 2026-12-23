<?php

declare(strict_types=1);

use yii\db\Migration;

class m261221_092005_create_student_table extends Migration
{
    public function safeUp(): void
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%student}}', [
            'id' => $this->primaryKey(),
            'sfzh' => $this->string(18)->notNull()->unique(),
            'xm' => $this->string(20)->notNull(),
        ], $tableOptions);
    }

    public function safeDown(): void
    {
        $this->dropTable('{{%student}}');
    }
}
