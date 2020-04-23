<?php

use yii\db\Migration;

/**
 * Class m200423_065912_alter_csc_refund_transaction_tbl
 */
class m200423_065912_alter_csc_refund_transaction_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `csc_refund_transaction`   
            CHANGE `status` `status` TINYINT(1) DEFAULT 0 NULL;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m200423_065912_alter_csc_refund_transaction_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m200423_065912_alter_csc_refund_transaction_tbl cannot be reverted.\n";

        return false;
    }
    */
}
