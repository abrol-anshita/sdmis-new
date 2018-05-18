<?php

use yii\db\Migration;

/**
 * Class m180518_182449_alter_study_center_tbl
 */
class m180518_182449_alter_study_center_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE  `study_center`   
  ADD COLUMN `country_code` SMALLINT NULL AFTER `regional_center_code`,
  ADD COLUMN `state_code` MEDIUMINT NULL AFTER `country_code`,
  ADD COLUMN `district_code` INT NULL AFTER `state_code`,
  CHANGE `course_code` `course_code` VARCHAR(4) CHARSET latin1 COLLATE latin1_swedish_ci NULL  AFTER `district_code`,
  CHANGE `study_medium_code` `study_medium_code` VARCHAR(4) CHARSET latin1 COLLATE latin1_swedish_ci NULL  AFTER `course_code`, 
  ADD  INDEX `studey_center_country_code` (`country_code`),
  ADD  INDEX `studey_center_state_code` (`state_code`),
  ADD  INDEX `studey_center_district_code` (`district_code`),
  ADD CONSTRAINT `fk_study_center_country_code_country_code` FOREIGN KEY (`country_code`) REFERENCES  `country`(`code`) ON UPDATE NO ACTION ON DELETE RESTRICT,
  ADD CONSTRAINT `fk_study_center_state_code_state_code` FOREIGN KEY (`state_code`) REFERENCES  `state`(`code`) ON UPDATE NO ACTION ON DELETE RESTRICT,
  ADD CONSTRAINT `fk_study_center_district_code_district_code` FOREIGN KEY (`district_code`) REFERENCES `district`(`code`) ON UPDATE NO ACTION ON DELETE RESTRICT;
")->execute();

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180518_182449_alter_study_center_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180518_182449_alter_study_center_tbl cannot be reverted.\n";

        return false;
    }
    */
}
