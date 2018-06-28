<?php

use yii\db\Migration;

/**
 * Class m180628_054508_create_student_fee_detail_tbl
 */
class m180628_054508_create_student_fee_detail_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("CREATE TABLE `student_fee_detail`(  
            `student_fees_id` INT,
            `component_type` VARCHAR(255),
            `component_amount` DECIMAL(10,2),
            `created_on` INT,
            `modified_on` INT,
            INDEX `student_fee_detail_student_fees_id` (`student_fees_id`),
            CONSTRAINT `student_fee_detail_student_fees_id` FOREIGN KEY (`student_fees_id`) REFERENCES `student_fees`(`id`) ON UPDATE NO ACTION ON DELETE RESTRICT
          ) ENGINE=INNODB;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180628_054508_create_student_fee_detail_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180628_054508_create_student_fee_detail_tbl cannot be reverted.\n";

        return false;
    }
    */
}
