<?php

use yii\db\Migration;

/**
 * Class m190722_063819_alter_student_fee_tbl
 */
class m190722_063819_alter_student_fee_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `account_head`   
            CHANGE `code` `code` INT(6) NOT NULL,
            ADD  UNIQUE INDEX `accoun_head_code_parent_code` (`code`, `parent_code`);")
            ->execute();
        
        $this->db->createCommand("ALTER TABLE `student_fee`  
            DROP FOREIGN KEY `student_fee_academic_year_code`,
            DROP FOREIGN KEY `student_fee_account_head`,
            DROP FOREIGN KEY `student_fee_account_sub_head`,
            DROP FOREIGN KEY `student_fees_stream_code`;
            ")
            ->execute();
        
        $this->db->createCommand("ALTER TABLE `student_fee`   
            CHANGE `academic_year_code` `academic_year_code` SMALLINT(4) NOT NULL,
            CHANGE `account_head` `account_head` INT(6) NOT NULL,
            CHANGE `account_sub_head` `account_sub_head` INT(6) NOT NULL,
            CHANGE `stream_code` `stream_code` TINYINT(1) NOT NULL,
            CHANGE `module` `module` ENUM('E_SERVICES','REGISTRATION','SHORT_FEE','RE_APPEAR','ONDEMAND_BOOK','EXAM_FEE','RECHECK_FEE','TMA_FEE') CHARSET latin1 COLLATE latin1_swedish_ci NOT NULL,
            CHANGE `status` `status` TINYINT(4) DEFAULT 0  NOT NULL,
            ADD CONSTRAINT `student_fee_academic_year_code` FOREIGN KEY (`academic_year_code`) REFERENCES `academic_year`(`code`) ON UPDATE NO ACTION,
            ADD CONSTRAINT `student_fee_account_head` FOREIGN KEY (`account_head`, `account_sub_head`) REFERENCES `account_head`(`parent_code`, `code`),
            ADD CONSTRAINT `student_fees_stream_code` FOREIGN KEY (`stream_code`) REFERENCES `stream`(`code`) ON UPDATE NO ACTION;")
            ->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m190722_063819_alter_student_fee_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m190722_063819_alter_student_fee_tbl cannot be reverted.\n";

        return false;
    }
    */
}
