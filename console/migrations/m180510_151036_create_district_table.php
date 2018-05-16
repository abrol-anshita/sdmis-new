<?php

use yii\db\Migration;

/**
 * Handles the creation of table `district`.
 */
class m180510_151036_create_district_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("CREATE TABLE  `district`(  
  `id` INT NOT NULL AUTO_INCREMENT,
  `guid` VARCHAR(36),
  `state_id` INT NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `regional_center_id` INT,
  `region_code` VARCHAR(10),
  `code` VARCHAR(10),
  `is_study_center_district` TINYINT(1),
  `is_active` TINYINT(1),
  `is_deleted` TINYINT(1),
  `is_required` TINYINT(1),
  `created_by` INT,
  `modified_by` INT,
  `created_on` INT,
  `modified_on` INT,
  PRIMARY KEY (`id`),
  UNIQUE INDEX `unique_guid` (`guid`),
  UNIQUE INDEX `unique_discrit_composite` (`state_id`),
  INDEX `district_state_id` (`state_id`),
  INDEX `district_name` (`name`),
  INDEX `district_regional_center` (`regional_center_id`),
  CONSTRAINT `fk_district_state_id_state_id` FOREIGN KEY (`state_id`) REFERENCES  `state`(`id`) ON UPDATE NO ACTION ON DELETE CASCADE
);
")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('district');
    }
}
