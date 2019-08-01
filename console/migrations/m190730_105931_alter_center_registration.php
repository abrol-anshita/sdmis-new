<?php

use yii\db\Migration;

/**
 * Class m190730_105931_alter_center_registration
 */
class m190730_105931_alter_center_registration extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `center_registration`  ADD `other_board_name` VARCHAR(255) NULL  AFTER `affiliation_board_code`;")->execute();
        $this->db->createCommand("ALTER TABLE `center_registration`  ADD `lat` DECIMAL(10, 8) NULL  AFTER `mobile_no`,  ADD `lng` DECIMAL(11, 8) NULL  AFTER `lat`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m190730_105931_alter_center_registration cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m190730_105931_alter_center_registration cannot be reverted.\n";

        return false;
    }
    */
}
