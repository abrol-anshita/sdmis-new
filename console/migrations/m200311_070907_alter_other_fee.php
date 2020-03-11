<?php

use yii\db\Migration;

/**
 * Class m200311_070907_alter_other_fee
 */
class m200311_070907_alter_other_fee extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `other_fee` CHANGE `module` `module` ENUM('RENEWAL_FEES','REGISTRATION') CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL;")->execute();
        $this->db->createCommand("update other_fee set module = 'REGISTRATION' where reference_type = 2;")->execute();
        $this->db->createCommand("ALTER TABLE `center_registration`  ADD `otp_token` VARCHAR(43) NULL  AFTER `form_step`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m200311_070907_alter_other_fee cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m200311_070907_alter_other_fee cannot be reverted.\n";

        return false;
    }
    */
}
