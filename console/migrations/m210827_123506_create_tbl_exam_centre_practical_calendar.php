<?php

use yii\db\Migration;

/**
 * Class m210827_123506_create_tbl_exam_centre_practical_calendar
 */
class m210827_123506_create_tbl_exam_centre_practical_calendar extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createCommand("CREATE TABLE `exam_centre_practical_calendar` (
            id INT(11) NOT NULL AUTO_INCREMENT,
              `exam_centre_code` INT(11) NOT NULL,
               subject_code SMALLINT(10) NOT NULL,
              `date` DATE NOT NULL,
              `seats_available` INT(11) NOT NULL,
              `seats_consume` INT(11) NOT NULL DEFAULT '0',
              `created_by` INT(11) DEFAULT NULL,
              `created_on` INT(11) DEFAULT NULL,
              PRIMARY KEY (`id`), 
              UNIQUE KEY `idx_exam_centre_practical_calendar_exam_centre_code_date` (`exam_centre_code`,`date`),
               KEY `exam_centre_practical_calendar_date` (`date`),
              CONSTRAINT `exam_centre_practical_calendar_created_by` FOREIGN KEY (`created_by`) REFERENCES `user` (`id`) ON UPDATE NO ACTION,
              CONSTRAINT `exam_centre_practical_calendar_subject_code` FOREIGN KEY (`subject_code`) REFERENCES `subject` (`code`) ON UPDATE NO ACTION,
              CONSTRAINT `exam_centre_practical_calendar_exam_centre_code` FOREIGN KEY (`exam_centre_code`) REFERENCES `exam_centre_practical` (`code`) 
            ) ENGINE=INNODB DEFAULT CHARSET=latin1")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m210827_123506_create_tbl_exam_centre_practical_calendar cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m210827_123506_create_tbl_exam_centre_practical_calendar cannot be reverted.\n";

        return false;
    }
    */
}
