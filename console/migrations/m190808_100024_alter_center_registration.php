<?php

use yii\db\Migration;

/**
 * Class m190808_100024_alter_center_registration
 */
class m190808_100024_alter_center_registration extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `center_registration`  ADD `form_step` TINYINT(1) NULL  AFTER `pay_status`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m190808_100024_alter_center_registration cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m190808_100024_alter_center_registration cannot be reverted.\n";

        return false;
    }
    */
}
