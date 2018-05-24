<?php

use yii\db\Migration;

/**
 * Class m180524_054820_alter_fee_detail_tbl
 */
class m180524_054820_alter_fee_detail_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `fee_detail`   
            CHANGE `amount` `amount` FLOAT NOT NULL;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180524_054820_alter_fee_detail_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180524_054820_alter_fee_detail_tbl cannot be reverted.\n";

        return false;
    }
    */
}
