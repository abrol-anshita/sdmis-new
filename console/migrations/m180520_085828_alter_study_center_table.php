<?php

use yii\db\Migration;

/**
 * Class m180520_085828_alter_study_center_table
 */
class m180520_085828_alter_study_center_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        /*
        $this->db->createCommand("ALTER TABLE `study_center`   
  DROP COLUMN `id`, 
  DROP COLUMN `code`, 
  ADD COLUMN `code` INT NULL AFTER `name`, 
  DROP PRIMARY KEY,
  DROP INDEX `unique_code`;
")->execute();
         * 
         */

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180520_085828_alter_study_center_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180520_085828_alter_study_center_table cannot be reverted.\n";

        return false;
    }
    */
}
