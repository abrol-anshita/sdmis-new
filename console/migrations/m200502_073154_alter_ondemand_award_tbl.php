<?php

use yii\db\Migration;

/**
 * Class m200502_073154_alter_ondemand_award_tbl
 */
class m200502_073154_alter_ondemand_award_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `nios_v5_local`.`ondemand_award`   
                                ADD COLUMN `practical_marks` FLOAT(5,2) NULL AFTER `marks`;
                              ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m200502_073154_alter_ondemand_award_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m200502_073154_alter_ondemand_award_tbl cannot be reverted.\n";

        return false;
    }
    */
}
