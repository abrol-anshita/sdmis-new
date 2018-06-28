<?php

use yii\db\Migration;

/**
 * Class m180628_053928_create_student_fees_tbl
 */
class m180628_053928_create_student_fees_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("CREATE TABLE `student_fees`(  
            `id` INT NOT NULL AUTO_INCREMENT,
            `student_id` INT,
            `stream_code` TINYINT(1),
            `module` ENUM('REGISTRATION','E_SERVICES'),
            `total_fee` DECIMAL(10,2),
            `status` TINYINT(0),
            `created_on` INT,
            `cteated_by` INT,
            `modified_on` INT,
            `modified_by` INT,
            PRIMARY KEY (`id`),
            INDEX `student_fees_student_id` (`student_id`),
            INDEX `student_fees_stream_code` (`stream_code`),
            CONSTRAINT `student_fees_student_id` FOREIGN KEY (`student_id`) REFERENCES `student`(`id`) ON UPDATE NO ACTION ON DELETE RESTRICT,
            CONSTRAINT `student_fees_created_by` FOREIGN KEY (`cteated_by`) REFERENCES `student`(`id`) ON UPDATE NO ACTION ON DELETE RESTRICT,
            CONSTRAINT `student_fees_modified_by` FOREIGN KEY (`modified_by`) REFERENCES `student`(`id`) ON UPDATE NO ACTION ON DELETE RESTRICT,
            CONSTRAINT `student_fees_stream_code` FOREIGN KEY (`stream_code`) REFERENCES `stream`(`code`) ON UPDATE NO ACTION ON DELETE RESTRICT
          );")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180628_053928_create_student_fees_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180628_053928_create_student_fees_tbl cannot be reverted.\n";

        return false;
    }
    */
}
