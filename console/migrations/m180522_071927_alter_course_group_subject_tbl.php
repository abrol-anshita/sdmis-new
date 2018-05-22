<?php

use yii\db\Migration;

/**
 * Class m180522_071927_alter_course_group_subject_tbl
 */
class m180522_071927_alter_course_group_subject_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `course_group_subject`   
            DROP COLUMN `course_id`, 
            DROP INDEX `course_group_subject_course_id`,
            DROP FOREIGN KEY `course_group_subject_course_id`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180522_071927_alter_course_group_subject_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180522_071927_alter_course_group_subject_tbl cannot be reverted.\n";

        return false;
    }
    */
}
