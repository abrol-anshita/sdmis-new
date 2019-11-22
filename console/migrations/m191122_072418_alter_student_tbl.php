<?php

use yii\db\Migration;

/**
 * Class m191122_072418_alter_student_tbl
 */
class m191122_072418_alter_student_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        Yii::$app->db->createCommand("ALTER TABLE `student`   
            CHANGE `x_passing_year` `x_passing_year` SMALLINT(4) NULL,
            ADD COLUMN `x_passing_month` SMALLINT(2) NULL AFTER `x_passing_year`,
            ADD CONSTRAINT `student_x_passing_month` FOREIGN KEY (`x_passing_month`) REFERENCES `block`(`code`);")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m191122_072418_alter_student_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m191122_072418_alter_student_tbl cannot be reverted.\n";

        return false;
    }
    */
}
