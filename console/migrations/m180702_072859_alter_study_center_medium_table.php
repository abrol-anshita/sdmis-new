<?php

use yii\db\Migration;

/**
 * Class m180702_072859_alter_study_center_medium_table
 */
class m180702_072859_alter_study_center_medium_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `study_center_medium`   
  DROP COLUMN `study_center_code`, 
  ADD COLUMN `study_center_id` INT NULL FIRST, 
  DROP INDEX `study_center_medium_study_study_center_code`,
  ADD  INDEX `study_center_medium_study_center_id` (`study_center_id`),
  DROP FOREIGN KEY `fk_study_center_medium_study_center_code_study_center_code`,
  ADD CONSTRAINT `fk_study_center_medium_study_center_id` FOREIGN KEY (`study_center_id`) REFERENCES `study_center`(`id`) ON UPDATE NO ACTION ON DELETE CASCADE;
")->execute();

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180702_072859_alter_study_center_medium_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180702_072859_alter_study_center_medium_table cannot be reverted.\n";

        return false;
    }
    */
}
