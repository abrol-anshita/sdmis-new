<?php

use yii\db\Migration;

/**
 * Class m201021_071140_alter_student_exam_subject
 */
class m201021_071140_alter_student_exam_subject extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `student_exam_subject`   
            ADD INDEX (`student_id`);")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m201021_071140_alter_student_exam_subject cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m201021_071140_alter_student_exam_subject cannot be reverted.\n";

        return false;
    }
    */
}
