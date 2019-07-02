<?php

use yii\db\Migration;

/**
 * Class m190201_052124_alter_student_tbl
 */
class m190201_052124_alter_student_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        Yii::$app->db->createCommand("ALTER TABLE  `student`   
            ADD COLUMN `parent_child_id` INT(11) NULL AFTER `is_special_category`,
            ADD COLUMN `alternate_email` VARCHAR(255) NULL AFTER `parent_child_id`,
            ADD COLUMN `alternate_mobile` BIGINT(10) NULL AFTER `alternate_email`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m190201_052124_alter_student_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m190201_052124_alter_student_tbl cannot be reverted.\n";

        return false;
    }
    */
}
