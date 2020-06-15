<?php

use yii\db\Migration;

/**
 * Class m200615_071337_alter_transaction_refund_tbl
 */
class m200615_071337_alter_transaction_refund_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `transaction_refund`   
            ADD COLUMN `guid` VARCHAR(36) NOT NULL AFTER `id`;
          ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m200615_071337_alter_transaction_refund_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m200615_071337_alter_transaction_refund_tbl cannot be reverted.\n";

        return false;
    }
    */
}
