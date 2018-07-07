<?php

use yii\db\Migration;

/**
 * Class m180626_185302_alter_exam_center_changes_table
 */
class m180626_185302_alter_exam_center_changes_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
//        $this->db->createCommand("ALTER TABLE `exam_on_demand` DROP COLUMN `exam_center_id`, DROP INDEX `on_demand_student_subject_exam_center_id`, DROP FOREIGN KEY `on_demand_student_subject_exam_center_id`; ")->execute();
//        $this->db->createCommand("ALTER TABLE `exam_center_calendar` DROP COLUMN `exam_center_id`, DROP INDEX `exam_center_calendar_center_id`, DROP FOREIGN KEY `exam_center_calendar_center_id`; ")->execute();
//        $this->db->createCommand("ALTER TABLE `user_connection` DROP COLUMN `exam_center_id`, DROP INDEX `user_connection_exam_center_id`, DROP FOREIGN KEY `user_connection_exam_center_id`; ")->execute();
//        $this->db->createCommand("ALTER TABLE `exam_center` DROP COLUMN `id`, CHANGE `exam_center_code` `code` INT NOT NULL FIRST, DROP PRIMARY KEY, ADD PRIMARY KEY (`code`); ")->execute();
//        $this->db->createCommand("ALTER TABLE `exam_center_calendar` ADD COLUMN `exam_center_code` INT NULL FIRST, ADD CONSTRAINT `exam_center_calendar_exam_center_code` FOREIGN KEY (`exam_center_code`) REFERENCES `exam_center`(`code`) ON UPDATE NO ACTION ON DELETE RESTRICT; ")->execute();
//        $this->db->createCommand("ALTER TABLE `exam_on_demand` ADD COLUMN `exam_center_code` INT NULL FIRST, ADD CONSTRAINT `exam_on_demand_exam_center_code` FOREIGN KEY (`exam_center_code`) REFERENCES `exam_center`(`code`) ON UPDATE NO ACTION ON DELETE RESTRICT; ")->execute();
//        $this->db->createCommand("ALTER TABLE `user_connection` ADD COLUMN `exam_center_code` INT NULL AFTER `regional_code`, ADD CONSTRAINT `user_connection_exam_center_code` FOREIGN KEY (`exam_center_code`) REFERENCES `exam_center`(`code`) ON UPDATE NO ACTION ON DELETE CASCADE; ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180626_185302_alter_exam_center_changes_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180626_185302_alter_exam_center_changes_table cannot be reverted.\n";

        return false;
    }
    */
}
