<?php

use yii\db\Migration;

/**
 * Class m190128_071939_study_center_seat
 */
class m190128_071939_study_center_seat extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
         $this->db->createCommand("ALTER TABLE `study_center_seat`   
  ADD COLUMN `is_active` TINYINT(1) NULL AFTER `academic_year_code`;
                                ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m190128_071939_study_center_seat cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m190128_071939_study_center_seat cannot be reverted.\n";

        return false;
    }
    */
}
