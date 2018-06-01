<?php

use yii\db\Migration;

/**
 * Class m180601_062428_alter_course_medium_tbl
 */
class m180601_062428_alter_course_medium_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `course_medium`   
            CHANGE `is_active` `is_active` TINYINT(1) DEFAULT 1 NULL,
            CHANGE `is_deleted` `is_deleted` TINYINT(1) DEFAULT 0 NULL;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180601_062428_alter_course_medium_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180601_062428_alter_course_medium_tbl cannot be reverted.\n";

        return false;
    }
    */
}
