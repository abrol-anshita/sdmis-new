<?php

use yii\db\Migration;

/**
 * Handles the creation of table `country`.
 */
class m180508_125406_create_country_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("CREATE TABLE `country` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `guid` varchar(36) DEFAULT NULL,
        `name` varchar(100) NOT NULL,
        `is_active` tinyint(1) NULL,
        `is_deleted` tinyint(1) DEFAULT '0',
        `created_by` int(11) DEFAULT NULL,
        `modified_by` int(11) DEFAULT NULL,
        `created_on` int(11) DEFAULT NULL,
        `modified_on` int(11) DEFAULT NULL,
        PRIMARY KEY (`id`),
        UNIQUE KEY `unqie_name` (`name`),
        UNIQUE KEY `unique_guid` (`guid`),
        KEY `country_name` (`name`),
        KEY `country_created_by` (`created_by`),
        KEY `country_modified_by` (`modified_by`),
        CONSTRAINT `fk_country_created_by_user_id` FOREIGN KEY (`created_by`) REFERENCES `user` (`id`) ON DELETE SET NULL ON UPDATE NO ACTION,
        CONSTRAINT `fk_country_modified_by_user_id` FOREIGN KEY (`modified_by`) REFERENCES `user` (`id`) ON DELETE SET NULL ON UPDATE NO ACTION
        ) ENGINE=InnoDB DEFAULT CHARSET=latin1
        ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('country');
    }
}
