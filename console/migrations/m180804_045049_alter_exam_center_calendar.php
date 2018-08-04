<?php

use yii\db\Migration;

/**
 * Class m180804_045049_alter_exam_center_calendar
 */
class m180804_045049_alter_exam_center_calendar extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `exam_center_calendar`   
            ADD COLUMN `seats_available` INT NULL AFTER `date`,
            ADD COLUMN `seats_consume` INT NULL AFTER `seats_available`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180804_045049_alter_exam_center_calendar cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180804_045049_alter_exam_center_calendar cannot be reverted.\n";

        return false;
    }
    */
}
