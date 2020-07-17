<?php

use yii\db\Migration;

/**
 * Class m200717_113505_alter_existing_student_tbl
 */
class m200717_113505_alter_existing_student_tbl extends Migration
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
        echo "m200717_113505_alter_existing_student_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m200717_113505_alter_existing_student_tbl cannot be reverted.\n";

        return false;
    }
    */
}
