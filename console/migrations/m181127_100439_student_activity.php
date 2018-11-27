<?php

use yii\db\Migration;

/**
 * Class m181127_100439_student_activity
 */
class m181127_100439_student_activity extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `student_activity` 
                                ADD COLUMN `student_eservice_id` INT(11) NULL AFTER `student_id`,
                                ADD COLUMN `application_type` VARCHAR(20) NULL AFTER `student_eservice_id`
                                ")->execute();
        
        $this->db->createCommand("ALTER TABLE  `student_activity` 
                                    ADD INDEX `student_activity_student_eservice_id_idx` (`student_eservice_id` ASC);
                                    ALTER TABLE  `student_activity` 
                                    ADD CONSTRAINT `student_activity_student_eservice_id`
                                      FOREIGN KEY (`student_eservice_id`)
                                      REFERENCES  `student_eservice` (`id`)
                                      ON DELETE RESTRICT
                                      ON UPDATE NO ACTION
                                ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m181127_100439_student_activity cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m181127_100439_student_activity cannot be reverted.\n";

        return false;
    }
    */
}
