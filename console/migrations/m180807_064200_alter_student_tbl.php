<?php

use yii\db\Migration;

/**
 * Class m180807_064200_alter_student_tbl
 */
class m180807_064200_alter_student_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `student`   
            ADD COLUMN `is_nepia` TINYINT(1) DEFAULT 0 NULL AFTER `registration_date`,
            ADD COLUMN `command_id` TINYINT(1) DEFAULT 0 NULL AFTER `is_nepia`,
            ADD COLUMN `is_army_ward` TINYINT(1) DEFAULT 0 NULL AFTER `command_id`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180807_064200_alter_student_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180807_064200_alter_student_tbl cannot be reverted.\n";

        return false;
    }
    */
}
