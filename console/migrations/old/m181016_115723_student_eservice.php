<?php

use yii\db\Migration;

/**
 * Class m181016_115723_student_eservice
 */
class m181016_115723_student_eservice extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `student_eservice` 
                                ADD COLUMN `request_id` VARCHAR(13) NULL AFTER `delivery_mode`,
                                ADD COLUMN `media_id` INT(11) NULL AFTER `request_id`
                                ")->execute();
        
        $this->db->createCommand("ALTER TABLE `student_eservice` 
                                ADD INDEX `student_eservice_media_id_idx` (`media_id` ASC);
                                ALTER TABLE  `student_eservice` 
                                ADD CONSTRAINT `student_eservice_media_id`
                                  FOREIGN KEY (`media_id`)
                                  REFERENCES  `media` (`id`)
                                  ON DELETE RESTRICT
                                  ON UPDATE NO ACTION
                                ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m181016_115723_student_eservice cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m181016_115723_student_eservice cannot be reverted.\n";

        return false;
    }
    */
}
