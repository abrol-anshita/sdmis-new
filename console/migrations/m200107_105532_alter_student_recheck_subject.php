<?php

use yii\db\Migration;

/**
 * Class m200107_105532_alter_student_recheck_subject
 */
class m200107_105532_alter_student_recheck_subject extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `student_recheck_subject`   
            ADD COLUMN `exam_date` DATE NULL AFTER `type`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m200107_105532_alter_student_recheck_subject cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m200107_105532_alter_student_recheck_subject cannot be reverted.\n";

        return false;
    }
    */
}
