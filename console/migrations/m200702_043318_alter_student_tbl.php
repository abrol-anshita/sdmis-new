<?php

use yii\db\Migration;

/**
 * Class m200702_043318_alter_student_tbl
 */
class m200702_043318_alter_student_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `student`   
            ADD COLUMN `is_nta` TINYINT(1) DEFAULT 0  NOT NULL AFTER `created_on`,
            ADD COLUMN `nta_application_no` VARCHAR(12) NULL AFTER `is_nta`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m200702_043318_alter_student_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m200702_043318_alter_student_tbl cannot be reverted.\n";

        return false;
    }
    */
}
