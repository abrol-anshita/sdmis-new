<?php

use yii\db\Migration;

/**
 * Class m180626_175948_alter_role_table
 */
class m180626_175948_alter_role_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
//        $this->db->createCommand("ALTER TABLE `user` DROP COLUMN `role_id`, DROP INDEX `user_role_id`, DROP FOREIGN KEY `user_role_id`; ")->execute();
//        $this->db->createCommand("DROP TABLE `role`; ")->execute();
//        $this->db->createCommand("CREATE TABLE `role`( `name` VARCHAR(20) NOT NULL, PRIMARY KEY (`name`) ); ")->execute();
//        $this->db->createCommand("ALTER TABLE `role` CHANGE `name` `id` INT NOT NULL, ADD COLUMN `name` VARCHAR(20) NULL AFTER `id`; ")->execute();
//        $this->db->createCommand("ALTER TABLE `user` ADD COLUMN `role_id` INT NULL AFTER `guid`, ADD CONSTRAINT `user_role_id` FOREIGN KEY (`role_id`) REFERENCES `role`(`id`) ON UPDATE NO ACTION ON DELETE RESTRICT;  ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180626_175948_alter_role_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180626_175948_alter_role_table cannot be reverted.\n";

        return false;
    }
    */
}
