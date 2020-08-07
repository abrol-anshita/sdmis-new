<?php

use yii\db\Migration;

/**
 * Class m200723_110339_alter_transaction_tbl
 */
class m200723_110339_alter_transaction_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `transaction`   
            CHANGE `type` `type` ENUM('PAYU','ICICI','UBI','IDBI','HDFC','CSC','IHDFC','SYNDICATE') CHARSET latin1 COLLATE latin1_swedish_ci NOT NULL;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m200723_110339_alter_transaction_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m200723_110339_alter_transaction_tbl cannot be reverted.\n";

        return false;
    }
    */
}
