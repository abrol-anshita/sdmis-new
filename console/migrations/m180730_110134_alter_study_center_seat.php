<?php

use yii\db\Migration;

/**
 * Class m180730_110134_alter_study_center_seat
 */
class m180730_110134_alter_study_center_seat extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `study_center_seat`   
            CHANGE `seats_available` `seats_available` INT NULL,
            CHANGE `seats_consumed` `seats_consumed` INT NULL,
            ADD COLUMN `preference1` INT NULL AFTER `seats_consumed`,
            ADD COLUMN `preference2` INT NULL AFTER `preference1`,
            ADD COLUMN `preference3` INT NULL AFTER `preference2`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180730_110134_alter_study_center_seat cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180730_110134_alter_study_center_seat cannot be reverted.\n";

        return false;
    }
    */
}
