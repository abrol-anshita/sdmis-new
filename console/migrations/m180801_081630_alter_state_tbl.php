<?php

use yii\db\Migration;

/**
 * Class m180801_081630_alter_state_tbl
 */
class m180801_081630_alter_state_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `state`   
        ADD COLUMN `is_permanent` TINYINT(1) DEFAULT 1 NULL AFTER `is_study_center_state`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180801_081630_alter_state_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180801_081630_alter_state_tbl cannot be reverted.\n";

        return false;
    }
    */
}
