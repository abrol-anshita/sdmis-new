<?php

use yii\db\Migration;

/**
 * Class m191021_063940_alter_board_tbl
 */
class m191021_063940_alter_board_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `board`   
            CHANGE `guid` `guid` VARCHAR(36) CHARSET latin1 COLLATE latin1_swedish_ci NOT NULL,
            CHANGE `is_filter` `is_filter` TINYINT(1) DEFAULT 0  NOT NULL,
            CHANGE `toc_min_year_limit` `toc_min_year_limit` INT(2) NOT NULL,
            CHANGE `toc_max_year_limit` `toc_max_year_limit` INT(2) NOT NULL,
            CHANGE `toc_subjects_limit` `toc_subjects_limit` INT(2) NOT NULL,
            CHANGE `is_active` `is_active` TINYINT(1) DEFAULT 1  NOT NULL,
            CHANGE `is_deleted` `is_deleted` TINYINT(1) DEFAULT 0  NOT NULL,
            CHANGE `created_by` `created_by` INT(11) NULL,
            CHANGE `modified_by` `modified_by` INT(11) NULL,
            ADD  UNIQUE INDEX `board_name` (`name`);")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m191021_063940_alter_board_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m191021_063940_alter_board_tbl cannot be reverted.\n";

        return false;
    }
    */
}
