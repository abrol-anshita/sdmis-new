<?php

use yii\db\Migration;

/**
 * Class m180724_180041_alter_student_table
 */
class m180724_180041_alter_student_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `student` ADD COLUMN `regional_code` INT NULL AFTER `course_code`, ADD CONSTRAINT `student_regional_code` FOREIGN KEY (`regional_code`) REFERENCES `regional`(`code`) ON UPDATE NO ACTION; ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180724_180041_alter_student_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180724_180041_alter_student_table cannot be reverted.\n";

        return false;
    }
    */
}
