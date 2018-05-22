<?php

use yii\db\Migration;

/**
 * Class m180522_110930_alter_fee_detail_tbl
 */
class m180522_110930_alter_fee_detail_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `fee_detail` ADD PRIMARY KEY (`id`);")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180522_110930_alter_fee_detail_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180522_110930_alter_fee_detail_tbl cannot be reverted.\n";

        return false;
    }
    */
}
