<?php

use yii\db\Migration;

/**
 * Class m180524_045412_alter_course_group_subject_tbl
 */
class m180524_045412_alter_course_group_subject_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `course_group_subject`   
            DROP COLUMN `id`, 
            DROP PRIMARY KEY;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180524_045412_alter_course_group_subject_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180524_045412_alter_course_group_subject_tbl cannot be reverted.\n";

        return false;
    }
    */
}
