<?php

use yii\db\Migration;

/**
 * Class m180627_113630_alter_student_study_center_tbl
 */
class m180627_113630_alter_student_study_center_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `student_study_center`   
            ADD COLUMN `created_by` INT NULL AFTER `created_on`,
            ADD COLUMN `modified_by` INT NULL AFTER `created_by`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180627_113630_alter_student_study_center_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180627_113630_alter_student_study_center_tbl cannot be reverted.\n";

        return false;
    }
    */
}
