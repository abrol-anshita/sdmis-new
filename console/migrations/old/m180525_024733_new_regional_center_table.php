<?php

use yii\db\Migration;

/**
 * Class m180525_024733_new_regional_center_table
 */
class m180525_024733_new_regional_center_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("CREATE TABLE `regional`( `code` INT NOT NULL, `guid` VARCHAR(40), `user_id` INT NOT NULL, `country_code` INT, `state_code` INT, `district_code` INT, `designation` VARCHAR(100), `address` VARCHAR(500), `mobile_no` VARCHAR(11), `phone_no` VARCHAR(12), `fax_no` VARCHAR(11), `email` VARCHAR(50), `alternet_email` VARCHAR(50), `is_active` TINYINT, `modified_by` INT, `created_by` INT, `modified_on` INT, `created_on` INT, PRIMARY KEY (`code`) ); ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180525_024733_new_regional_center_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180525_024733_new_regional_center_table cannot be reverted.\n";

        return false;
    }
    */
}
