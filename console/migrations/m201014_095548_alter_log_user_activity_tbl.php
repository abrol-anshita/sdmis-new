<?php

use yii\db\Migration;

/**
 * Class m201014_095548_alter_log_user_activity_tbl
 */
class m201014_095548_alter_log_user_activity_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `nios_v5_local`.`log_user_activity`   
                ADD COLUMN `device_type` VARCHAR(20) NULL AFTER `status`,
                ADD COLUMN `ip_address` VARCHAR(15) NULL AFTER `device_type`,
                ADD COLUMN `useragent` VARCHAR(255) NULL AFTER `ip_address`;
            ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m201014_095548_alter_log_user_activity_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m201014_095548_alter_log_user_activity_tbl cannot be reverted.\n";

        return false;
    }
    */
}
