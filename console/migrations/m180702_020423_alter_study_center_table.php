<?php

use yii\db\Migration;

/**
 * Class m180702_020423_alter_study_center_table
 */
class m180702_020423_alter_study_center_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `study_center`   
  CHANGE `code` `code` INT(11) NOT NULL  FIRST,
  CHANGE `regional_center_code` `regional_center_code` INT NULL,
  ADD CONSTRAINT `fk_study_center_regional_center_code` FOREIGN KEY (`regional_center_code`) REFERENCES `regional`(`code`) ON UPDATE NO ACTION ON DELETE RESTRICT;
")->execute();
        
        $this->db->createCommand("ALTER TABLE `study_center_course`  
  ADD CONSTRAINT `fk_study_center_course_course_code` FOREIGN KEY (`course_code`) REFERENCES `course`(`code`) ON UPDATE NO ACTION ON DELETE RESTRICT;
ALTER TABLE `study_center_course` DROP FOREIGN KEY `study_center_course_study_center_code_study_center_course`;
ALTER TABLE `study_center_course` ADD CONSTRAINT `study_center_course_study_center_code_study_center_course` FOREIGN KEY (`study_center_code`) REFERENCES `study_center`(`code`) ON UPDATE NO ACTION ON DELETE RESTRICT;
")->execute();
        
        $this->db->createCommand("ALTER TABLE `study_center_medium`  
  ADD CONSTRAINT `fk_study_center_medium_medium_code` FOREIGN KEY (`study_medium_code`) REFERENCES `medium`(`code`) ON UPDATE NO ACTION ON DELETE RESTRICT;
")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180702_020423_alter_study_center_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180702_020423_alter_study_center_table cannot be reverted.\n";

        return false;
    }
    */
}
