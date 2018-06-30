<?php

use yii\db\Migration;

/**
 * Class m180630_131716_alter_student_tbl
 */
class m180630_131716_alter_student_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `student`   
            ADD COLUMN `pay_status` TINYINT DEFAULT 0 NULL AFTER `form_step`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180630_131716_alter_student_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180630_131716_alter_student_tbl cannot be reverted.\n";

        return false;
    }
    */
}
