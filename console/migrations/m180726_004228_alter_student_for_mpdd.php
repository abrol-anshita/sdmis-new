<?php

use yii\db\Migration;

/**
 * Class m180726_004228_alter_student_for_mpdd
 */
class m180726_004228_alter_student_for_mpdd extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `student` ADD `is_books_sent` TINYINT(1) NULL DEFAULT '0' AFTER `study_center_district`, ADD `publisher_download_date` DATE NULL AFTER `is_books_sent`, ADD `publishers_comments` TEXT NULL AFTER `publisher_download_date`, ADD `dispatch_date` VARCHAR(50) NULL AFTER `publishers_comments`, ADD `book_status` VARCHAR(100) NULL AFTER `dispatch_date`, ADD `post_office` VARCHAR(100) NULL AFTER `book_status`, ADD `tracking_no` VARCHAR(100) NULL AFTER `post_office`; ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180726_004228_alter_student_for_mpdd cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180726_004228_alter_student_for_mpdd cannot be reverted.\n";

        return false;
    }
    */
}
