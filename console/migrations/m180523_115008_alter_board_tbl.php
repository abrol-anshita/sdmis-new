<?php

use yii\db\Migration;

/**
 * Class m180523_115008_alter_board_tbl
 */
class m180523_115008_alter_board_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `board`   
            DROP COLUMN `id`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180523_115008_alter_board_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180523_115008_alter_board_tbl cannot be reverted.\n";

        return false;
    }
    */
}
