<?php

use yii\db\Migration;

/**
 * Class m181129_051847_alter_student_activity_table
 */
class m181129_051847_alter_student_activity_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("UPDATE student_activity SET application_type = 'Admission' WHERE student_eservice_id IS NULL;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m181129_051847_alter_student_activity_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m181129_051847_alter_student_activity_table cannot be reverted.\n";

        return false;
    }
    */
}
