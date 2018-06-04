<?php

use yii\db\Migration;

/**
 * Class m180602_123510_permission_table
 */
class m180602_123510_permission_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("CREATE TABLE `permission`( `permission_name` VARCHAR(100) NOT NULL, PRIMARY KEY (`permission_name`) ); ")->execute();
        $this->db->createCommand("CREATE TABLE `user_permission`( `permission_name` VARCHAR(100), `user_id` INT, CONSTRAINT `user_permission_name` FOREIGN KEY (`permission_name`) REFERENCES `permission`(`permission_name`) ON UPDATE NO ACTION ON DELETE RESTRICT, CONSTRAINT `user_permission_user_id` FOREIGN KEY (`user_id`) REFERENCES `user`(`id`) ON UPDATE NO ACTION ON DELETE RESTRICT ); ")->execute();
        $this->db->createCommand("CREATE TABLE `role`( `id` INT NOT NULL AUTO_INCREMENT, `guid` VARCHAR(40), `name` VARCHAR(100), `created_on` INT, PRIMARY KEY (`id`), UNIQUE INDEX `role_guid` (`guid`) ); ")->execute();
        $this->db->createCommand("ALTER TABLE `user` ADD COLUMN `role_id` INT NULL AFTER `guid`, ADD CONSTRAINT `user_role_id` FOREIGN KEY (`role_id`) REFERENCES `role`(`id`) ON UPDATE NO ACTION ON DELETE RESTRICT; ")->execute();
        $this->db->createCommand("CREATE TABLE `exam_center`( `id` INT NOT NULL AUTO_INCREMENT, `guid` VARCHAR(36), `user_id` INT, `regional_code` INT, `exam_center_code` VARCHAR(20), `name` VARCHAR(255), `address` TEXT, `address1` TEXT, `address2` TEXT, `country_code` INT, `state_code` INT, `district_code` INT, `pincode` INT, `seats_available` INT, `is_active` TINYINT(1) DEFAULT 1, `is_deleted` TINYINT(1) DEFAULT 0, `modified_by` INT, `created_by` INT, `modified_on` INT, `created_on` INT, PRIMARY KEY (`id`) ); ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180602_123510_permission_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180602_123510_permission_table cannot be reverted.\n";

        return false;
    }
    */
}
