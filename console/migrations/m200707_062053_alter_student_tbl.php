<?php

use yii\db\Migration;

/**
 * Class m200707_062053_alter_student_tbl
 */
class m200707_062053_alter_student_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `student`   
            ADD COLUMN `old_password1` VARCHAR(255) NULL AFTER `password_hash`,
            ADD COLUMN `old_password2` VARCHAR(255) NULL AFTER `old_password1`,
            ADD COLUMN `old_password3` VARCHAR(255) NULL AFTER `old_password2`,
            ADD COLUMN `failed_attempt` TINYINT(1) NULL AFTER `alternate_mobile`,
            ADD COLUMN `failed_timestamp` INT(11) NULL AFTER `failed_attempt`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m200707_062053_alter_student_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m200707_062053_alter_student_tbl cannot be reverted.\n";

        return false;
    }
    */
}
