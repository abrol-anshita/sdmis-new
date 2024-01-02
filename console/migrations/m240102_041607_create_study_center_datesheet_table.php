<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%study_center_datesheet}}`.
 */
class m240102_041607_create_study_center_datesheet_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("CREATE TABLE `study_center_datesheet` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `guid` varchar(255) DEFAULT NULL,
            `study_center_id` int(11) NOT NULL,
            `academic_year_code` smallint(4) NOT NULL,
            `stream_code` tinyint(1) NOT NULL,
            `block_code` smallint(6) NOT NULL,
            `media_id` int(11) NOT NULL,
            `is_active` tinyint(1) DEFAULT NULL,
            `created_by` int(11) NOT NULL DEFAULT '1',
            `created_on` int(11) DEFAULT NULL,
            `modified_by` int(11) DEFAULT NULL,
            `modified_on` int(11) DEFAULT NULL,
            PRIMARY KEY (`id`),
            UNIQUE KEY `study_center_datesheet_guid` (`guid`),
            KEY `study_center_datesheet_study_center_id` (`study_center_id`),
            KEY `study_center_datesheet_academic_year_code` (`academic_year_code`),
            KEY `study_center_datesheet_stream_code` (`stream_code`),
            KEY `study_center_datesheet_block_code` (`block_code`),
            KEY `study_center_datesheet_media_id` (`media_id`),
            KEY `study_center_datesheet_created_by` (`created_by`),
            KEY `study_center_datesheet_modified_by` (`modified_by`),
            CONSTRAINT `fk_study_center_datesheet_academic_year_code` FOREIGN KEY (`academic_year_code`) REFERENCES `academic_year` (`code`) ON UPDATE NO ACTION,
            CONSTRAINT `fk_study_center_datesheet_study_center_id` FOREIGN KEY (`study_center_id`) REFERENCES `study_center` (`id`) ON UPDATE NO ACTION,
            CONSTRAINT `study_center_datesheet_block_code` FOREIGN KEY (`block_code`) REFERENCES `block` (`code`) ON UPDATE CASCADE,
            CONSTRAINT `study_center_datesheet_created_by` FOREIGN KEY (`created_by`) REFERENCES `user` (`id`) ON UPDATE NO ACTION,
            CONSTRAINT `study_center_datesheet_media_id` FOREIGN KEY (`media_id`) REFERENCES `media` (`id`) ON UPDATE NO ACTION,
            CONSTRAINT `study_center_datesheet_modified_by` FOREIGN KEY (`modified_by`) REFERENCES `user` (`id`) ON UPDATE NO ACTION,
            CONSTRAINT `study_center_datesheet_stream_code` FOREIGN KEY (`stream_code`) REFERENCES `stream` (`code`) ON UPDATE NO ACTION
          ) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=latin1;"
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%study_center_datesheet}}');
    }
}
