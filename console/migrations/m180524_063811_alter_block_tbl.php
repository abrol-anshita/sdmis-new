<?php

use yii\db\Migration;

/**
 * Class m180524_063811_alter_block_tbl
 */
class m180524_063811_alter_block_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `block`   
            CHANGE `stream_code` `stream_code` TINYINT(4) NOT NULL  AFTER `guid`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180524_063811_alter_block_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180524_063811_alter_block_tbl cannot be reverted.\n";

        return false;
    }
    */
}
