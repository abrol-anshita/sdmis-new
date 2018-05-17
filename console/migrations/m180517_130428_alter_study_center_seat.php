<?php

use yii\db\Migration;

/**
 * Class m180517_130428_alter_study_center_seat
 */
class m180517_130428_alter_study_center_seat extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE  `seats_available`   
  DROP COLUMN `study_center_code`, 
  ADD COLUMN `study_center_id` INT NULL FIRST, 
  DROP INDEX `seats_available_study_center_code`,
  ADD  INDEX `seats_available_study_center_id` (`study_center_id`),
  ADD CONSTRAINT `seats_available_study_center_id` FOREIGN KEY (`study_center_id`) REFERENCES  `study_center`(`id`) ON UPDATE NO ACTION ON DELETE RESTRICT;

RENAME TABLE `seats_available` TO  `study_center_seat`;
")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180517_130428_alter_study_center_seat cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180517_130428_alter_study_center_seat cannot be reverted.\n";

        return false;
    }
    */
}
