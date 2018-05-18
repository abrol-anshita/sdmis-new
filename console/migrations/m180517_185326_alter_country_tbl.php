<?php

use yii\db\Migration;

/**
 * Class m180517_185326_alter_country_tbl
 */
class m180517_185326_alter_country_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `nios-v1`.`state`   
  DROP COLUMN `country_code`, 
  CHANGE `code` `code` VARCHAR(2) NOT NULL, 
  DROP INDEX `fk_state_country_code_country_code1`;
")->execute();
        
        $this->db->createCommand("ALTER TABLE `nios-v1`.`study_center`   
  DROP COLUMN `country_code`, 
  DROP INDEX `study_center_country_code`,
  DROP FOREIGN KEY `fk_study_center_country_code_country_code`;
")->execute();
        
        $this->db->createCommand("ALTER TABLE `nios-v1`.`country`   
  DROP COLUMN `id`, 
  CHANGE `code` `code` INT NOT NULL  FIRST, 
  DROP INDEX `country_id`;
")->execute();
        
        

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180517_185326_alter_country_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180517_185326_alter_country_tbl cannot be reverted.\n";

        return false;
    }
    */
}
