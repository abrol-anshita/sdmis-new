<?php

use yii\db\Migration;

/**
 * Class m210812_064814_create_tbl_other_transaction_refund_activity
 */
class m210812_064814_create_tbl_other_transaction_refund_activity extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
$this->db->createCommand("CREATE TABLE `other_transaction_refund_activity` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `guid` VARCHAR(36) NOT NULL,
  `other_transaction_refund_id` INT(11) NOT NULL,
  `status` TINYINT(1) NOT NULL,
  `comments` VARCHAR(1000) DEFAULT NULL,
  `user_by` INT(11) DEFAULT NULL,
  `device_type` VARCHAR(20) DEFAULT NULL,
  `ip_address` VARCHAR(15) DEFAULT NULL,
  `useragent` VARCHAR(255) DEFAULT NULL,
  `created_on` INT(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `other_transaction_refund_activity_other_transaction_refund_id` (`other_transaction_refund_id`),
  KEY `other_transaction_refund_activity_user_by` (`user_by`),
  CONSTRAINT `other_transaction_refund_activity_other_transaction_refund_id` FOREIGN KEY (`other_transaction_refund_id`) REFERENCES `other_transaction_refund` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  CONSTRAINT `other_transaction_refund_activity_user_by` FOREIGN KEY (`user_by`) REFERENCES `user` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION
) ENGINE=INNODB  DEFAULT CHARSET=latin1")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m210812_064814_create_tbl_other_transaction_refund_activity cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m210812_064814_create_tbl_other_transaction_refund_activity cannot be reverted.\n";

        return false;
    }
    */
}
