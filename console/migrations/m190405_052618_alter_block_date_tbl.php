<?php

use yii\db\Migration;

/**
 * Class m190405_052618_alter_block_date_tbl
 */
class m190405_052618_alter_block_date_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        Yii::$app->db->createCommand("ALTER TABLE `block_date`   
            CHANGE `academic_year_code` `academic_year_code` SMALLINT(4) NOT NULL.
            CHANGE `stream_code` `stream_code` TINYINT(1) NOT NULL,
            CHANGE `block_code` `block_code` SMALLINT(2) NOT NULL,
            CHANGE `start_date` `start_date` DATE NOT NULL,
            CHANGE `end_date` `end_date` DATE NOT NULL,
            CHANGE `extension_date` `extension_date` DATE NOT NULL,
            CHANGE `last_confirm_date` `last_confirm_date` DATE NULL,
            CHANGE `exam_start_date` `exam_fee_start_date` DATE NULL,
            CHANGE `exam_end_date` `exam_fee_end_date` DATE NULL,
            CHANGE `exam_extended_date` `exam_fee_extended_date` DATE NULL,
            ADD COLUMN `exam_year` INT(4) NOT NULL AFTER `exam_data_download_date`,
            ADD COLUMN `exam_month` INT(2) NOT NULL AFTER `exam_year`,
            ADD COLUMN `exam_valid_upto_year` INT(4) NOT NULL AFTER `exam_month`,
            ADD COLUMN `exam_valid_upto_month` INT(2) NOT NULL AFTER `exam_valid_upto_year`,
            CHANGE `is_active` `is_active` TINYINT(1) DEFAULT 1  NOT NULL,
            CHANGE `is_deleted` `is_deleted` TINYINT(1) DEFAULT 0  NOT NULL,
            CHANGE `created_on` `created_on` INT(11) NOT NULL,
            CHANGE `modified_on` `modified_on` INT(11) NOT NULL,
            DROP FOREIGN KEY `block_date_block_code`,
            DROP FOREIGN KEY `block_date_stream_code`;
          ")->execute();
        
        Yii::$app->db->createCommand("ALTER TABLE `block_date`  
            ADD CONSTRAINT `block_date_stream_code` FOREIGN KEY (`stream_code`) REFERENCES `stream`(`code`) ON UPDATE NO ACTION,
            ADD CONSTRAINT `block_date_block_code` FOREIGN KEY (`block_code`) REFERENCES `block`(`code`) ON UPDATE NO ACTION;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m190405_052618_alter_block_date_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m190405_052618_alter_block_date_tbl cannot be reverted.\n";

        return false;
    }
    */
}
