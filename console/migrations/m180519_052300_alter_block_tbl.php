<?php

use yii\db\Migration;

/**
 * Class m180519_052300_alter_block_tbl
 */
class m180519_052300_alter_block_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `block`   
            ADD COLUMN `guid` VARCHAR(40) NOT NULL FIRST,
            ADD COLUMN `is_active` TINYINT(1) NULL AFTER `code`,
            ADD COLUMN `is_deleted` TINYINT(1) NULL AFTER `is_active`, 
            ADD  UNIQUE INDEX `block_guid` (`guid`);")->execute();
        
        $this->db->createCommand("ALTER TABLE `block`   
            CHANGE `is_active` `is_active` TINYINT(1) DEFAULT 1 NULL,
            CHANGE `is_deleted` `is_deleted` TINYINT(1) DEFAULT 0 NULL;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180519_052300_alter_block_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180519_052300_alter_block_tbl cannot be reverted.\n";

        return false;
    }
    */
}
