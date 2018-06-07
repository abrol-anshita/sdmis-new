<?php

use yii\db\Migration;

/**
 * Class m180607_120648_alter_student_tbl
 */
class m180607_120648_alter_student_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `student`   
            ADD COLUMN `course_code` SMALLINT NULL AFTER `block_code`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180607_120648_alter_student_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180607_120648_alter_student_tbl cannot be reverted.\n";

        return false;
    }
    */
}
