<?php

use yii\db\Migration;

/**
 * Class m180523_082826_alter_fee_detail_tbl
 */
class m180523_082826_alter_fee_detail_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `fee_detail`   
            DROP COLUMN `guid`, 
            ADD COLUMN `no_of_days` INT NULL AFTER `amount`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180523_082826_alter_fee_detail_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180523_082826_alter_fee_detail_tbl cannot be reverted.\n";

        return false;
    }
    */
}
