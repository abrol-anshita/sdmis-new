<?php

use yii\db\Migration;

/**
 * Class m201126_160037_alter_student_tbl
 */
class m201126_160037_alter_student_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `student`   
            ADD COLUMN `approved_by` INT(11) NULL AFTER `failed_timestamp`,
            ADD COLUMN `verified_by` INT(11) NULL AFTER `approved_by`,
            ADD CONSTRAINT `student_approved_by` FOREIGN KEY (`approved_by`) REFERENCES `user`(`id`),
            ADD CONSTRAINT `student_verified_by` FOREIGN KEY (`verified_by`) REFERENCES `user`(`id`);")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m201126_160037_alter_student_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m201126_160037_alter_student_tbl cannot be reverted.\n";

        return false;
    }
    */
}
