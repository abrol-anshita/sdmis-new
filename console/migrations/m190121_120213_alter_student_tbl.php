<?php

use yii\db\Migration;

/**
 * Class m190121_120213_alter_student_tbl
 */
class m190121_120213_alter_student_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `student`   
        ADD COLUMN `is_special_category` TINYINT(1) NULL AFTER `is_exam_fee`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m190121_120213_alter_student_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m190121_120213_alter_student_tbl cannot be reverted.\n";

        return false;
    }
    */
}
