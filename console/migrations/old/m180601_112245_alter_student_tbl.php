<?php

use yii\db\Migration;

/**
 * Class m180601_112245_alter_student_tbl
 */
class m180601_112245_alter_student_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `student`   
            ADD COLUMN `identity_type` VARCHAR(50) NULL AFTER `block_code`,
            ADD COLUMN `identity_no` VARCHAR(50) NULL AFTER `identity_type`,
            ADD COLUMN `existing_learner` TINYINT(1) NULL AFTER `identity_no`,
            ADD COLUMN `same_as_permanent_address` TINYINT(1) NULL AFTER `cros_pincode`,
            ADD COLUMN `guardian_name` VARCHAR(255) NULL AFTER `orphan_id`,
            ADD COLUMN `medium_code` SMALLINT(10) NULL AFTER `religion_id`,
            ADD COLUMN `part_admission` TINYINT(1) NULL AFTER `previous_qualification_id`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180601_112245_alter_student_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180601_112245_alter_student_tbl cannot be reverted.\n";

        return false;
    }
    */
}
