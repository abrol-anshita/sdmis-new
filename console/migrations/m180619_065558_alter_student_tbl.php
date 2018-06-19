<?php

use yii\db\Migration;

/**
 * Class m180619_065558_alter_student_tbl
 */
class m180619_065558_alter_student_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `student`   
            ADD COLUMN `form_step` TINYINT(1) NULL AFTER `study_center_district`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180619_065558_alter_student_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180619_065558_alter_student_tbl cannot be reverted.\n";

        return false;
    }
    */
}
