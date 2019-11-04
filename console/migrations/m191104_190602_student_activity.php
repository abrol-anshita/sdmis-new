<?php

use yii\db\Migration;

/**
 * Class m191104_190602_student_activity
 */
class m191104_190602_student_activity extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
         $this->db->createCommand("ALTER TABLE  `student_activity` 
ADD COLUMN `comments` VARCHAR(1000) NULL AFTER `application_status`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m191104_190602_student_activity cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m191104_190602_student_activity cannot be reverted.\n";

        return false;
    }
    */
}
