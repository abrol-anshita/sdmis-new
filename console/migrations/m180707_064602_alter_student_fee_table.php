<?php

use yii\db\Migration;

/**
 * Class m180707_064602_alter_student_fee_table
 */
class m180707_064602_alter_student_fee_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("RENAME TABLE `student_fees` TO `student_fee`; ")->execute();
        $this->db->createCommand("RENAME TABLE `fees` TO `fee`; ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180707_064602_alter_student_fee_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180707_064602_alter_student_fee_table cannot be reverted.\n";

        return false;
    }
    */
}
