<?php

use yii\db\Migration;

/**
 * Class m180508_074318_new_list_type_table
 */
class m180508_074318_new_list_type_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("CREATE TABLE `list_type`( `id` INT NOT NULL AUTO_INCREMENT, `guid` VARCHAR(36), `type` VARCHAR(20) NOT NULL, `name` VARCHAR(255), `display_order` TINYINT, `is_active` TINYINT(2) DEFAULT 1, `is_deleted` TINYINT(2) DEFAULT 0, `modified_by` INT, `created_by` INT, `modified_on` INT, `created_on` INT, PRIMARY KEY (`id`), UNIQUE INDEX `list_type_guid` (`guid`), CONSTRAINT `list_type_created_by` FOREIGN KEY (`created_by`) REFERENCES `user`(`id`) ON UPDATE NO ACTION ON DELETE SET NULL, CONSTRAINT `list_type_modified_by` FOREIGN KEY (`modified_by`) REFERENCES `user`(`id`) ON UPDATE NO ACTION ON DELETE SET NULL );")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180508_074318_new_list_type_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180508_074318_new_list_type_table cannot be reverted.\n";

        return false;
    }
    */
}
