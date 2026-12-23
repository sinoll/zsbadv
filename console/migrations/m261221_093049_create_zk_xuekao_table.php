<?php

declare(strict_types=1);

use yii\db\Migration;

class m261221_093049_create_zk_xuekao_table extends Migration
{
    public function safeUp(): void
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB';
        }

        $this->createTable('{{%zk_xuekao}}', [
            'id' => $this->primaryKey(),
            'stu_id' => $this->integer()->null()->comment('学生id'),
            'bmh' => $this->string(12)->notNull()->comment('报名号'),
            'bmYear' => $this->smallInteger()->notNull()->comment('年份'),
            'school_code' => $this->string(6)->notNull()->comment('学校id'),
            'zkzh' => $this->string(12)->null()->comment('准考证号'),
            'sw' => $this->decimal(5, 2)->null()->comment('生物成绩'),
            'dl' => $this->decimal(5, 2)->null()->comment('地理成绩'),
            'swsy' => $this->decimal(5, 2)->null()->comment('生物实验'),
            'xxjs' => $this->decimal(5, 2)->null()->comment('信息技术'),
            'bz' => $this->string(255)->null()->comment('备注是否补考成绩等'),
        ], $tableOptions);

        $this->createIndex(
            'idx-zk_xuekao-school_code',
            '{{%zk_xuekao}}',
            'school_code'
        );
        $this->createIndex(
            'idx-zk_xuekao-stu_id',
            '{{%zk_xuekao}}',
            'stu_id'
        );
        $this->addForeignKey(
            'fk-zk_xuekao-stu_id',
            '{{%zk_xuekao}}',
            'stu_id',
            '{{%student}}',
            'id',
            'RESTRICT',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk-zk_xuekao-school_code',
            '{{%zk_xuekao}}',
            'school_code',
            '{{%school}}',
            'school_code',
            'RESTRICT',
            'CASCADE'
        );
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk-zk_xuekao-school_code', '{{%zk_xuekao}}');
        $this->dropForeignKey('fk-zk_xuekao-stu_id', '{{%zk_xuekao}}');
        $this->dropTable('{{%zk_xuekao}}');
    }
}
