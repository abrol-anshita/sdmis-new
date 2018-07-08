<?php

use yii\db\Migration;

/**
 * Class m180707_100025_alter_student_table
 */
class m180707_100025_alter_student_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `student` ADD COLUMN `reference_no` VARCHAR(12) NULL AFTER `guid`; ")->execute();
        $this->db->createCommand("ALTER TABLE `student` ADD COLUMN `registration_date` DATE NULL AFTER `pay_status`; ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180707_100025_alter_student_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180707_100025_alter_student_table cannot be reverted.\n";

        return false;
    }
    */
}
