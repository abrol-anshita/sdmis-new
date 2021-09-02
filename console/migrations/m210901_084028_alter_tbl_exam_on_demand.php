<?php

use yii\db\Migration;

/**
 * Class m210901_084028_alter_tbl_exam_on_demand
 */
class m210901_084028_alter_tbl_exam_on_demand extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `sdmis`.`exam_on_demand`   
        ADD COLUMN `practical_centre_code` INT(11) NULL AFTER `unfair_type`,
        ADD COLUMN `practical_date` DATE NULL AFTER `practical_centre_code`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m210901_084028_alter_tbl_exam_on_demand cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m210901_084028_alter_tbl_exam_on_demand cannot be reverted.\n";

        return false;
    }
    */
}
