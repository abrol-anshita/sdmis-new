<?php

use yii\db\Migration;

/**
 * Class m180529_063000_alter_message_template_table
 */
class m180529_063000_alter_message_template_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `message_template`   
  CHANGE `is_deleted` `is_deleted` TINYINT(1) DEFAULT 0  NULL;
")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180529_063000_alter_message_template_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180529_063000_alter_message_template_table cannot be reverted.\n";

        return false;
    }
    */
}
