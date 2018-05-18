<?php

use yii\db\Migration;

/**
 * Class m180518_030358_alter_district_table
 */
class m180518_030358_alter_district_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `study_center`   
  DROP COLUMN `district_code`, 
  DROP INDEX `study_center_district_code`,
  DROP FOREIGN KEY `fk_study_center_district_code_district_code`;
")->execute();
        
        $this->db->createCommand("ALTER TABLE  `district`   
  DROP COLUMN `id`, 
  ADD COLUMN `state_code` MEDIUMINT NULL AFTER `regional_center_code`,
  CHANGE `code` `code` INT NOT NULL, 
  DROP INDEX `district_id`,
  ADD  INDEX `district_state_code` (`state_code`),
  ADD CONSTRAINT `fk_district_state_code_state_code1` FOREIGN KEY (`state_code`) REFERENCES  `state`(`code`) ON UPDATE NO ACTION ON DELETE RESTRICT;
")->execute();

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180518_030358_alter_district_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180518_030358_alter_district_table cannot be reverted.\n";

        return false;
    }
    */
}
