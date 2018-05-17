<?php

use yii\db\Migration;

/**
 * Class m180517_125926_alter_study_center_table
 */
class m180517_125926_alter_study_center_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE  `study_center`   
  DROP INDEX `id`,
  DROP PRIMARY KEY,
  ADD PRIMARY KEY (`id`),
  ADD  UNIQUE INDEX `unique_guid` (`guid`),
  ADD  UNIQUE INDEX `unique_name` (`name`),
  ADD  UNIQUE INDEX `unique_code` (`code`),
  ADD  INDEX `study_center_name` (`name`),
  ADD  INDEX `study_center_regional_center_code` (`regional_center_code`),
  ADD  INDEX `study_center_country_code` (`country_code`),
  ADD  INDEX `study_center_state_code` (`state_code`),
  ADD  INDEX `study_center_district_code` (`district_code`),
  ADD CONSTRAINT `fk_study_center_country_code_country_code` FOREIGN KEY (`country_code`) REFERENCES  `country`(`code`) ON UPDATE NO ACTION ON DELETE RESTRICT,
  ADD CONSTRAINT `fk_study_center_state_code_state_code` FOREIGN KEY (`state_code`) REFERENCES  `state`(`code`) ON UPDATE NO ACTION ON DELETE RESTRICT,
  ADD CONSTRAINT `fk_study_center_district_code_district_code` FOREIGN KEY (`district_code`) REFERENCES  `district`(`code`) ON UPDATE NO ACTION ON DELETE RESTRICT;
")->execute();

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180517_125926_alter_study_center_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180517_125926_alter_study_center_table cannot be reverted.\n";

        return false;
    }
    */
}
