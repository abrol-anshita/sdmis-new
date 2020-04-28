<?php

use yii\db\Migration;

/**
 * Class m200428_032830_change_unique_in_awardentry
 */
class m200428_032830_alter_ondemand_award extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `nios_v5_local`.`ondemand_award`   
  DROP INDEX `on_demand_award_composite`,
  ADD  UNIQUE INDEX `on_demand_award_composite` (`academic_year_code`, `subject_code`, `block_code`, `regional_code`, `exam_date`, `sheet_serial_no`, `fictitious_rllno`);
")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m200428_032830_change_unique_in_awardentry cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m200428_032830_change_unique_in_awardentry cannot be reverted.\n";

        return false;
    }
    */
}
