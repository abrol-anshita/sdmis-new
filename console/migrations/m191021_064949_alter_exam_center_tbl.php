<?php

use yii\db\Migration;

/**
 * Class m191021_064949_alter_exam_center_tbl
 */
class m191021_064949_alter_exam_center_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `exam_center`   
            CHANGE `guid` `guid` VARCHAR(36) CHARSET latin1 COLLATE latin1_swedish_ci NOT NULL,
            CHANGE `name` `name` VARCHAR(255) CHARSET latin1 COLLATE latin1_swedish_ci NOT NULL,
            CHANGE `address` `address` TEXT CHARSET latin1 COLLATE latin1_swedish_ci NOT NULL,
            CHANGE `is_active` `is_active` TINYINT(1) DEFAULT 1  NOT NULL,
            CHANGE `is_deleted` `is_deleted` TINYINT(1) DEFAULT 0  NOT NULL,
            CHANGE `created_by` `created_by` INT(11) NULL;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m191021_064949_alter_exam_center_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m191021_064949_alter_exam_center_tbl cannot be reverted.\n";

        return false;
    }
    */
}
