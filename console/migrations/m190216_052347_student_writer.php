<?php

use yii\db\Migration;

/**
 * Class m190216_052347_student_writer
 */
class m190216_052347_student_writer extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
         Yii::$app->db->createCommand("CREATE TABLE `student_writer` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `student_id` int(11) NOT NULL,
            `student_eservice_id` int(11) NOT NULL,
            `stream_code` tinyint(1) NOT NULL,
            `academic_year_code` smallint(6) NOT NULL,
            `block_code` smallint(6) NOT NULL,
            `name` varchar(255) DEFAULT NULL,
            `father_name` varchar(255) DEFAULT NULL,
            `mother_name` varchar(255) DEFAULT NULL,
            `date_of_birth` date DEFAULT NULL,
            `academic_qualification` int(11) DEFAULT NULL,
            `gender` tinyint(1) DEFAULT NULL,
            `photo` int(11) DEFAULT NULL,
            `aadhar_document` int(11) DEFAULT NULL,
            `created_on` int(11) DEFAULT NULL,
            `created_by` int(11) DEFAULT NULL,
            `modified_on` int(11) DEFAULT NULL,
            `modified_by` int(11) DEFAULT NULL,
            PRIMARY KEY (`id`),
            KEY `student_writer_student_id_idx` (`student_id`),
            KEY `student_writer_student_eservice_id_idx` (`student_eservice_id`),
            KEY `student_writer_academic_code_idx` (`academic_year_code`),
            KEY `student_writer_block_code_idx` (`block_code`),
            KEY `student_writer_stream_code_idx` (`stream_code`),
            KEY `student_writer_photo_idx` (`photo`),
            KEY `student_writer_aadhar_document_idx` (`aadhar_document`),
            CONSTRAINT `student_writer_aadhar_document` FOREIGN KEY (`aadhar_document`) REFERENCES `media` (`id`) ON UPDATE NO ACTION,
            CONSTRAINT `student_writer_academic_code` FOREIGN KEY (`academic_year_code`) REFERENCES `academic_year` (`code`) ON UPDATE NO ACTION,
            CONSTRAINT `student_writer_block_code` FOREIGN KEY (`block_code`) REFERENCES `block` (`code`) ON UPDATE NO ACTION,
            CONSTRAINT `student_writer_photo` FOREIGN KEY (`photo`) REFERENCES `media` (`id`) ON UPDATE NO ACTION,
            CONSTRAINT `student_writer_stream_code` FOREIGN KEY (`stream_code`) REFERENCES `stream` (`code`) ON UPDATE NO ACTION,
            CONSTRAINT `student_writer_student_eservice_id` FOREIGN KEY (`student_eservice_id`) REFERENCES `student_eservice` (`id`) ON UPDATE NO ACTION,
            CONSTRAINT `student_writer_student_id` FOREIGN KEY (`student_id`) REFERENCES `student` (`id`) ON UPDATE NO ACTION
          ) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=latin1
          ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m190216_052347_student_writer cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m190216_052347_student_writer cannot be reverted.\n";

        return false;
    }
    */
}
