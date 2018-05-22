<?php

use yii\db\Migration;

/**
 * Class m180522_095835_alter_block_tbl
 */
class m180522_095835_alter_block_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `block`   
                CHANGE `code` `code` SMALLINT(6) NOT NULL  FIRST,
                CHANGE `stream_id` `stream_code` TINYINT(4) NOT NULL;")->execute();
        
        $this->db->createCommand("ALTER TABLE `block`   
            DROP INDEX `block_stream_id`,
            ADD  INDEX `block_stream_code` (`stream_code`);")->execute();
        
        $this->db->createCommand("ALTER TABLE `block` 
            ADD CONSTRAINT `block_stream_code` FOREIGN KEY (`stream_code`) REFERENCES `stream`(`code`) ON UPDATE NO ACTION,
            DROP FOREIGN KEY `block_stream`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180522_095835_alter_block_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180522_095835_alter_block_tbl cannot be reverted.\n";

        return false;
    }
    */
}
