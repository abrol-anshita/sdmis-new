<?php

use yii\db\Migration;

/**
 * Class m210713_070441_bulk_transaction_created_updated_by
 */
class m210713_070441_bulk_transaction_created_updated_by extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `bulk_transaction_detail` CHANGE `study_centre_id` `study_centre_id` INT(11) NULL DEFAULT NULL;
        ALTER TABLE `bulk_transaction` ADD `created_by` INT(11) NULL DEFAULT NULL AFTER `modified_on`, ADD `modified_by` INT(11) NULL DEFAULT NULL AFTER `created_by`;
        ALTER TABLE `bulk_transaction` ADD CONSTRAINT `fk_bt_created_by` FOREIGN KEY (`created_by`) REFERENCES `user` (`id`);
        ALTER TABLE `bulk_transaction` ADD CONSTRAINT `fk_bt_modified_by` FOREIGN KEY (`modified_by`) REFERENCES `user` (`id`);
        ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m210713_070441_bulk_transaction_created_updated_by cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m210713_070441_bulk_transaction_created_updated_by cannot be reverted.\n";

        return false;
    }
    */
}
