<?php

use yii\db\Migration;

/**
 * Class m180514_070131_add_stream_board_and_registration_tbl
 */
class m180514_070131_add_stream_board_and_registration_tbl extends Migration
{

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("CREATE TABLE `board` (
                `id` int(11) NOT NULL AUTO_INCREMENT,
                `guid` varchar(40) NOT NULL,
                `name` varchar(255) NOT NULL,
                `toc_min_year_limit` int(11) NOT NULL,
                `toc_max_year_limit` int(11) NOT NULL,
                `toc_subjects_limit` int(11) NOT NULL,
                `is_active` tinyint(1) DEFAULT '1',
                `is_deleted` tinyint(1) DEFAULT '0',
                `created_on` int(11) DEFAULT NULL,
                `created_by` int(11) DEFAULT NULL,
                `modified_on` int(11) DEFAULT NULL,
                `modified_by` int(11) DEFAULT NULL,
                PRIMARY KEY (`id`),
                UNIQUE KEY `board_guid` (`guid`),
                KEY `board_created_by` (`created_by`),
                KEY `board_modified_by` (`modified_by`),
                CONSTRAINT `board_created_by` FOREIGN KEY (`created_by`) REFERENCES `user` (`id`) ON DELETE SET NULL ON UPDATE NO ACTION,
                CONSTRAINT `board_modified_by` FOREIGN KEY (`modified_by`) REFERENCES `user` (`id`) ON DELETE SET NULL ON UPDATE NO ACTION
        );")->execute();

        $this->db->createCommand("CREATE TABLE `academic_year` (
                `id` int(11) NOT NULL AUTO_INCREMENT,
                `guid` varchar(40) NOT NULL,
                `name` varchar(100) NOT NULL,
                `from_date` varchar(20) NOT NULL,
                `to_date` varchar(20) NOT NULL,
                `is_active` tinyint(1) DEFAULT '1',
                `is_deleted` tinyint(1) DEFAULT '0',
                `created_on` int(11) DEFAULT NULL,
                `created_by` int(11) DEFAULT NULL,
                `modified_on` int(11) DEFAULT NULL,
                `modified_by` int(11) DEFAULT NULL,
                PRIMARY KEY (`id`),
                UNIQUE KEY `academic_year_guid` (`guid`),
                UNIQUE KEY `registration_name` (`name`),
                KEY `academic_year_created_by` (`created_by`),
                KEY `academic_year_modified_by` (`modified_by`),
                CONSTRAINT `academic_year_created_by` FOREIGN KEY (`created_by`) REFERENCES `user` (`id`) ON DELETE SET NULL ON UPDATE NO ACTION,
                CONSTRAINT `academic_year_modified_by` FOREIGN KEY (`modified_by`) REFERENCES `user` (`id`) ON DELETE SET NULL ON UPDATE NO ACTION
        );")->execute();

        $this->db->createCommand("CREATE TABLE `stream` (
                `id` int(11) NOT NULL AUTO_INCREMENT,
                `guid` varchar(40) NOT NULL,
                `name` varchar(100) NOT NULL,
                `is_active` tinyint(1) DEFAULT '1',
                `is_deleted` tinyint(1) DEFAULT '0',
                `created_on` int(11) DEFAULT NULL,
                `created_by` int(11) DEFAULT NULL,
                `modified_on` int(11) DEFAULT NULL,
                `modified_by` int(11) DEFAULT NULL,
                PRIMARY KEY (`id`),
                UNIQUE KEY `stream_guid` (`guid`),
                UNIQUE KEY `stream_name` (`name`),
                KEY `stream_created_by` (`created_by`),
                KEY `stream_modified_by` (`modified_by`),
                CONSTRAINT `stream_created_by` FOREIGN KEY (`created_by`) REFERENCES `user` (`id`) ON DELETE SET NULL ON UPDATE NO ACTION,
                CONSTRAINT `stream_modified_by` FOREIGN KEY (`modified_by`) REFERENCES `user` (`id`) ON DELETE SET NULL ON UPDATE NO ACTION
        ); ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180514_070131_add_stream_board_and_registration_tbl cannot be reverted.\n";

        return false;
    }

    /*
      // Use up()/down() to run migration code without a transaction.
      public function up()
      {

      }

      public function down()
      {
      echo "m180514_070131_add_stream_board_and_registration_tbl cannot be reverted.\n";

      return false;
      }
     */
}
