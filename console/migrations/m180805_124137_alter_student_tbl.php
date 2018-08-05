<?php

use yii\db\Migration;

/**
 * Class m180805_124137_alter_student_tbl
 */
class m180805_124137_alter_student_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `student`   
            ADD COLUMN `is_ftl` TINYINT(1) DEFAULT 0 NULL AFTER `is_deleted`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180805_124137_alter_student_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180805_124137_alter_student_tbl cannot be reverted.\n";

        return false;
    }
    */
}
