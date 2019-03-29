<?php

use yii\db\Migration;

/**
 * Class m190326_121101_alter_subject_tbl
 */
class m190326_121101_alter_subject_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        Yii::$app->db->createCommand("ALTER TABLE `subject`   
            ADD COLUMN `trade_id` INT(11) NULL AFTER `course_code`,
            ADD COLUMN `is_iti_toc` TINYINT(1) NULL AFTER `tma_min_marks`,
            ADD CONSTRAINT `subject_trade_id` FOREIGN KEY (`trade_id`) REFERENCES `vocational_trade`(`id`) ON UPDATE NO ACTION;")
        ->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m190326_121101_alter_subject_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m190326_121101_alter_subject_tbl cannot be reverted.\n";

        return false;
    }
    */
}
