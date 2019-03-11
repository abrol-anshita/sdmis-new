<?php

use yii\db\Migration;

/**
 * Class m190305_075513_alter_student_tbl
 */
class m190305_075513_alter_student_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        Yii::$app->db->createCommand("ALTER TABLE `student`   
        ADD COLUMN `previous_qualification_status` TINYINT(1) DEFAULT 0  NULL AFTER `is_toc`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m190305_075513_alter_student_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m190305_075513_alter_student_tbl cannot be reverted.\n";

        return false;
    }
    */
}
