<?php

use yii\db\Migration;

/**
 * Class m180519_102238_create_block_date_tbl
 */
class m180519_102238_create_block_date_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("  CREATE TABLE `block_date`(  
            `stream_code` TINYINT(10) NOT NULL,
            `block_code` SMALLINT(10) NOT NULL,
            `academic_year_code` SMALLINT(10) NOT NULL,
            `start_date` VARCHAR(20),
            `end_date` VARCHAR(20),
            `extension_date` VARCHAR(20),
            `is_active` TINYINT(1) DEFAULT 1,
            `is_deleted` TINYINT(1) DEFAULT 0,
            `created_on` INT,
            `created_by` INT,
            `modified_on` INT,
            `modified_by` INT,
            INDEX `block_date_stream_code` (`stream_code`),
            INDEX `block_date_block_code` (`block_code`),
            INDEX `block_date_academic_year_code` (`academic_year_code`),
            CONSTRAINT `block_date_stream_code` FOREIGN KEY (`stream_code`) REFERENCES `stream`(`code`) ON UPDATE NO ACTION ON DELETE RESTRICT,
            CONSTRAINT `block_date_block_code` FOREIGN KEY (`block_code`) REFERENCES `block`(`code`) ON UPDATE NO ACTION ON DELETE RESTRICT,
            CONSTRAINT `block_date_academic_year_code` FOREIGN KEY (`academic_year_code`) REFERENCES `academic_year`(`code`) ON UPDATE NO ACTION ON DELETE RESTRICT
          );")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180519_102238_create_block_date_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180519_102238_create_block_date_tbl cannot be reverted.\n";

        return false;
    }
    */
}
