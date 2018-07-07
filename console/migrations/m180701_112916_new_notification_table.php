<?php

use yii\db\Migration;

/**
 * Class m180701_112916_new_notification_table
 */
class m180701_112916_new_notification_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
       // $this->db->createCommand("CREATE TABLE `notification`( `id` INT NOT NULL AUTO_INCREMENT, `student_id` INT, `user_id` INT, `student_document_id` INT, `message` TEXT, `user_created_by` INT, `student_created_by` INT, `created_on` INT, PRIMARY KEY (`id`), CONSTRAINT `notification_student_id` FOREIGN KEY (`student_id`) REFERENCES `student`(`id`) ON UPDATE NO ACTION ON DELETE RESTRICT, CONSTRAINT `notification_user_id` FOREIGN KEY (`user_id`) REFERENCES `user`(`id`) ON UPDATE NO ACTION ON DELETE RESTRICT, CONSTRAINT `notification_student_document_id` FOREIGN KEY (`student_document_id`) REFERENCES `student_document`(`id`) ON UPDATE NO ACTION ON DELETE RESTRICT, CONSTRAINT `notification_user_created_by` FOREIGN KEY (`user_created_by`) REFERENCES `user`(`id`) ON UPDATE NO ACTION ON DELETE RESTRICT, CONSTRAINT `notification_student_created_by` FOREIGN KEY (`student_created_by`) REFERENCES `student`(`id`) ON UPDATE NO ACTION ON DELETE RESTRICT ); ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180701_112916_new_notification_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180701_112916_new_notification_table cannot be reverted.\n";

        return false;
    }
    */
}
