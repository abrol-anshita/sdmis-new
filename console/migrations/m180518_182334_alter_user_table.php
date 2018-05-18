<?php

use yii\db\Migration;

/**
 * Class m180518_182334_alter_user_table
 */
class m180518_182334_alter_user_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `user` DROP COLUMN `role_id`, DROP INDEX `user_role_id`, DROP FOREIGN KEY `user_role_id`; ")->execute();

        $this->db->createCommand('DROP TABLE `role`; ');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180518_182334_alter_user_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180518_182334_alter_user_table cannot be reverted.\n";

        return false;
    }
    */
}
