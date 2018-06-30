<?php

use yii\db\Migration;

/**
 * Class m180630_055525_alter_transaction_log_tbl
 */
class m180630_055525_alter_transaction_log_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `transaction_log`   
            CHANGE `id` `id` INT(11) NOT NULL AUTO_INCREMENT;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180630_055525_alter_transaction_log_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180630_055525_alter_transaction_log_tbl cannot be reverted.\n";

        return false;
    }
    */
}
