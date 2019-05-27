<?php

use yii\db\Migration;

/**
 * Class m190527_083218_student
 */
class m190527_083218_student extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `student`   
            ADD COLUMN `is_toc_fee_due` TINYINT(1) DEFAULT 0  NULL AFTER `is_exam_fee` ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m190527_083218_student cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m190527_083218_student cannot be reverted.\n";

        return false;
    }
    */
}
