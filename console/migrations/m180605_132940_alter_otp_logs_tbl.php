<?php

use yii\db\Migration;

/**
 * Class m180605_132940_alter_otp_logs_tbl
 */
class m180605_132940_alter_otp_logs_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `otp_logs`   
            CHANGE `is_verified` `is_verified` TINYINT(1) DEFAULT 0 NULL;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180605_132940_alter_otp_logs_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180605_132940_alter_otp_logs_tbl cannot be reverted.\n";

        return false;
    }
    */
}
