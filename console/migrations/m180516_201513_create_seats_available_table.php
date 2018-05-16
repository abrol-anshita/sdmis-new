<?php

use yii\db\Migration;

/**
 * Handles the creation of table `seats_available`.
 */
class m180516_201513_create_seats_available_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("CREATE TABLE  `seats_available`(  
  `study_center_code` VARCHAR(6),
  `stream_code` VARCHAR(6),
  `block_code` VARCHAR(6),
  `seats_available` VARCHAR(20),
  `seats_consumed` VARCHAR(20),
  `academic_year_code` VARCHAR(4),
  INDEX `seats_available_study_center_code` (`study_center_code`),
  INDEX `seats_available_stream_code` (`stream_code`),
  INDEX `seats_available_block_code` (`block_code`),
  INDEX `seats_available_academic_year_code` (`academic_year_code`)
);
")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('seats_available');
    }
}
