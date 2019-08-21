<?php

use yii\db\Migration;

/**
 * Class m190821_064943_alter_student_tbl
 */
class m190821_064943_alter_student_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `student`   
            CHANGE `master_name` `master_name` VARCHAR(500) CHARSET latin1 COLLATE latin1_swedish_ci NOT NULL;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m190821_064943_alter_student_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m190821_064943_alter_student_tbl cannot be reverted.\n";

        return false;
    }
    */
}
