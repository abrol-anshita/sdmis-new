<?php

use yii\db\Migration;

/**
 * Class m180518_122309_alter_stream_tbl
 */
class m180518_122309_alter_stream_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `stream`   
            DROP COLUMN `id`, 
            CHANGE `code` `code` TINYINT(1) NOT NULL,
            ADD COLUMN `reference_code` VARCHAR(1) NULL AFTER `code`,
            ADD COLUMN `enrolment_code` VARCHAR(2) NULL AFTER `reference_code`,
            ADD COLUMN `description` VARCHAR(255) NULL AFTER `enrolment_code`, 
            ADD  UNIQUE INDEX `stream_reference_code` (`reference_code`);")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180518_122309_alter_stream_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180518_122309_alter_stream_tbl cannot be reverted.\n";

        return false;
    }
    */
}
