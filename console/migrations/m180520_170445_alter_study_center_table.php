<?php

use yii\db\Migration;

/**
 * Class m180520_170445_alter_study_center_table
 */
class m180520_170445_alter_study_center_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `study_center_seat`   
  DROP COLUMN `study_center_id`, 
  DROP INDEX `seats_available_study_center_id`,
  DROP FOREIGN KEY `seats_available_study_center_id`;
")->execute();
        
        $this->db->createCommand("ALTER TABLE  `study_center_medium`   
  DROP COLUMN `study_center_id`, 
  DROP INDEX `study_center_medium_study_center_id`,
  DROP FOREIGN KEY `fk_study_center_medium_study_center_id`;
")->execute();
        
        $this->db->createCommand("ALTER TABLE  `study_center_course`   
  DROP COLUMN `study_center_id`, 
  DROP INDEX `study_center_course_regional_center_id`,
  DROP FOREIGN KEY `fk_study_center_course_regional_center_id`;
")->execute();
        
        $this->db->createCommand("ALTER TABLE  `study_center`   
  DROP COLUMN `id`, 
  DROP COLUMN `code`, 
  ADD COLUMN `code` INT NOT NULL AFTER `name`, 
  DROP INDEX `unique_code`,
  DROP PRIMARY KEY,
  ADD PRIMARY KEY (`code`);
")->execute();

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180520_170445_alter_study_center_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180520_170445_alter_study_center_table cannot be reverted.\n";

        return false;
    }
    */
}
