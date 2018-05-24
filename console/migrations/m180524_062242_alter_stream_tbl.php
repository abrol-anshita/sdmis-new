<?php

use yii\db\Migration;

/**
 * Class m180524_062242_alter_stream_tbl
 */
class m180524_062242_alter_stream_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `stream`   
            ADD  UNIQUE INDEX `stream_enrolment_code` (`enrolment_code`);")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180524_062242_alter_stream_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180524_062242_alter_stream_tbl cannot be reverted.\n";

        return false;
    }
    */
}
