<?php

use yii\db\Migration;

/**
 * Class m180523_062648_alter_fee_detail_tbl
 */
class m180523_062648_alter_fee_detail_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `fee_detail`   
            ADD COLUMN `is_deleted` TINYINT(1) NULL AFTER `is_active`;")->execute();
        
        $this->db->createCommand("ALTER TABLE `fee_detail`   
            CHANGE `is_active` `is_active` TINYINT(1) DEFAULT 1 NOT NULL,
            CHANGE `is_deleted` `is_deleted` TINYINT(1) DEFAULT 0 NULL;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180523_062648_alter_fee_detail_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180523_062648_alter_fee_detail_tbl cannot be reverted.\n";

        return false;
    }
    */
}
