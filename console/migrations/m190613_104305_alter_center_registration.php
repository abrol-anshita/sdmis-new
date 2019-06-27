<?php

use yii\db\Migration;

/**
 * Class m190613_104305_alter_center_registration
 */
class m190613_104305_alter_center_registration extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `center_registration`  ADD `pay_status` TINYINT(2) NULL DEFAULT '0'  AFTER `is_mobile_verified`; ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m190613_104305_alter_center_registration cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m190613_104305_alter_center_registration cannot be reverted.\n";

        return false;
    }
    */
}
