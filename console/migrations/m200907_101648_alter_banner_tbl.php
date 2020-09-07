<?php

use yii\db\Migration;

/**
 * Class m200907_101648_alter_banner_tbl
 */
class m200907_101648_alter_banner_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `mst_banner`   
            ADD COLUMN `external_link` VARCHAR(255) NULL AFTER `media_id`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m200907_101648_alter_banner_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m200907_101648_alter_banner_tbl cannot be reverted.\n";

        return false;
    }
    */
}
