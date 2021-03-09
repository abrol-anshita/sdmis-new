<?php

use yii\db\Migration;

/**
 * Class m210309_104731_alter_tbl_block_date
 */
class m210309_104731_alter_tbl_block_date extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `block_date`   
        ADD COLUMN `ondemand_start_date` DATE NULL AFTER `last_verification_date`,
        ADD COLUMN `ondemand_end_date` DATE NULL AFTER `ondemand_start_date`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m210309_104731_alter_tbl_block_date cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m210309_104731_alter_tbl_block_date cannot be reverted.\n";

        return false;
    }
    */
}
