<?php

use yii\db\Migration;

/**
 * Class m180516_121508_alter_state_table
 */
class m180516_121508_alter_state_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `state`   
  DROP COLUMN `country_id`, 
  DROP COLUMN `shortcode`, 
  ADD COLUMN `country_code` VARCHAR(2) NULL AFTER `guid`,
  CHANGE `code` `code` VARCHAR(2) CHARSET latin1 COLLATE latin1_swedish_ci NOT NULL, 
  DROP INDEX `unique_shortcode`,
  DROP INDEX `state_country_id`,
  DROP PRIMARY KEY,
  ADD PRIMARY KEY (`code`),
  ADD  INDEX `state_id` (`id`),
  DROP FOREIGN KEY `fk_state_country_id_country_id`,
  ADD CONSTRAINT `fk_state_country_code_country_code` FOREIGN KEY (`country_code`) REFERENCES  `country`(`code`) ON UPDATE NO ACTION ON DELETE RESTRICT;
")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180516_121508_alter_state_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180516_121508_alter_state_table cannot be reverted.\n";

        return false;
    }
    */
}
