<?php

use yii\db\Migration;

/**
 * Class m190127_104443_block_date
 */
class m190127_104443_block_date extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `block_date` 
                                ADD COLUMN `exam_start_date` VARCHAR(20) NULL AFTER `last_confirm_date`,
                                ADD COLUMN `exam_end_date` DATE NULL AFTER `exam_start_date`,
                                ADD COLUMN `exam_extended_date` DATE NULL AFTER `exam_end_date`;
                                ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m190127_104443_block_date cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m190127_104443_block_date cannot be reverted.\n";

        return false;
    }
    */
}
