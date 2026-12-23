<?php

declare(strict_types=1);

use yii\db\Migration;

class m261221_095136_create_zk_table extends Migration
{
    public function safeUp(): void
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%zk}}', [
            'id' => $this->primaryKey(),
            'stu_id' => $this->integer()->notNull()->comment('学生id'),
            'bmh' => $this->string(12)->notNull()->comment('报名号'),
            'bmYear' => $this->smallInteger()->notNull()->comment('报名年份'),
            'school_code' => $this->string(6)->notNull()->comment('学校代码'),
            'zkzh' => $this->string(12)->null()->comment('准考证号'),
            'yw' => $this->decimal(5, 2)->null()->comment('语文成绩'),
            'sx' => $this->decimal(5, 2)->null()->comment('数学成绩'),
            'yy' => $this->decimal(5, 2)->null()->comment('英语成绩'),
            'wlcj' => $this->decimal(5, 2)->null()->comment('物理成绩'),
            'hxcj' => $this->decimal(5, 2)->null()->comment('化学成绩'),
            'ls' => $this->decimal(5, 2)->null()->comment('历史成绩'),
            'df' => $this->decimal(5, 2)->null()->comment('道法成绩'),
            'tyzf' => $this->decimal(5, 2)->null()->comment('体育总分'),
            'zcj' => $this->decimal(6, 2)->null()->comment('总成绩'),
        ], $tableOptions);

        $this->createIndex('idx-zk-stu_id', '{{%zk}}', 'stu_id');
        $this->createIndex('idx-zk-school_code', '{{%zk}}', 'school_code');
        $this->addForeignKey(
            'fk-zk-stu_id',
            '{{%zk}}',
            'stu_id',
            '{{%student}}',
            'id',
            'RESTRICT',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk-zk-school_code',
            '{{%zk}}',
            'school_code',
            '{{%school}}',
            'school_code',
            'RESTRICT',
            'CASCADE'
        );
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk-zk-school_code', '{{%zk}}');
        $this->dropForeignKey('fk-zk-stu_id', '{{%zk}}');
        $this->dropTable('{{%zk}}');
    }
}
