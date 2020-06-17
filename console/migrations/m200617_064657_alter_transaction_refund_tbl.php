<?php

use yii\db\Migration;

/**
 * Class m200617_064657_alter_transaction_refund_tbl
 */
class m200617_064657_alter_transaction_refund_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `transaction_refund` DROP FOREIGN KEY `transaction_refund_beanstalk_job_id`;
                            ALTER TABLE `transaction_refund` ADD CONSTRAINT `transaction_refund_beanstalk_job_id` FOREIGN KEY (`beanstalk_job_id`) REFERENCES `beanstalk_job`(`id`) ON UPDATE NO ACTION ON DELETE SET NULL;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m200617_064657_alter_transaction_refund_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m200617_064657_alter_transaction_refund_tbl cannot be reverted.\n";

        return false;
    }
    */
}
