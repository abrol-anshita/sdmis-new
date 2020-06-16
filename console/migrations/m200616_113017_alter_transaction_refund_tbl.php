<?php

use yii\db\Migration;

/**
 * Class m200616_113017_alter_transaction_refund_tbl
 */
class m200616_113017_alter_transaction_refund_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `transaction_refund`   
            ADD COLUMN `beanstalk_job_id` INT(11) NULL AFTER `is_processed`,
            ADD CONSTRAINT `transaction_refund_beanstalk_job_id` FOREIGN KEY (`beanstalk_job_id`) REFERENCES `beanstalk_job`(`id`) ON UPDATE NO ACTION;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m200616_113017_alter_transaction_refund_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m200616_113017_alter_transaction_refund_tbl cannot be reverted.\n";

        return false;
    }
    */
}
