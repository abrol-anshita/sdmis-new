<?php

use yii\db\Migration;

/**
 * Class m190603_063543_alter_study_center
 */
class m190603_063543_alter_study_center extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `center_registration` DROP `mobile_residance`; ")->execute();
        $this->db->createCommand("ALTER TABLE `center_registration` CHANGE `mobile_office` `mobile_no` BIGINT(10) NULL DEFAULT NULL; ")->execute();
        $this->db->createCommand("ALTER TABLE `center_registration` CHANGE `center_type` `center_type` ENUM('Study_center','Exam_center') CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL; ")->execute();
        $this->db->createCommand("ALTER TABLE `center_registration`  ADD `principal_name` VARCHAR(100) NULL  AFTER `command_id`,  ADD `viceprincipal_name` VARCHAR(100) NULL  AFTER `principal_name`,  ADD `coordinator_name` VARCHAR(100) NULL  AFTER `viceprincipal_name`,  ADD `pgt_tch` SMALLINT(4) NOT NULL DEFAULT '0'  AFTER `coordinator_name`,  ADD `tgt_tch` SMALLINT(4) NOT NULL DEFAULT '0'  AFTER `pgt_tch`; ")->execute();
        $this->db->createCommand("ALTER TABLE `center_registration`  ADD `school_level` SMALLINT(2) NULL  AFTER `command_id`; ")->execute();
        $this->db->createCommand("ALTER TABLE `center_registration`  ADD `computers` SMALLINT(4) NOT NULL DEFAULT '0'  AFTER `hall`; ")->execute();
        $this->db->createCommand("ALTER TABLE `center_registration`  ADD `certificate_enclosed` VARCHAR(20) NULL  AFTER `affiliation_period`; ")->execute();
        $this->db->createCommand("ALTER TABLE `center_registration` CHANGE `command_id` `command_id` TINYINT(1) NULL COMMENT 'if special_category is NEPIA'; ")->execute();
        $this->db->createCommand("ALTER TABLE `center_registration_document` CHANGE `modified_date` `modified_on` INT(11) NULL DEFAULT NULL; ")->execute();
        $this->db->createCommand("ALTER TABLE `center_registration_course_trade_medium` CHANGE `trade_id` `trade_id` INT(11) NULL DEFAULT NULL; ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m190603_063543_alter_study_center cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m190603_063543_alter_study_center cannot be reverted.\n";

        return false;
    }
    */
}
