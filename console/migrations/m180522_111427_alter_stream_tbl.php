<?php

use yii\db\Migration;

/**
 * Class m180522_111427_alter_stream_tbl
 */
class m180522_111427_alter_stream_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `stream`   
            CHANGE `code` `code` TINYINT(1) NOT NULL  FIRST;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180522_111427_alter_stream_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180522_111427_alter_stream_tbl cannot be reverted.\n";

        return false;
    }
    */
}
