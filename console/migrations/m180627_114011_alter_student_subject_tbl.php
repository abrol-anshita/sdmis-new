<?php

use yii\db\Migration;

/**
 * Class m180627_114011_alter_student_subject_tbl
 */
class m180627_114011_alter_student_subject_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `student_subject`   
            ADD COLUMN `created_by` INT NULL AFTER `modified_on`,
            ADD COLUMN `modified_by` INT NULL AFTER `created_by`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180627_114011_alter_student_subject_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180627_114011_alter_student_subject_tbl cannot be reverted.\n";

        return false;
    }
    */
}
