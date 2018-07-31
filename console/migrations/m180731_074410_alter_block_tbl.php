<?php

use yii\db\Migration;

/**
 * Class m180731_074410_alter_block_tbl
 */
class m180731_074410_alter_block_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `block`   
        DROP INDEX `block_reference_code`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180731_074410_alter_block_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180731_074410_alter_block_tbl cannot be reverted.\n";

        return false;
    }
    */
}
