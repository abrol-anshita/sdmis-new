<?php

use yii\db\Migration;

/**
 * Class m180516_181907_alter_state_table
 */
class m180516_181907_alter_state_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE  `state`   
  CHANGE `country_code` `country_code` VARCHAR(2) CHARSET latin1 COLLATE latin1_swedish_ci NOT NULL,
  DROP FOREIGN KEY `fk_state_country_code_country_code`,
  ADD CONSTRAINT `fk_state_country_code_country_code1` FOREIGN KEY (`country_code`) REFERENCES  `country`(`code`) ON UPDATE NO ACTION ON DELETE RESTRICT;
")->execute();

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180516_181907_alter_state_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180516_181907_alter_state_table cannot be reverted.\n";

        return false;
    }
    */
}
