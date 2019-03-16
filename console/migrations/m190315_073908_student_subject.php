<?php

use yii\db\Migration;

/**
 * Class m190315_073908_student_subject
 */
class m190315_073908_student_subject extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        Yii::$app->db->createCommand("ALTER TABLE `student_subject` 
            ADD COLUMN `tma_status`  TINYINT(1) NOT NULL DEFAULT '0'  AFTER `tma_revised_marks`;
            ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m190315_073908_student_subject cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m190315_073908_student_subject cannot be reverted.\n";

        return false;
    }
    */
}
