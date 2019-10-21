<?php

use yii\db\Migration;

/**
 * Class m191021_065056_alter_exam_center_calendar_tbl
 */
class m191021_065056_alter_exam_center_calendar_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `exam_center_calendar`   
            CHANGE `seats_available` `seats_available` INT(11) NOT NULL,
            CHANGE `seats_consume` `seats_consume` INT(11) DEFAULT 0  NOT NULL,
            CHANGE `created_by` `created_by` INT(11) NULL;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m191021_065056_alter_exam_center_calendar_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m191021_065056_alter_exam_center_calendar_tbl cannot be reverted.\n";

        return false;
    }
    */
}
