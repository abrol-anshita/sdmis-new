<?php

use yii\db\Migration;

/**
 * Handles the creation of table `state`.
 */
class m180509_114555_create_state_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
                $this->db->createCommand("CREATE TABLE `state`(  
          `id` INT NOT NULL AUTO_INCREMENT,
          `guid` VARCHAR(36),
          `country_id` INT,
          `name` VARCHAR(100) NOT NULL,
          `shortcode` VARCHAR(2),
          `code` VARCHAR(2),
          `is_aadhaar_state` TINYINT(1),
          `is_study_center_state` TINYINT(1),
          `pincode` VARCHAR(100),
          `is_active` TINYINT(1),
          `is_deleted` TINYINT(1) DEFAULT 0,
          `created_by` INT,
          `modified_by` INT,
          `created_on` INT,
          `modified_on` INT,
          PRIMARY KEY (`id`),
          UNIQUE INDEX `unique_guid` (`guid`),
          UNIQUE INDEX `unique_name` (`name`),
          INDEX `state_country_id` (`country_id`),
          INDEX `state_name` (`name`),
          INDEX `state_created_by` (`created_by`),
          CONSTRAINT `fk_state_created_by_user_id` FOREIGN KEY (`created_by`) REFERENCES  `user`(`id`) ON UPDATE NO ACTION ON DELETE SET NULL,
          CONSTRAINT `fk_state_modified_by_user_id` FOREIGN KEY (`modified_by`) REFERENCES  `user`(`id`) ON UPDATE NO ACTION ON DELETE SET NULL,
          CONSTRAINT `fk_state_country_id_country_id` FOREIGN KEY (`country_id`) REFERENCES  `country`(`id`) ON UPDATE NO ACTION ON DELETE CASCADE
        );
        ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('state');
    }
}
