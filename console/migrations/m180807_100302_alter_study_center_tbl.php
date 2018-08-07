<?php

use yii\db\Migration;

/**
 * Class m180807_100302_alter_study_center_tbl
 */
class m180807_100302_alter_study_center_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `study_center`   
            ADD COLUMN `command_id` TINYINT(1) DEFAULT 0 NULL AFTER `is_army`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180807_100302_alter_study_center_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180807_100302_alter_study_center_tbl cannot be reverted.\n";

        return false;
    }
    */
}
