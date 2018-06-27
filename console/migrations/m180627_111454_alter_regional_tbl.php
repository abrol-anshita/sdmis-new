<?php

use yii\db\Migration;

/**
 * Class m180627_111454_alter_regional_tbl
 */
class m180627_111454_alter_regional_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `regional`   
            CHANGE `is_active` `is_active` TINYINT(1) NULL,
            ADD COLUMN `is_deleted` TINYINT(1) NULL AFTER `is_active`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180627_111454_alter_regional_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180627_111454_alter_regional_tbl cannot be reverted.\n";

        return false;
    }
    */
}
