<?php

use yii\db\Migration;

/**
 * Class m210812_064503_create_tbl_other_transaction_refund
 */
class m210812_064503_create_tbl_other_transaction_refund extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("CREATE TABLE `other_transaction_refund` (
            `id` INT(11) NOT NULL AUTO_INCREMENT,
            `guid` VARCHAR(36) NOT NULL,
            `other_transaction_id` INT(11) NOT NULL,
            `refund_reference_no` VARCHAR(100) DEFAULT NULL,
            `amount` DECIMAL(10,2) DEFAULT NULL,
            `refund_date` DATE DEFAULT NULL,
            `status` TINYINT(1) DEFAULT '0',
            `response` LONGTEXT,
            `is_processed` TINYINT(1) DEFAULT '0',
            `beanstalk_job_id` INT(11) DEFAULT NULL,
            `created_on` INT(11) DEFAULT NULL,
            `modified_on` INT(11) DEFAULT NULL,
            PRIMARY KEY (`id`),
            KEY `other_transaction_refund_other_transaction_id` (`other_transaction_id`),
            KEY `other_transaction_refund_beanstalk_job_id` (`beanstalk_job_id`),
            CONSTRAINT `other_transaction_refund_beanstalk_job_id` FOREIGN KEY (`beanstalk_job_id`) REFERENCES `beanstalk_job` (`id`) ON DELETE SET NULL ON UPDATE NO ACTION,
            CONSTRAINT `other_transaction_refund_other_transaction_id` FOREIGN KEY (`other_transaction_id`) REFERENCES `other_transaction` (`id`) ON UPDATE NO ACTION
          ) ENGINE=INNODB  DEFAULT CHARSET=latin1")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m210812_064503_create_tbl_other_transaction_refund cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m210812_064503_create_tbl_other_transaction_refund cannot be reverted.\n";

        return false;
    }
    */
}
