<?php

use yii\db\Migration;

/**
 * Class m191128_041559_alter_student_tbl
 */
class m191128_041559_alter_student_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `user`   
            ADD COLUMN `student_count` SMALLINT(4) NULL AFTER `student_capacity`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m191128_041559_alter_student_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m191128_041559_alter_student_tbl cannot be reverted.\n";

        return false;
    }
    */
}
