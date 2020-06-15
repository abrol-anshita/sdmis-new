<?php

use yii\db\Migration;

/**
 * Class m200615_064843_create_transaction_refund_tbl
 */
class m200615_064843_create_transaction_refund_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("CREATE TABLE `transaction_refund` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `transaction_id` int(11) NOT NULL,
            `refund_reference_no` varchar(100) DEFAULT NULL,
            `amount` decimal(10,2) DEFAULT NULL,
            `refund_date` date DEFAULT NULL,
            `status` tinyint(1) DEFAULT '0',
            `response` longtext,
            `is_processed` tinyint(1) DEFAULT '0',
            `created_on` int(11) DEFAULT NULL,
            `modified_on` int(11) DEFAULT NULL,
            PRIMARY KEY (`id`),
            KEY `transaction_refund_transaction_id` (`transaction_id`),
            CONSTRAINT `transaction_refund_transaction_id` FOREIGN KEY (`transaction_id`) REFERENCES `transaction` (`id`) ON UPDATE NO ACTION
          ) ENGINE=InnoDB DEFAULT CHARSET=latin1
          ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m200615_064843_create_transaction_refund_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m200615_064843_create_transaction_refund_tbl cannot be reverted.\n";

        return false;
    }
    */
}
