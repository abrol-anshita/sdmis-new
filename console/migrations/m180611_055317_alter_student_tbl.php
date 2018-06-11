<?php

use yii\db\Migration;

/**
 * Class m180611_055317_alter_student_tbl
 */
class m180611_055317_alter_student_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `student`   
            ADD COLUMN `x_passing_year` VARCHAR(20) NULL AFTER `previous_roll_number`,
            ADD COLUMN `x_roll_number` VARCHAR(20) NULL AFTER `x_passing_year`,
            ADD COLUMN `x_board` SMALLINT(10) NULL AFTER `x_roll_number`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180611_055317_alter_student_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180611_055317_alter_student_tbl cannot be reverted.\n";

        return false;
    }
    */
}
