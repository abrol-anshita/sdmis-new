<?php

use yii\db\Migration;

/**
 * Class m191022_121031_alter_user_tbl
 */
class m191022_121031_alter_user_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `user`   
            ADD COLUMN `student_clock` TINYINT(1) DEFAULT 0  NULL AFTER `student_capacity`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m191022_121031_alter_user_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m191022_121031_alter_user_tbl cannot be reverted.\n";

        return false;
    }
    */
}
