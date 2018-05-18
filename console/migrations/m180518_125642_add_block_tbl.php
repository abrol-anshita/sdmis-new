<?php

use yii\db\Migration;

/**
 * Class m180518_125642_add_block_tbl
 */
class m180518_125642_add_block_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("CREATE TABLE `block`(  
            `Name` VARCHAR(100) NOT NULL,
            `stream_id` TINYINT NOT NULL,
            `code` SMALLINT NOT NULL,
            `created_on` INT,
            `created_by` INT,
            `modified_on` INT,
            `modified_by` INT,
            PRIMARY KEY (`code`),
            INDEX `block_stream_id` (`stream_id`),
            CONSTRAINT `block_create_by` FOREIGN KEY (`created_by`) REFERENCES `user`(`id`) ON UPDATE NO ACTION ON DELETE RESTRICT,
            CONSTRAINT `block_modified_by` FOREIGN KEY (`modified_by`) REFERENCES `user`(`id`) ON UPDATE NO ACTION ON DELETE RESTRICT,
            CONSTRAINT `block_stream` FOREIGN KEY (`stream_id`) REFERENCES `stream`(`code`) ON UPDATE NO ACTION ON DELETE RESTRICT
          );")->execute();
        
        $this->db->createCommand("ALTER TABLE `block`   
            CHANGE `Name` `name` VARCHAR(100) CHARSET latin1 COLLATE latin1_swedish_ci NOT NULL;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180518_125642_add_block_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180518_125642_add_block_tbl cannot be reverted.\n";

        return false;
    }
    */
}
