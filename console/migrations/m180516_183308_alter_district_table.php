<?php

use yii\db\Migration;

/**
 * Class m180516_183308_alter_district_table
 */
class m180516_183308_alter_district_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE  `district`   
  DROP COLUMN `state_id`, 
  DROP COLUMN `regional_center_id`, 
  ADD COLUMN `state_code` VARCHAR(2) NULL AFTER `guid`,
  ADD COLUMN `regional_center_code` VARCHAR(10) NULL AFTER `state_code`,
  CHANGE `code` `code` VARCHAR(4) CHARSET latin1 COLLATE latin1_swedish_ci NOT NULL, 
  DROP INDEX `unique_discrit_composite`,
  DROP INDEX `district_state_id`,
  DROP INDEX `district_regional_center`,
  DROP PRIMARY KEY,
  ADD PRIMARY KEY (`code`),
  ADD  INDEX `district_state_code` (`state_code`),
  ADD  INDEX `district_regional_center_code` (`regional_center_code`),
  ADD  INDEX `district_id` (`id`),
  DROP FOREIGN KEY `fk_district_state_id_state_id`,
  ADD CONSTRAINT `fk_district_state_code_state_code` FOREIGN KEY (`state_code`) REFERENCES  `state`(`code`) ON UPDATE NO ACTION ON DELETE RESTRICT,
  ADD CONSTRAINT `fk_district_created_by_user_id` FOREIGN KEY (`created_by`) REFERENCES  `user`(`id`) ON UPDATE NO ACTION ON DELETE SET NULL,
  ADD CONSTRAINT `fk_district_modified_by_user_id` FOREIGN KEY (`modified_by`) REFERENCES  `user`(`id`) ON UPDATE NO ACTION ON DELETE SET NULL;
")->execute();

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180516_183308_alter_district_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180516_183308_alter_district_table cannot be reverted.\n";

        return false;
    }
    */
}
