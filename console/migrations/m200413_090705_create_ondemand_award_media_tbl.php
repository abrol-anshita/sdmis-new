<?php

use yii\db\Migration;

/**
 * Class m200413_090705_create_ondemand_award_media_tbl
 */
class m200413_090705_create_ondemand_award_media_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("CREATE TABLE `ondemand_award_media` (
            `id` INT(11) NOT NULL AUTO_INCREMENT,
            `guid` VARCHAR(36) DEFAULT NULL,
            `filename` VARCHAR(255) NOT NULL,
            `filepath` VARCHAR(255) DEFAULT NULL,
            `filesize` INT(11) DEFAULT NULL,
            `filetype` VARCHAR(255) DEFAULT NULL,
            `cdn_path` VARCHAR(255) DEFAULT NULL,
            `media_id` INT(11) DEFAULT NULL,
            `total_rows` INT(11) DEFAULT NULL,
            `success_rows` INT(11) DEFAULT NULL,
            `processed_rows` INT(11) DEFAULT NULL,
            `failed_rows` INT(11) DEFAULT NULL,
            `created_on` INT(11) DEFAULT NULL,
            `modified_on` INT(11) DEFAULT NULL,
            `created_by` INT(11) DEFAULT NULL,
            `modified_by` INT(11) DEFAULT NULL,
            PRIMARY KEY (`id`),
            UNIQUE KEY `ondemand_award_media_guid` (`guid`),
            KEY `ondemand_award_media_media_id` (`media_id`),
            KEY `ondemand_award_media_created_by` (`created_by`),
            KEY `ondemand_award_media_modified_by` (`modified_by`),
            CONSTRAINT `ondemand_award_media_media_id` FOREIGN KEY (`media_id`) REFERENCES `media` (`id`) ON DELETE SET NULL ON UPDATE NO ACTION,
            CONSTRAINT `ondemand_award_media_created_by` FOREIGN KEY (`created_by`) REFERENCES `student` (`id`) ON UPDATE NO ACTION,
            CONSTRAINT `ondemand_award_media_modified_by` FOREIGN KEY (`modified_by`) REFERENCES `student` (`id`) ON UPDATE NO ACTION
          ) ENGINE=INNODB DEFAULT CHARSET=latin1;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m200413_090705_create_ondemand_award_media_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m200413_090705_create_ondemand_award_media_tbl cannot be reverted.\n";

        return false;
    }
    */
}
