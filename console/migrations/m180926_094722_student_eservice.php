<?php

use yii\db\Migration;

/**
 * Class m180926_094722_student_eservice
 */
class m180926_094722_student_eservice extends Migration {

    /**
     * {@inheritdoc}
     */
    public function safeUp() {
//        $this->db->createCommand("ALTER TABLE `student_fee` 
//        ADD COLUMN `other_details` VARCHAR(2000) NULL AFTER `total_fee`")->execute();
//
//        $this->db->createCommand(" CREATE TABLE `student_eservice` (
//                                    `id` int(11) NOT NULL AUTO_INCREMENT,
//                                    `eservice_id` int(2) NOT NULL,
//                                    `student_id` int(11) NOT NULL,
//                                    `student_fees_id` int(11) DEFAULT NULL,
//                                    `document` varchar(255) DEFAULT NULL,
//                                    `previous_details` varchar(255) DEFAULT NULL,
//                                    `updated_details` varchar(255) DEFAULT NULL,
//                                    `comments` varchar(255) DEFAULT NULL,
//                                    `status` tinyint(1) NOT NULL DEFAULT '0',
//                                    `status_on` int(11) DEFAULT NULL,
//                                    `status_by` int(11) DEFAULT NULL,
//                                    `created_by` int(11) DEFAULT NULL,
//                                    `modified_by` int(11) DEFAULT NULL,
//                                    `created_on` int(11) DEFAULT NULL,
//                                    `modified_on` int(11) DEFAULT NULL,
//                                    PRIMARY KEY (`id`),
//                                    KEY `student_eservice_eservice_id_idx` (`eservice_id`),
//                                    KEY `student_eservice_student_id_idx` (`student_id`),
//                                    KEY `student_eservice_created_by_idx` (`created_by`),
//                                    KEY `student_eservice_modified_by_idx` (`modified_by`),
//                                    KEY `stdent_eservice_student_fee_id_idx` (`student_fees_id`),
//                                    CONSTRAINT `stdent_eservice_student_fee_id` FOREIGN KEY (`student_fees_id`) REFERENCES `student_fee` (`id`) ON UPDATE NO ACTION,
//                                    CONSTRAINT `student_eservice_created_by` FOREIGN KEY (`created_by`) REFERENCES `student` (`id`) ON UPDATE NO ACTION,
//                                    CONSTRAINT `student_eservice_eservice_id` FOREIGN KEY (`eservice_id`) REFERENCES `eservice` (`id`) ON UPDATE NO ACTION,
//                                    CONSTRAINT `student_eservice_modified_by` FOREIGN KEY (`modified_by`) REFERENCES `student` (`id`) ON UPDATE NO ACTION,
//                                    CONSTRAINT `student_eservice_student_id` FOREIGN KEY (`student_id`) REFERENCES `student` (`id`) ON UPDATE NO ACTION
//                                  )")->execute();
        
        $this->db->createCommand("DROP TABLE `eservice`")->execute();
        
        $this->db->createCommand("DROP TABLE `eservice_detail`")->execute();
        
        $this->db->createCommand("CREATE TABLE `eservice` (
                                `id` int(2) NOT NULL AUTO_INCREMENT,
                                `guid` varchar(40) NOT NULL,
                                `type` int(1) NOT NULL,
                                `title` varchar(2000) NOT NULL,
                                `is_active` tinyint(1) NOT NULL DEFAULT '1',
                                `is_deleted` tinyint(1) NOT NULL DEFAULT '0',
                                `created_on` int(11) DEFAULT NULL,
                                `created_by` int(11) NOT NULL,
                                `modified_on` int(11) DEFAULT NULL,
                                `modified_by` int(11) NOT NULL,
                                PRIMARY KEY (`id`),
                                UNIQUE KEY `guid_UNIQUE` (`guid`),
                                KEY `eservice_created_by_idx` (`created_by`),
                                KEY `eservice_modified_by_idx` (`modified_by`),
                                CONSTRAINT `eservice_created_by` FOREIGN KEY (`created_by`) REFERENCES `user` (`id`) ON UPDATE NO ACTION,
                                CONSTRAINT `eservice_modified_by` FOREIGN KEY (`modified_by`) REFERENCES `user` (`id`) ON UPDATE NO ACTION
                              ) ")->execute();
        
        $this->db->createCommand(" CREATE TABLE `eservice_detail` (
                                    `id` int(11) NOT NULL AUTO_INCREMENT,
                                    `guid` varchar(40) NOT NULL,
                                    `eservice_id` int(2) NOT NULL,
                                    `with_effect_date` date NOT NULL,
                                    `fee` float NOT NULL,
                                    `is_active` tinyint(1) NOT NULL DEFAULT '1',
                                    `is_deleted` tinyint(1) NOT NULL DEFAULT '0',
                                    `created_on` int(11) DEFAULT NULL,
                                    `created_by` int(11) NOT NULL,
                                    `modified_on` int(11) DEFAULT NULL,
                                    `modified_by` int(11) NOT NULL,
                                    PRIMARY KEY (`id`),
                                    KEY `eservice_detail_created_by_idx` (`created_by`),
                                    KEY `eservice_detail_modified_by_idx` (`modified_by`),
                                    KEY `eservice_detail_eservice_id_idx` (`eservice_id`),
                                    CONSTRAINT `eservice_detail_created_by` FOREIGN KEY (`created_by`) REFERENCES `user` (`id`) ON UPDATE NO ACTION,
                                    CONSTRAINT `eservice_detail_eservice_id` FOREIGN KEY (`eservice_id`) REFERENCES `eservice` (`id`) ON UPDATE NO ACTION,
                                    CONSTRAINT `eservice_detail_modified_by` FOREIGN KEY (`modified_by`) REFERENCES `user` (`id`) ON UPDATE NO ACTION
                                  )")->execute();
    }
    
    

    /**
     * {@inheritdoc}
     */
    public function safeDown() {
        echo "m180926_094722_student_eservice cannot be reverted.\n";

        return false;
    }

    /*
      // Use up()/down() to run migration code without a transaction.
      public function up()
      {

      }

      public function down()
      {
      echo "m180926_094722_student_eservice cannot be reverted.\n";

      return false;
      }
     */
}
