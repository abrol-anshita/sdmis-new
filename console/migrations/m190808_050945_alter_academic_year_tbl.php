<?php

use yii\db\Migration;

/**
 * Class m190808_050945_alter_academic_year_tbl
 */
class m190808_050945_alter_academic_year_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `academic_year`   
            CHANGE `guid` `guid` VARCHAR(36) CHARSET latin1 COLLATE latin1_swedish_ci NOT NULL,
            CHANGE `is_allow_filter` `is_allow_filter` TINYINT(1) DEFAULT 0  NOT NULL,
            CHANGE `is_active` `is_active` TINYINT(1) DEFAULT 1  NOT NULL,
            CHANGE `is_deleted` `is_deleted` TINYINT(1) DEFAULT 0  NOT NULL,
            CHANGE `created_by` `created_by` INT(11) NULL,
            CHANGE `modified_by` `modified_by` INT(11) NULL;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m190808_050945_alter_academic_year_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m190808_050945_alter_academic_year_tbl cannot be reverted.\n";

        return false;
    }
    */
}
