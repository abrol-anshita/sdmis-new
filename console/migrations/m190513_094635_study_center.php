<?php

use yii\db\Migration;

/**
 * Class m190513_094635_study_center
 */
class m190513_094635_study_center extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
         $this->db->createCommand("ALTER TABLE `study_center`   
  DROP INDEX `study_center_composite_contry_state_district_study_center`,
  ADD  UNIQUE INDEX `study_center_composite_contry_state_district_study_center` (`code`, `country_code`, `state_code`, `district_code`);  ")->execute();
         
         $this->db->createCommand(" ALTER TABLE `study_center`   
DROP INDEX `unique_code`  ,
ADD  UNIQUE INDEX `unique_code` (`code`); ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m190513_094635_study_center cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m190513_094635_study_center cannot be reverted.\n";

        return false;
    }
    */
}
