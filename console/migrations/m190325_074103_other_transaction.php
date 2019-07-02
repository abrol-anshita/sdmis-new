<?php

use yii\db\Migration;

/**
 * Class m190325_074103_other_transaction
 */
class m190325_074103_other_transaction extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
         Yii::$app->db->createCommand("CREATE TABLE `other_transaction` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `gateway_id` varchar(100) DEFAULT NULL,
            `transaction_id` varchar(100) NOT NULL,
            `reference_type` tinyint(1) NOT NULL,
            `reference_id` int(11) NOT NULL,
            `other_fees_id` int(11) NOT NULL,
            `type` enum('PAYU','ICICI','UBI','IDBI','HDFC','CSC') NOT NULL,
            `amount` decimal(10,2) DEFAULT NULL,
            `response_amount` decimal(10,2) DEFAULT NULL,
            `status` varchar(50) DEFAULT NULL,
            `is_consumed` tinyint(1) DEFAULT '0',
            `response` longtext,
            `requested_data` longtext,
            `is_processed` tinyint(1) DEFAULT '0',
            `beanstalk_job_id` int(11) DEFAULT NULL,
            `failed_msg` text,
            `created_on` int(11) DEFAULT NULL,
            `modified_on` int(11) DEFAULT NULL,
            PRIMARY KEY (`id`),
            KEY `other_transaction_transaction_id` (`transaction_id`),
            KEY `other_transaction_beanstalk_job_id` (`beanstalk_job_id`),
            KEY `other_transaction_other_fees_id_idx` (`id`,`other_fees_id`),
            CONSTRAINT `other_transaction_other_fees_id` FOREIGN KEY (`beanstalk_job_id`) REFERENCES `beanstalk_job` (`id`) ON DELETE SET NULL ON UPDATE NO ACTION
          ) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=latin1;
          ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m190325_074103_other_transaction cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m190325_074103_other_transaction cannot be reverted.\n";

        return false;
    }
    */
}
