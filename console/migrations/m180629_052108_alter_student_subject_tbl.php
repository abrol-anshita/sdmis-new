<?php

use yii\db\Migration;

/**
 * Class m180629_052108_alter_student_subject_tbl
 */
class m180629_052108_alter_student_subject_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `student_previous_subject`   
            CHANGE `is_transfer_of_credit` `is_transfer_of_credit` TINYINT(1) DEFAULT 0 NULL;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180629_052108_alter_student_subject_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180629_052108_alter_student_subject_tbl cannot be reverted.\n";

        return false;
    }
    */
}
