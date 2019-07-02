<?php

use yii\db\Migration;

/**
 * Class m190627_063825_alter_center_registration
 */
class m190627_063825_alter_center_registration extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `center_registration`  ADD `application_no` VARCHAR(11) NULL  AFTER `password_reset_token`; ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m190627_063825_alter_center_registration cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m190627_063825_alter_center_registration cannot be reverted.\n";

        return false;
    }
    */
}
