<?php

use yii\db\Migration;

/**
 * Class m210408_072448_create_tbl_mst_event
 */
class m210408_072448_create_tbl_mst_event extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("CREATE TABLE `mst_event` (
            `id` INT(11) NOT NULL AUTO_INCREMENT,
            `guid` VARCHAR(36) NOT NULL,
            `name` VARCHAR(255) NOT NULL,
            `media_id` INT(11) NOT NULL,
            `external_link` VARCHAR(255) DEFAULT NULL,
            `start_date` DATE NOT NULL,
            `end_date` DATE NOT NULL,
            `is_active` TINYINT(1) NOT NULL DEFAULT '1',
            `created_by` INT(11) DEFAULT NULL,
            `modified_by` INT(11) DEFAULT NULL,
            `created_on` INT(11) DEFAULT NULL,
            `modified_on` INT(11) DEFAULT NULL,
            PRIMARY KEY (`id`),
            KEY `key_media_id` (`media_id`),
            KEY `key_created_by` (`created_by`),
            KEY `key_modified_by` (`modified_by`),
            CONSTRAINT `fk_mst_event_media_id` FOREIGN KEY (`media_id`) REFERENCES `media` (`id`) ON UPDATE NO ACTION
          ) ENGINE=INNODB DEFAULT CHARSET=latin1
        ")->execute();

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m210408_072448_create_tbl_mst_event cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m210408_072448_create_tbl_mst_event cannot be reverted.\n";

        return false;
    }
    */
}
