<?php

use yii\db\Migration;

/**
 * Class m191021_064345_alter_course_group_tbl
 */
class m191021_064345_alter_course_group_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `course_group`   
            CHANGE `guid` `guid` VARCHAR(36) CHARSET latin1 COLLATE latin1_swedish_ci NOT NULL,
            CHANGE `is_active` `is_active` TINYINT(1) DEFAULT 1  NOT NULL,
            CHANGE `is_deleted` `is_deleted` TINYINT(1) DEFAULT 0  NOT NULL,
            CHANGE `created_by` `created_by` INT(11) NULL, 
            DROP INDEX `modified_on_UNIQUE`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m191021_064345_alter_course_group_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m191021_064345_alter_course_group_tbl cannot be reverted.\n";

        return false;
    }
    */
}
