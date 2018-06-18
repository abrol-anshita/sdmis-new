<?php

use yii\db\Migration;

/**
 * Class m180618_111150_alter_student_tbl
 */
class m180618_111150_alter_student_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `student`   
            ADD COLUMN `exam_center` SMALLINT NULL AFTER `is_mobile_verified`,
            ADD COLUMN `exam_center_country` SMALLINT NULL AFTER `exam_center`,
            ADD COLUMN `exam_center_state` SMALLINT NULL AFTER `exam_center_country`,
            ADD COLUMN `exam_center_district` SMALLINT NULL AFTER `exam_center_state`,
            ADD COLUMN `study_center_country` SMALLINT NULL AFTER `exam_center_district`,
            ADD COLUMN `study_center_state` SMALLINT NULL AFTER `study_center_country`,
            ADD COLUMN `study_center_district` SMALLINT NULL AFTER `study_center_state`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180618_111150_alter_student_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180618_111150_alter_student_tbl cannot be reverted.\n";

        return false;
    }
    */
}
