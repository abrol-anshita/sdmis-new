<?php

use yii\db\Migration;

/**
 * Class m190823_061350_alter_block_date_tbl
 */
class m190823_061350_alter_block_date_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `block_date`   
            ADD COLUMN `last_verification_date` DATE NULL AFTER `last_payment_date`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m190823_061350_alter_block_date_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m190823_061350_alter_block_date_tbl cannot be reverted.\n";

        return false;
    }
    */
}
