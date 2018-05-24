<?php

use yii\db\Migration;

/**
 * Class m180524_070344_alter_course_group_tbl
 */
class m180524_070344_alter_course_group_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {   
        $this->db->createCommand("ALTER TABLE `course_group`   
            CHANGE `course_code` `course_code` SMALLINT(10) NULL  AFTER `guid`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180524_070344_alter_course_group_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180524_070344_alter_course_group_tbl cannot be reverted.\n";

        return false;
    }
    */
}
