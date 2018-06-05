<?php

use yii\db\Migration;

/**
 * Class m180605_131518_create_otp_logs_tbl
 */
class m180605_131518_create_otp_logs_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("CREATE TABLE `otp_logs` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `otp_type` int(1) NOT NULL,
            `otp` varchar(20) NOT NULL,
            `is_verified` tinyint(1) NULL,
            `created_on` datetime NULL,
            `modified_on` datetime NULL,
            PRIMARY KEY (`id`)
          )")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180605_131518_create_otp_logs_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180605_131518_create_otp_logs_tbl cannot be reverted.\n";

        return false;
    }
    */
}
