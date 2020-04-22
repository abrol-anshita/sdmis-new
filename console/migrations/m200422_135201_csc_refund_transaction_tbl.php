<?php

use yii\db\Migration;

/**
 * Class m200422_135201_csc_refund_transaction_tbl
 */
class m200422_135201_csc_refund_transaction_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("CREATE TABLE `csc_refund_transaction` (
                `id` int(11) NOT NULL AUTO_INCREMENT,
                `gateway_id` varchar(100) NOT NULL,
                `transaction_id` varchar(100) NOT NULL,
                `csc_id` varchar(100) NOT NULL,
                `student_id` int(11) DEFAULT NULL,
                `amount` decimal(10,2) DEFAULT NULL,
                `response_amount` decimal(10,2) DEFAULT NULL,
                `status` varchar(50) DEFAULT NULL,
                `response` longtext,
                `created_on` int(11) DEFAULT NULL,
                `modified_on` int(11) DEFAULT NULL,
                PRIMARY KEY (`id`),
                KEY `csc_refund_transaction_student_id` (`student_id`),
                CONSTRAINT `csc_refund_transaction_student_id` FOREIGN KEY (`student_id`) REFERENCES `student` (`id`) ON UPDATE NO ACTION
              ) ENGINE=InnoDB DEFAULT CHARSET=latin1
              ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m200422_135201_csc_refund_transaction_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m200422_135201_csc_refund_transaction_tbl cannot be reverted.\n";

        return false;
    }
    */
}
