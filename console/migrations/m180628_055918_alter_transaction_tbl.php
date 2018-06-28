<?php

use yii\db\Migration;

/**
 * Class m180628_055918_alter_transaction_tbl
 */
class m180628_055918_alter_transaction_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `transaction`   
            DROP COLUMN `stream_code`, 
            DROP COLUMN `module`, 
            CHANGE `registration_id` `student_id` INT(11) NULL,
            ADD COLUMN `student_fees_id` INT NULL AFTER `student_id`, 
            DROP INDEX `transaction_stream_code`,
            ADD  INDEX `transaction_student_id` (`student_id`),
            ADD  INDEX `transaction_student_fees_id` (`student_fees_id`),
            ADD CONSTRAINT `transaction_student_id` FOREIGN KEY (`student_id`) REFERENCES `student`(`id`) ON UPDATE NO ACTION ON DELETE RESTRICT,
            ADD CONSTRAINT `transaction_student_fees_id` FOREIGN KEY (`student_fees_id`) REFERENCES `student_fees`(`id`) ON UPDATE NO ACTION ON DELETE RESTRICT;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180628_055918_alter_transaction_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180628_055918_alter_transaction_tbl cannot be reverted.\n";

        return false;
    }
    */
}
