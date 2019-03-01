<?php

use yii\db\Migration;

/**
 * Class m190301_094758_student_subject
 */
class m190301_094758_student_subject extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
         Yii::$app->db->createCommand("ALTER TABLE `student_subject` 
                ADD COLUMN `tma_marks` SMALLINT(3) UNSIGNED NULL AFTER `transfer_of_credit_status`;
                ;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m190301_094758_student_subject cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m190301_094758_student_subject cannot be reverted.\n";

        return false;
    }
    */
}
