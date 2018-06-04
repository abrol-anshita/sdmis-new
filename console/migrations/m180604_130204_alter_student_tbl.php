<?php

use yii\db\Migration;

/**
 * Class m180604_130204_alter_student_tbl
 */
class m180604_130204_alter_student_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `student`   
            ADD COLUMN `previous_board` SMALLINT(6) NULL AFTER `application_for`,
            ADD COLUMN `previous_roll_number` VARCHAR(20) NULL AFTER `previous_year_of_passing`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180604_130204_alter_student_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180604_130204_alter_student_tbl cannot be reverted.\n";

        return false;
    }
    */
}
