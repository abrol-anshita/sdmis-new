<?php

use yii\db\Migration;

/**
 * Class m181129_054905_student_activity
 */
class m181129_054905_student_activity extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("UPDATE student_activity SET application_type = 'Admission' WHERE student_eservice_id IS NULL and application_type is NULL;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m181129_054905_student_activity cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m181129_054905_student_activity cannot be reverted.\n";

        return false;
    }
    */
}
