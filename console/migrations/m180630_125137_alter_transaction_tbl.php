<?php

use yii\db\Migration;

/**
 * Class m180630_125137_alter_transaction_tbl
 */
class m180630_125137_alter_transaction_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `transaction`   
            ADD COLUMN `response_amount` FLOAT NULL AFTER `amount`;")->execute();
    }   

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180630_125137_alter_transaction_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180630_125137_alter_transaction_tbl cannot be reverted.\n";

        return false;
    }
    */
}
