<?php

use yii\db\Migration;

/**
 * Class m180627_120424_alter_upload_exam_tbl
 */
class m180627_120424_alter_upload_exam_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `upload_exam`   
            ADD COLUMN `is_active` TINYINT(1) DEFAULT 1 NULL AFTER `is_verified`,
            ADD COLUMN `is_deleted` TINYINT(1) DEFAULT 0 NULL AFTER `is_active`,
            ADD COLUMN `modified_on` INT NULL AFTER `created_on`,
            ADD COLUMN `modified_by` INT NULL AFTER `modified_on`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180627_120424_alter_upload_exam_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180627_120424_alter_upload_exam_tbl cannot be reverted.\n";

        return false;
    }
    */
}
