<?php

use yii\db\Migration;

/**
 * Class m180604_181621_alter_transaction_detail_table
 */
class m180604_181621_alter_transaction_detail_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE  `transaction_detail`   
  DROP COLUMN `guid`, 
  DROP INDEX `UNIQUE_guid`;
")->execute();

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180604_181621_alter_transaction_detail_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180604_181621_alter_transaction_detail_table cannot be reverted.\n";

        return false;
    }
    */
}
