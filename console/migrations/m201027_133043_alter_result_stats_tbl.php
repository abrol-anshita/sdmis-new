<?php

use yii\db\Migration;

/**
 * Class m201027_133043_alter_result_stats_tbl
 */
class m201027_133043_alter_result_stats_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `result_stats`   
            ADD COLUMN `result_type` TINYINT(1) NULL AFTER `guid`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m201027_133043_alter_result_stats_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m201027_133043_alter_result_stats_tbl cannot be reverted.\n";

        return false;
    }
    */
}
