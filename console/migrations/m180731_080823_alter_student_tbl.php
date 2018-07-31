<?php

use yii\db\Migration;

/**
 * Class m180731_080823_alter_student_tbl
 */
class m180731_080823_alter_student_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `student`   
            DROP COLUMN `transaction_id`, 
            DROP INDEX `student_transaction_id`,
            DROP FOREIGN KEY `student_transaction_id`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180731_080823_alter_student_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180731_080823_alter_student_tbl cannot be reverted.\n";

        return false;
    }
    */
}
