<?php

use yii\db\Migration;

/**
 * Class m240102_042005_alter_tbl_block_date
 */
class m240102_042005_alter_tbl_block_date extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->craeteCommand("ALTER TABLE `block_date` ADD `datesheet_upload_start_date` DATE NULL DEFAULT NULL AFTER `tma_receiving_end_date_rc`, ADD `datesheet_upload_end_date` DATE NULL DEFAULT NULL AFTER `datesheet_upload_start_date`;      
      ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m240102_042005_alter_tbl_block_date cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m240102_042005_alter_tbl_block_date cannot be reverted.\n";

        return false;
    }
    */
}
