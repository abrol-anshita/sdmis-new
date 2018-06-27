<?php

use yii\db\Migration;

/**
 * Class m180627_115737_alter_study_center_seat_tbl
 */
class m180627_115737_alter_study_center_seat_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `study_center_seat`   
            CHANGE `stream_code` `stream_code` TINYINT(1) NULL,
            CHANGE `block_code` `block_code` SMALLINT(6) NULL;")->execute();
        
        $this->db->createCommand("ALTER TABLE `study_center_seat`  
            ADD CONSTRAINT `study_center_seat_stream_code` FOREIGN KEY (`stream_code`) REFERENCES `stream`(`code`) ON UPDATE NO ACTION ON DELETE RESTRICT,
            ADD CONSTRAINT `study_center_seat_block_code` FOREIGN KEY (`block_code`) REFERENCES `block`(`code`) ON UPDATE NO ACTION ON DELETE RESTRICT;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180627_115737_alter_study_center_seat_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180627_115737_alter_study_center_seat_tbl cannot be reverted.\n";

        return false;
    }
    */
}
