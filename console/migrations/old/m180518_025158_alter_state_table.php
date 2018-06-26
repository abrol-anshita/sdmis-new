<?php

use yii\db\Migration;

/**
 * Class m180518_025158_alter_state_table
 */
class m180518_025158_alter_state_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `district`   
  DROP COLUMN `state_code`, 
  DROP INDEX `district_state_code`,
  DROP FOREIGN KEY `fk_district_state_code_state_code`;
")->execute();
        $this->db->createCommand("ALTER TABLE `study_center`   
  DROP COLUMN `state_code`, 
  DROP INDEX `study_center_state_code`,
  DROP FOREIGN KEY `fk_study_center_state_code_state_code`;
")->execute();
        
        $this->db->createCommand("ALTER TABLE `state`   
  DROP COLUMN `id`, 
  ADD COLUMN `country_code` SMALLINT NULL AFTER `guid`,
  CHANGE `code` `code` MEDIUMINT NOT NULL, 
  DROP INDEX `state_id`,
  ADD  INDEX `state_country_code` (`country_code`),
  ADD CONSTRAINT `fk_state_country_code_country_code2` FOREIGN KEY (`country_code`) REFERENCES  `country`(`code`) ON UPDATE NO ACTION ON DELETE RESTRICT;
")->execute();

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180518_025158_alter_state_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180518_025158_alter_state_table cannot be reverted.\n";

        return false;
    }
    */
}
