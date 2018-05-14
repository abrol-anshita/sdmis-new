<?php

use yii\db\Migration;

/**
 * Class m180513_101717_alter_new_regional_center_table
 */
class m180513_101717_alter_new_regional_center_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("CREATE TABLE `regional_center`( `id` INT NOT NULL AUTO_INCREMENT, `guid` VARCHAR(36) NOT NULL, `user_id` INT, `name` VARCHAR(255), `address` TEXT, `mobile` VARCHAR(11), `phone` VARCHAR(12), `fax` VARCHAR(11), `is_active` TINYINT, `created_by` INT, `modified_by` INT, `modified_on` INT, `created_on` INT, PRIMARY KEY (`id`), UNIQUE INDEX `regional_center_guid` (`guid`), CONSTRAINT `regional_center_created_by` FOREIGN KEY (`created_by`) REFERENCES `user`(`id`) ON UPDATE NO ACTION ON DELETE SET NULL, CONSTRAINT `regional_center_modified_by` FOREIGN KEY (`modified_by`) REFERENCES `user`(`id`) ON UPDATE NO ACTION ON DELETE SET NULL ); ")->execute();
        
        $this->db->createCommand("ALTER TABLE `user` CHANGE `modified_on` `modified_on` INT(11) NULL, CHANGE `created_on` `created_on` INT(11) NULL; ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180513_101717_alter_new_regional_center_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180513_101717_alter_new_regional_center_table cannot be reverted.\n";

        return false;
    }
    */
}
