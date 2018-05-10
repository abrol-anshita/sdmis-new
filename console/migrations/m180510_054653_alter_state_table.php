<?php

use yii\db\Migration;

/**
 * Class m180510_054653_alter_state_table
 */
class m180510_054653_alter_state_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `state`   
  CHANGE `shortcode` `shortcode` VARCHAR(2) CHARSET latin1 COLLATE latin1_swedish_ci NOT NULL;
")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180510_054653_alter_state_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180510_054653_alter_state_table cannot be reverted.\n";

        return false;
    }
    */
}
