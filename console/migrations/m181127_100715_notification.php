<?php

use yii\db\Migration;

/**
 * Class m181127_100715_notification
 */
class m181127_100715_notification extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
         $this->db->createCommand("ALTER TABLE  `notification` 
                                    ADD COLUMN `student_eservice_id` INT(11) NULL  AFTER `student_document_id`
                                ")->execute();
        
        $this->db->createCommand("ALTER TABLE `notification` 
                                    ADD INDEX `notification_student_eservice_id_idx` (`student_eservice_id` ASC);
                                    ALTER TABLE  `notification` 
                                    ADD CONSTRAINT `notification_student_eservice_id`
                                      FOREIGN KEY (`student_eservice_id`)
                                      REFERENCES `student_eservice` (`id`)
                                      ON DELETE RESTRICT
                                      ON UPDATE NO ACTION
                                ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m181127_100715_notification cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m181127_100715_notification cannot be reverted.\n";

        return false;
    }
    */
}
