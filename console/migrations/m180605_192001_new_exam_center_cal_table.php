<?php

use yii\db\Migration;

/**
 * Class m180605_192001_new_exam_center_cal_table
 */
class m180605_192001_new_exam_center_cal_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("CREATE TABLE `exam_center_calendar`( `exam_center_id` INT, `date` DATE, `created_by` INT, `created_on` INT, CONSTRAINT `exam_center_calendar_center_id` FOREIGN KEY (`exam_center_id`) REFERENCES `exam_center`(`id`) ON UPDATE NO ACTION ON DELETE RESTRICT, CONSTRAINT `exam_center_calendar_created_by` FOREIGN KEY (`created_by`) REFERENCES `user`(`id`) ON UPDATE NO ACTION ON DELETE RESTRICT ); ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180605_192001_new_exam_center_cal_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180605_192001_new_exam_center_cal_table cannot be reverted.\n";

        return false;
    }
    */
}
