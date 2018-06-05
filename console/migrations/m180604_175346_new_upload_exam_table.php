<?php

use yii\db\Migration;

/**
 * Class m180604_175346_new_upload_exam_table
 */
class m180604_175346_new_upload_exam_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("CREATE TABLE `upload_exam`( `id` INT NOT NULL AUTO_INCREMENT, `guid` VARCHAR(36), `course_code` INT, `subject_code` INT, `filename` VARCHAR(255), `date` DATETIME, `file_content` BLOB, `is_verified` TINYINT(1) DEFAULT 0, `created_by` INT, `created_on` INT, PRIMARY KEY (`id`), UNIQUE INDEX `upload_exam_guid` (`guid`) ); ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180604_175346_new_upload_exam_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180604_175346_new_upload_exam_table cannot be reverted.\n";

        return false;
    }
    */
}
