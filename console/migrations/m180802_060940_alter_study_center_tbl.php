<?php

use yii\db\Migration;

/**
 * Class m180802_060940_alter_study_center_tbl
 */
class m180802_060940_alter_study_center_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `study_center`   
            ADD COLUMN `is_disabled` TINYINT(1) DEFAULT 0 NULL AFTER `town_name`,
            ADD COLUMN `is_army` TINYINT(1) DEFAULT 0 NULL AFTER `is_disabled`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180802_060940_alter_study_center_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180802_060940_alter_study_center_tbl cannot be reverted.\n";

        return false;
    }
    */
}
