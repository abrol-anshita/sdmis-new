<?php

use yii\db\Migration;

/**
 * Class m180628_072353_alter_student_fee_detail_tbl
 */
class m180628_072353_alter_student_fee_detail_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `student_fee_detail`   
            ADD COLUMN `unit_rate` FLOAT NULL AFTER `component_amount`,
            ADD COLUMN `no_of_unit` INT NULL AFTER `unit_rate`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180628_072353_alter_student_fee_detail_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180628_072353_alter_student_fee_detail_tbl cannot be reverted.\n";

        return false;
    }
    */
}
