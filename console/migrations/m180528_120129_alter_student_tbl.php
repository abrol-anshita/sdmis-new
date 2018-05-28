<?php

use yii\db\Migration;

/**
 * Class m180528_120129_alter_student_tbl
 */
class m180528_120129_alter_student_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `student`   
            ADD COLUMN `email` VARCHAR(255) NULL AFTER `aadhaar_number`,
            ADD COLUMN `mobile_no` VARCHAR(10) NULL AFTER `email`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180528_120129_alter_student_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180528_120129_alter_student_tbl cannot be reverted.\n";

        return false;
    }
    */
}
