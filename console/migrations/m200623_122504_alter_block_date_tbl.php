<?php

use yii\db\Migration;

/**
 * Class m200623_122504_alter_block_date_tbl
 */
class m200623_122504_alter_block_date_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `block_date`   
            ADD COLUMN `tma_fee_start_date` DATE NULL AFTER `last_document_upload_date`,
            ADD COLUMN `tma_fee_end_date` DATE NULL AFTER `tma_fee_start_date`,
            ADD COLUMN `tma_fee_extended_date` DATE NULL AFTER `tma_fee_end_date`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m200623_122504_alter_block_date_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m200623_122504_alter_block_date_tbl cannot be reverted.\n";

        return false;
    }
    */
}
