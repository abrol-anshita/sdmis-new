<?php

use yii\db\Migration;

/**
 * Class m180702_073303_alter_study_center_seat_table
 */
class m180702_073303_alter_study_center_seat_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `study_center_seat`   
  DROP COLUMN `study_center_code`, 
  ADD COLUMN `study_center_id` INT NULL FIRST,
  CHANGE `academic_year_code` `academic_year_code` SMALLINT(6) NULL, 
  DROP INDEX `study_center_seat_study_center_code`,
  ADD  INDEX `seats_available_study_center_id` (`study_center_id`),
  DROP FOREIGN KEY `fk_study_center_seat_study_center_code_study_center_code`,
  ADD CONSTRAINT `fk_study_center_seat_study_center_id` FOREIGN KEY (`study_center_id`) REFERENCES `study_center`(`id`) ON UPDATE NO ACTION ON DELETE RESTRICT,
  ADD CONSTRAINT `fk_study_center_seat_academic_year_code` FOREIGN KEY (`academic_year_code`) REFERENCES `academic_year`(`code`) ON UPDATE NO ACTION ON DELETE RESTRICT;
")->execute();

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180702_073303_alter_study_center_seat_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180702_073303_alter_study_center_seat_table cannot be reverted.\n";

        return false;
    }
    */
}
