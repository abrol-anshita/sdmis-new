<?php

use yii\db\Migration;

/**
 * Class m191128_051132_alter_user_connection_tbl
 */
class m191128_051132_alter_user_connection_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `user_connection`   
            ADD COLUMN `stream` VARCHAR(20) NULL AFTER `public_exam_center_code`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m191128_051132_alter_user_connection_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m191128_051132_alter_user_connection_tbl cannot be reverted.\n";

        return false;
    }
    */
}
