<?php

use yii\db\Migration;

/**
 * Class m180604_175647_alter_transaction_table
 */
class m180604_175647_alter_transaction_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("
        ALTER TABLE  `transaction`   
          ADD COLUMN `stream_code` SMALLINT(10) NULL AFTER `registration_id`, 
          ADD  INDEX `transaction_stream_code` (`stream_code`);")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180604_175647_alter_transaction_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180604_175647_alter_transaction_table cannot be reverted.\n";

        return false;
    }
    */
}
