<?php

use yii\db\Migration;

/**
 * Class m180517_110645_alter_board_tbl
 */
class m180517_110645_alter_board_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `nios`.`board` CHANGE `id` `id` INT(11) NULL, CHANGE `code` `code` SMALLINT NOT NULL, DROP PRIMARY KEY, ADD PRIMARY KEY (`code`);")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180517_110645_alter_board_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180517_110645_alter_board_tbl cannot be reverted.\n";

        return false;
    }
    */
}
