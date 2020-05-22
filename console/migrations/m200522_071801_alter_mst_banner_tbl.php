<?php

use yii\db\Migration;

/**
 * Class m200522_071801_alter_mst_banner_tbl
 */
class m200522_071801_alter_mst_banner_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `mst_banner`   
            ADD COLUMN `guid` VARCHAR(36) NOT NULL AFTER `id`;")->execute();
        
        $this->db->createCommand("ALTER TABLE `mst_banner`   
            ADD COLUMN `name` VARCHAR(255) NOT NULL AFTER `guid`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m200522_071801_alter_mst_banner_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m200522_071801_alter_mst_banner_tbl cannot be reverted.\n";

        return false;
    }
    */
}
