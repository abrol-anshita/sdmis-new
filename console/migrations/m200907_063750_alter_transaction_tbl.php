<?php

use yii\db\Migration;

/**
 * Class m200907_063750_alter_transaction_tbl
 */
class m200907_063750_alter_transaction_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `transaction`   
            ADD COLUMN `currency` VARCHAR(50) NULL AFTER `status`,
            ADD COLUMN `currency_rate` DECIMAL(10,2) NULL AFTER `currency`,
            ADD COLUMN `inr_rate` DECIMAL(10,2) NULL AFTER `currency_rate`;")->execute();
        
        $this->db->createCommand("ALTER TABLE `transaction`   
            CHANGE `inr_rate` `inr_amount` DECIMAL(10,2) NULL;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m200907_063750_alter_transaction_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m200907_063750_alter_transaction_tbl cannot be reverted.\n";

        return false;
    }
    */
}
