<?php

use yii\db\Migration;

/**
 * Class m180517_133213_alter_study_center_course
 */
class m180517_133213_alter_study_center_course extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `study_center_course`   
  CHANGE `course_code` `course_code` SMALLINT(10) NULL;
")->execute();

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180517_133213_alter_study_center_course cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180517_133213_alter_study_center_course cannot be reverted.\n";

        return false;
    }
    */
}
