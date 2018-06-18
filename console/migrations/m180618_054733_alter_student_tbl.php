<?php

use yii\db\Migration;

/**
 * Class m180618_054733_alter_student_tbl
 */
class m180618_054733_alter_student_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `student`   
            ADD COLUMN `academic_year_code` SMALLINT(6) NULL AFTER `guid`, 
            ADD  INDEX `student_academic_year_code` (`academic_year_code`);")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180618_054733_alter_student_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180618_054733_alter_student_tbl cannot be reverted.\n";

        return false;
    }
    */
}
