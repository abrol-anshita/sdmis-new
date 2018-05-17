<?php

use yii\db\Migration;

/**
 * Class m180517_114112_alter_table_stream
 */
class m180517_114112_alter_table_stream extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `stream`   
            CHANGE `id` `id` INT(11) NULL,
            ADD COLUMN `code` SMALLINT(10) NOT NULL AFTER `name`, 
            DROP PRIMARY KEY,
            ADD PRIMARY KEY (`code`);")->execute();
        
        $this->db->createCommand("ALTER TABLE `stream` DROP FOREIGN KEY `stream_created_by`;")->execute();
        $this->db->createCommand("ALTER TABLE `stream` ADD CONSTRAINT `stream_created_by` FOREIGN KEY (`created_by`) REFERENCES `user`(`id`) ON UPDATE NO ACTION ON DELETE RESTRICT;")->execute();
        $this->db->createCommand("ALTER TABLE `stream` DROP FOREIGN KEY `stream_modified_by`;")->execute();
        $this->db->createCommand("ALTER TABLE `stream` ADD CONSTRAINT `stream_modified_by` FOREIGN KEY (`modified_by`) REFERENCES `user`(`id`) ON UPDATE NO ACTION ON DELETE RESTRICT;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180517_114112_alter_table_stream cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180517_114112_alter_table_stream cannot be reverted.\n";

        return false;
    }
    */
}
