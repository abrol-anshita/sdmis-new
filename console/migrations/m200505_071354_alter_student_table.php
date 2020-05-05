<?php

use yii\db\Migration;

/**
 * Class m200505_071354_alter_student_table
 */
class m200505_071354_alter_student_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand('ALTER TABLE `student`   
                                    ADD COLUMN `marksheet_received` TINYINT(1) DEFAULT 0  NULL AFTER `is_toc`;
                                  pl add migration')->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m200505_071354_alter_student_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m200505_071354_alter_student_table cannot be reverted.\n";

        return false;
    }
    */
}
