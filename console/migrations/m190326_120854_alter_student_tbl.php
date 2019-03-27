<?php

use yii\db\Migration;

/**
 * Class m190326_120854_alter_student_tbl
 */
class m190326_120854_alter_student_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        Yii::$app->db->createCommand("Alter table `student`   
            add column `trade_id` int(11) NULL after `course_code`
          ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m190326_120854_alter_student_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m190326_120854_alter_student_tbl cannot be reverted.\n";

        return false;
    }
    */
}
