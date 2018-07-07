<?php

use yii\db\Migration;

/**
 * Class m180622_081444_alter_student_tbl
 */
class m180622_081444_alter_student_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
//        $this->db->createCommand("ALTER TABLE `student`   
//                DROP COLUMN `last_name`, 
//                CHANGE `first_name` `name` VARCHAR(255) CHARSET latin1 COLLATE latin1_swedish_ci NULL;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180622_081444_alter_student_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180622_081444_alter_student_tbl cannot be reverted.\n";

        return false;
    }
    */
}
