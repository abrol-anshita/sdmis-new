<?php

use yii\db\Migration;

/**
 * Class m200522_070642_create_mst_banner_tbl
 */
class m200522_070642_create_mst_banner_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("CREATE TABLE `mst_banner`(  
                `id` INT(11) NOT NULL AUTO_INCREMENT,
                `media_id` INT(11) NOT NULL,
                `is_active` TINYINT(1) NOT NULL DEFAULT 1,
                `created_by` INT(11),
                `modified_by` INT(11),
                `created_on` INT(11),
                `modified_on` INT(11),
                PRIMARY KEY (`id`),
                INDEX `key_media_id` (`media_id`),
                INDEX `key_created_by` (`created_by`),
                INDEX `key_modified_by` (`modified_by`),
                CONSTRAINT `fk_media_id` FOREIGN KEY (`media_id`) REFERENCES `media`(`id`) ON UPDATE NO ACTION ON DELETE RESTRICT
              );")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m200522_070642_create_mst_banner_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m200522_070642_create_mst_banner_tbl cannot be reverted.\n";

        return false;
    }
    */
}
