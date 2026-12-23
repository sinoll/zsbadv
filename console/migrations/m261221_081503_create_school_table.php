<?php

declare(strict_types=1);

use yii\db\Migration;

class m261221_081503_create_school_table extends Migration
{
    public function safeUp(): void
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%school}}', [
            'id' => $this->primaryKey(),
            'school_code' => $this->string(6)->notNull()->unique(),
            'school_name' => $this->string(20)->notNull(),
        ], $tableOptions);

        $this->insert('{{%school}}', [
            'school_code' => '030901',
            'school_name' => '红山中学',
        ]);
        $this->insert('{{%school}}', [
            'school_code' => '030902',
            'school_name' => '城关中学',
        ]);
        $this->insert('{{%school}}', [
            'school_code' => '030903',
            'school_name' => '南寨中学',
        ]);
        $this->insert('{{%school}}', [
            'school_code' => '030904',
            'school_name' => '寇家河中学',
        ]);
        $this->insert('{{%school}}', [
            'school_code' => '030905',
            'school_name' => '招办报名点',
        ]);
    }

    public function safeDown(): void
    {
        $this->dropTable('{{%school}}');
    }
}
