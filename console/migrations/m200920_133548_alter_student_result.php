<?php

use yii\db\Migration;

/**
 * Class m200920_133548_alter_student_result
 */
class m200920_133548_alter_student_result extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
         $this->db->createCommand("ALTER TABLE `student_result` 
ADD COLUMN `other_name` VARCHAR(100) NULL DEFAULT NULL AFTER `subject_code`;
;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m200920_133548_alter_student_result cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m200920_133548_alter_student_result cannot be reverted.\n";

        return false;
    }
    */
}
