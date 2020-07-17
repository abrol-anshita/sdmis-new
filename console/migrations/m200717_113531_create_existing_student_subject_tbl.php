<?php

use yii\db\Migration;

/**
 * Class m200717_113531_create_existing_student_subject_tbl
 */
class m200717_113531_create_existing_student_subject_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m200717_113531_create_existing_student_subject_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m200717_113531_create_existing_student_subject_tbl cannot be reverted.\n";

        return false;
    }
    */
}
