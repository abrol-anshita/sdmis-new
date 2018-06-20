<?php

use yii\db\Migration;

/**
 * Handles the creation of table `transaction_detail`.
 */
class m180604_180831_create_transaction_detail_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("CREATE TABLE `transaction_detail`(  
        `id` INT NOT NULL,
        `guid` VARCHAR(36),
        `transaction_id` INT NOT NULL,
        `type` VARCHAR(100),
        `unit_amount` DECIMAL,
        `no_of_unit` TINYINT,
        `total_amount` DECIMAL,
        `description` TEXT,
        `created_on` INT,
        PRIMARY KEY (`id`),
        UNIQUE INDEX `UNIQUE_guid` (`guid`),
        INDEX `transaction_detail_transaction_id` (`transaction_id`),
        CONSTRAINT `fk_transaction_detail_transaction_id_transaction_id` FOREIGN KEY (`transaction_id`) REFERENCES  `transaction`(`id`) ON UPDATE NO ACTION ON DELETE CASCADE
      );
")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('transaction_detail');
    }
}
