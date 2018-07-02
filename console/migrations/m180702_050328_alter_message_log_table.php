<?php

use yii\db\Migration;

/**
 * Class m180702_050328_alter_message_log_table
 */
class m180702_050328_alter_message_log_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `message_template`   
  DROP COLUMN `code`, 
  ADD COLUMN `id` INT NOT NULL AUTO_INCREMENT FIRST, 
  DROP PRIMARY KEY,
  ADD PRIMARY KEY (`id`);
")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180702_050328_alter_message_log_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180702_050328_alter_message_log_table cannot be reverted.\n";

        return false;
    }
    */
}
