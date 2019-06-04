<?php

use yii\db\Migration;

/**
 * Class m190603_063543_alter_study_center
 */
class m190603_063543_alter_study_center extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE study_center ADD COLUMN (`bank_account_holder_name` VARCHAR(40) DEFAULT NULL,
            `bank_name` VARCHAR(40) DEFAULT NULL,
            `bank_account_number` VARCHAR(20) DEFAULT NULL,
            `ifsc_code` VARCHAR(11) DEFAULT NULL) ")->execute();
        
        $this->db->createCommand("ALTER TABLE `study_center` CHANGE `bank_account_holder_name` `bank_account_holder_name` VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL, CHANGE `bank_name` `bank_name` VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL, CHANGE `bank_account_number` `bank_account_number` VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL, CHANGE `ifsc_code` `ifsc_code` VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL; ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m190603_063543_alter_study_center cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m190603_063543_alter_study_center cannot be reverted.\n";

        return false;
    }
    */
}
