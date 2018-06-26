<?php

use yii\db\Migration;

/**
 * Handles the creation of table `transaction_log`.
 */
class m180604_181452_create_transaction_log_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("CREATE TABLE  `transaction_log`(  
  `id` INT NOT NULL,
  `transaction_id` INT,
  `request_type` ENUM('REQUEST','RESPONSE'),
  `log` LONGTEXT,
  `created_on` INT,
  PRIMARY KEY (`id`),
  INDEX `transaction_log_transaction_id` (`transaction_id`),
  CONSTRAINT `fk_transaction_log_transaction_id_transaction_id` FOREIGN KEY (`transaction_id`) REFERENCES `transaction`(`id`) ON UPDATE NO ACTION ON DELETE CASCADE
);
")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('transaction_log');
    }
}
