<?php

use yii\db\Migration;

/**
 * Class m180504_111842_new_role_table
 */
class m180504_111842_new_role_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("CREATE TABLE `role`( `id` INT NOT NULL AUTO_INCREMENT, `name` VARCHAR(100) NOT NULL, `status` TINYINT(1) DEFAULT 1, PRIMARY KEY (`id`) ); ")->execute();
        
        $this->db->createCommand("ALTER TABLE `user` ADD COLUMN `role_id` INT NULL AFTER `username`, ADD CONSTRAINT `user_role_id` FOREIGN KEY (`role_id`) REFERENCES `role`(`id`) ON UPDATE NO ACTION ON DELETE SET NULL; ")->execute();
        
        $this->db->createCommand("ALTER TABLE `user` ADD COLUMN `is_deleted` TINYINT(1) DEFAULT 0 NULL AFTER `status`, ADD COLUMN `created_by` INT NULL AFTER `is_deleted`, ADD COLUMN `modified_by` INT NULL AFTER `created_by`, CHANGE `created_at` `modified_on` INT(11) NOT NULL, CHANGE `updated_at` `created_on` INT(11) NOT NULL; ")->execute();
    
        $this->db->createCommand("INSERT INTO `role` (`id`, `name`) VALUES ('1', 'admin');")->execute();
        
        $this->db->createCommand("CREATE TABLE `cms`( `id` INT NOT NULL AUTO_INCREMENT, `guid` VARCHAR(36), `type` VARCHAR(20) NOT NULL, `name` VARCHAR(255), `display_order` TINYINT, `is_active` TINYINT(2) DEFAULT 1, `is_deleted` TINYINT(2) DEFAULT 0, `modified_by` INT, `created_by` INT, `modified_on` INT, `created_on` INT, PRIMARY KEY (`id`), UNIQUE INDEX `cms_guid` (`guid`), CONSTRAINT `cms_created_by` FOREIGN KEY (`created_by`) REFERENCES `user`(`id`) ON UPDATE NO ACTION ON DELETE SET NULL, CONSTRAINT `cms_modified_by` FOREIGN KEY (`modified_by`) REFERENCES `user`(`id`) ON UPDATE NO ACTION ON DELETE SET NULL ); ")->execute();
        
        $this->db->createCommand("ALTER TABLE `user` ADD COLUMN `guid` VARCHAR(36) NULL AFTER `id`, ADD COLUMN `firstname` VARCHAR(255) NOT NULL AFTER `password_reset_token`, ADD COLUMN `lastname` VARCHAR(255) NULL AFTER `firstname`, ADD COLUMN `last_login` INT NULL AFTER `is_deleted`, ADD UNIQUE INDEX `user_guid` (`guid`); ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180504_111842_new_role_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180504_111842_new_role_table cannot be reverted.\n";

        return false;
    }
    */
}
