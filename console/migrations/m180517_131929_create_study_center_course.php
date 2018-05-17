<?php

use yii\db\Migration;

/**
 * Class m180517_131929_create_study_center_course
 */
class m180517_131929_create_study_center_course extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("CREATE TABLE  `study_center_course`(  
  `course_code` VARCHAR(4),
  `study_center_id` INT,
  INDEX `study_center_course_course_code` (`course_code`),
  INDEX `study_center_course_regional_center_id` (`study_center_id`),
  CONSTRAINT `fk_study_center_course_regional_center_id` FOREIGN KEY (`study_center_id`) REFERENCES `study_center`(`id`) ON UPDATE NO ACTION ON DELETE CASCADE
);
")->execute();

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180517_131929_create_study_center_course cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180517_131929_create_study_center_course cannot be reverted.\n";

        return false;
    }
    */
}
