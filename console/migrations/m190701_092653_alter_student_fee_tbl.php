<?php

use yii\db\Migration;

/**
 * Class m190701_092653_alter_student_fee_tbl
 */
class m190701_092653_alter_student_fee_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `student_fee`   
            ADD COLUMN `academic_year_code` SMALLINT(4) NULL AFTER `id`,
            ADD COLUMN `account_head` INT(6) NULL AFTER `academic_year_code`,
            ADD COLUMN `account_sub_head` INT(6) NULL AFTER `account_head`,
            ADD CONSTRAINT `student_fee_academic_year_code` FOREIGN KEY (`academic_year_code`) REFERENCES `academic_year`(`code`) ON UPDATE NO ACTION,
            ADD CONSTRAINT `student_fee_account_head` FOREIGN KEY (`account_head`) REFERENCES `account_head`(`code`),
            ADD CONSTRAINT `student_fee_account_sub_head` FOREIGN KEY (`account_sub_head`) REFERENCES `account_head`(`code`);")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m190701_092653_alter_student_fee_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m190701_092653_alter_student_fee_tbl cannot be reverted.\n";

        return false;
    }
    */
}
