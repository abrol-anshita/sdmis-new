<?php

use yii\db\Migration;

/**
 * Class m190305_114139_student_subject
 */
class m190305_114139_student_subject extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        Yii::$app->db->createCommand("ALTER TABLE `student_subject` 
                ADD COLUMN `tma_revised_marks` SMALLINT(3) UNSIGNED NULL AFTER `tma_marks`;
                ;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m190305_114139_student_subject cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m190305_114139_student_subject cannot be reverted.\n";

        return false;
    }
    */
}
