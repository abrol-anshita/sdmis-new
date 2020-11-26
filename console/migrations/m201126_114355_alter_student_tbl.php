<?php

use yii\db\Migration;

/**
 * Class m201126_114355_alter_student_tbl
 */
class m201126_114355_alter_student_tbl extends Migration
{

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `student`   
            DROP COLUMN `house_number`, 
            DROP COLUMN `street`, 
            DROP COLUMN `village`, 
            DROP COLUMN `country_code`, 
            DROP COLUMN `state_code`, 
            DROP COLUMN `district_code`, 
            DROP COLUMN `std_code`, 
            DROP COLUMN `telephone`, 
            DROP COLUMN `pincode`, 
            DROP COLUMN `cros_house_number`, 
            DROP COLUMN `cros_street`, 
            DROP COLUMN `cros_village`, 
            DROP COLUMN `cros_country_code`, 
            DROP COLUMN `cros_state_code`, 
            DROP COLUMN `cros_district_code`, 
            DROP COLUMN `cros_std_code`, 
            DROP COLUMN `cros_telephone`, 
            DROP COLUMN `cros_pincode`, 
            DROP COLUMN `transaction_id`, 
            DROP COLUMN `verified_by`, 
            DROP COLUMN `rejected_by`, 
            DROP COLUMN `approved_by`, 
            DROP COLUMN `verified_on`, 
            DROP COLUMN `rejected_on`, 
            DROP COLUMN `approved_on`, 
            DROP COLUMN `test_district`, 
            DROP COLUMN `test_enrollment_no`, 
            DROP COLUMN `district`, 
            DROP INDEX `student_country_code`,
            DROP INDEX `student_state_code`,
            DROP INDEX `student_district_code`,
            DROP INDEX `student_transaction_id`,
            DROP INDEX `student_cros_country_code`,
            DROP INDEX `student_cros_state_code`,
            DROP INDEX `student_cros_district_code`,
            DROP INDEX `student_verified_by`,
            DROP INDEX `student_rejected_by`,
            DROP INDEX `student_approved_by`,
            DROP FOREIGN KEY `student_approved_by`,
            DROP FOREIGN KEY `student_country_code`,
            DROP FOREIGN KEY `student_cros_country_code`,
            DROP FOREIGN KEY `student_cros_district_code`,
            DROP FOREIGN KEY `student_cros_state_code`,
            DROP FOREIGN KEY `student_district_code`,
            DROP FOREIGN KEY `student_rejected_by`,
            DROP FOREIGN KEY `student_state_code`,
            DROP FOREIGN KEY `student_verified_by`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m201126_114355_alter_student_tbl cannot be reverted.\n";

        return false;
    }

    /*
      // Use up()/down() to run migration code without a transaction.
      public function up()
      {

      }

      public function down()
      {
      echo "m201126_114355_alter_student_tbl cannot be reverted.\n";

      return false;
      }
     */
}
