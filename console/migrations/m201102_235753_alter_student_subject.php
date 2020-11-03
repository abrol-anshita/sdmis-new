<?php

use yii\db\Migration;

/**
 * Class m201102_235753_alter_student_subject
 */
class m201102_235753_alter_student_subject extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
         $this->db->createCommand("ALTER TABLE `student_subject` 
ADD COLUMN `tma_received` TINYINT(1) NULL DEFAULT 0 AFTER `tma_status`;")->execute();
   
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m201102_235753_alter_student_subject cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m201102_235753_alter_student_subject cannot be reverted.\n";

        return false;
    }
    */
}
