<?php

use yii\db\Migration;

/**
 * Class m180512_065015_alter_subject_tbl
 */
class m180512_065015_alter_subject_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand('ALTER TABLE `subject` ADD COLUMN `on_demand` TINYINT(1) DEFAULT 0 NULL AFTER `is_practical`;')->execute();
        $this->db->createCommand('ALTER TABLE `course_group` ADD CONSTRAINT `course_group_course_id` FOREIGN KEY (`course_id`) REFERENCES `course`(`id`) ON UPDATE NO ACTION ON DELETE CASCADE;')->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180512_065015_alter_subject_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180512_065015_alter_subject_tbl cannot be reverted.\n";

        return false;
    }
    */
}
