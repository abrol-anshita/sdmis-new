<?php

use yii\db\Migration;

/**
 * Class m180628_114555_alter_student_tbl
 */
class m180628_114555_alter_student_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `student`   
            CHANGE `exam_center_district` `exam_center_district` INT NULL,
            CHANGE `study_center_district` `study_center_district` INT NULL;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180628_114555_alter_student_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180628_114555_alter_student_tbl cannot be reverted.\n";

        return false;
    }
    */
}
