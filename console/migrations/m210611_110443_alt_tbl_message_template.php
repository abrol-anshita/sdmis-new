<?php

use yii\db\Migration;

/**
 * Class m210611_110443_alt_tbl_message_template
 */
class m210611_110443_alt_tbl_message_template extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `nios_v5_local`.`message_template`   
        ADD COLUMN `template_id` VARCHAR(25) NULL AFTER `service`;
      ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m210611_110443_alt_tbl_message_template cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m210611_110443_alt_tbl_message_template cannot be reverted.\n";

        return false;
    }
    */
}
