<?php

use yii\db\Migration;

/**
 * Class m181122_183940_new_student_message_table
 */
class m181122_183940_new_student_message_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("CREATE TABLE IF NOT EXISTS `message_log`( `id` INT NOT NULL AUTO_INCREMENT, `message` VARCHAR(255), `created_by` INT, `created_on` INT, PRIMARY KEY (`id`), CONSTRAINT `message_log_created_by` FOREIGN KEY (`created_by`) REFERENCES `user`(`id`) ON UPDATE NO ACTION ON DELETE RESTRICT ); ")->execute();
        $this->db->createCommand("CREATE TABLE IF NOT EXISTS `student_connection`( `id` INT NOT NULL AUTO_INCREMENT, `student_id` INT, `message_log_id` INT, PRIMARY KEY (`id`), CONSTRAINT `student_connection_student_id` FOREIGN KEY (`student_id`) REFERENCES `student`(`id`) ON UPDATE NO ACTION ON DELETE RESTRICT, CONSTRAINT `student_connection_message_log_id` FOREIGN KEY (`message_log_id`) REFERENCES `message_log`(`id`) ON UPDATE NO ACTION ON DELETE RESTRICT ); ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m181122_183940_new_student_message_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m181122_183940_new_student_message_table cannot be reverted.\n";

        return false;
    }
    */
}
