<?php

use yii\db\Migration;

/**
 * Class m200501_095724_alter_ondemand_award_tbl
 */
class m200501_095724_alter_ondemand_award_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `ondemand_award`   
                                    ADD COLUMN `guid` VARCHAR(36) NULL AFTER `id`;
                                  ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m200501_095724_alter_ondemand_award_tbl cannot be reverted.\n";

        return false;
    }
    */
}
