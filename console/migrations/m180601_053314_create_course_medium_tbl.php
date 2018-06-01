<?php

use yii\db\Migration;

/**
 * Class m180601_053314_create_course_medium_tbl
 */
class m180601_053314_create_course_medium_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("CREATE TABLE `course_medium`(  
            `course_code` SMALLINT(10) NOT NULL,
            `medium_code` SMALLINT(10) NOT NULL,
            `is_active` TINYINT(1),
            `is_deleted` TINYINT(1),
            `created_on` INT,
            `created_by` INT,
            `modified_on` INT,
            `modified_by` INT,
            INDEX `course_medium_course_code` (`course_code`),
            INDEX `course_medium_medium_code` (`medium_code`),
            INDEX `course_medium_created_by` (`created_by`),
            INDEX `course_medium_modified_by` (`modified_by`),
            CONSTRAINT `course_medium_course_code` FOREIGN KEY (`course_code`) REFERENCES `nios`.`course`(`code`) ON UPDATE NO ACTION ON DELETE RESTRICT,
            CONSTRAINT `course_medium_medium_code` FOREIGN KEY (`medium_code`) REFERENCES `nios`.`medium`(`code`) ON UPDATE NO ACTION ON DELETE RESTRICT,
            CONSTRAINT `course_medium_created_by` FOREIGN KEY (`created_by`) REFERENCES `nios`.`user`(`id`) ON UPDATE NO ACTION ON DELETE RESTRICT,
            CONSTRAINT `course_medium_modified_by` FOREIGN KEY (`modified_by`) REFERENCES `nios`.`user`(`id`) ON UPDATE NO ACTION ON DELETE RESTRICT
          );")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180601_053314_create_course_medium_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180601_053314_create_course_medium_tbl cannot be reverted.\n";

        return false;
    }
    */
}
