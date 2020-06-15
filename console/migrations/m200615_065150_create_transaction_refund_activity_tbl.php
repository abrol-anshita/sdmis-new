<?php

use yii\db\Migration;

/**
 * Class m200615_065150_create_transaction_refund_activity_tbl
 */
class m200615_065150_create_transaction_refund_activity_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("CREATE TABLE `transaction_refund_activity` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `transaction_refund_id` int(11) NOT NULL,
            `status` tinyint(1) NOT NULL,
            `comments` varchar(1000) DEFAULT NULL,
            `user_by` int(11) DEFAULT NULL,
            `device_type` varchar(20) DEFAULT NULL,
            `ip_address` varchar(15) DEFAULT NULL,
            `useragent` varchar(255) DEFAULT NULL,
            `created_on` int(11) DEFAULT NULL,
            PRIMARY KEY (`id`),
            KEY `transaction_refund_activity_transaction_refund_id` (`transaction_refund_id`),
            KEY `transaction_refund_activity_user_by` (`user_by`),
            CONSTRAINT `transaction_refund_activity_transaction_refund_id` FOREIGN KEY (`transaction_refund_id`) REFERENCES `transaction_refund` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
            CONSTRAINT `transaction_refund_activity_user_by` FOREIGN KEY (`user_by`) REFERENCES `user` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION
          ) ENGINE=InnoDB DEFAULT CHARSET=latin1
          ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m200615_065150_create_transaction_refund_activity_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m200615_065150_create_transaction_refund_activity_tbl cannot be reverted.\n";

        return false;
    }
    */
}
