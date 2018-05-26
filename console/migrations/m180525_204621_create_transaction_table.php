<?php

use yii\db\Migration;

/**
 * Handles the creation of table `transaction`.
 */
class m180525_204621_create_transaction_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("CREATE TABLE `nios-v1`.`transaction`(  
  `id` INT NOT NULL AUTO_INCREMENT,
  `transaction_id` VARCHAR(100),
  `registration_id` INT,
  `type` ENUM('PAYU','ICICI'),
  `module` ENUM('REGISTRATION'),
  `amount` DECIMAL(10,2),
  `status` VARCHAR(50),
  `response` LONGTEXT,
  `requested_data` LONGTEXT,
  `is_processed` TINYINT(1) DEFAULT 0,
  `beanstalk_job_id` INT,
  `failed_msg` TEXT,
  `created_on` INT,
  `modified_on` INT,
  PRIMARY KEY (`id`),
  INDEX `transaction_transaction_id` (`transaction_id`)
);
")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('transaction');
    }
}
