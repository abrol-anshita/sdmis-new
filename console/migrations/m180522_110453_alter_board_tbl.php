<?php

use yii\db\Migration;

/**
 * Class m180522_110453_alter_board_tbl
 */
class m180522_110453_alter_board_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `board`   
            CHANGE `code` `code` SMALLINT(6) NOT NULL  FIRST;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180522_110453_alter_board_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180522_110453_alter_board_tbl cannot be reverted.\n";

        return false;
    }
    */
}
