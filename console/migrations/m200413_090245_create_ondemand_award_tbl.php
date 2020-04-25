<?php

use yii\db\Migration;

/**
 * Class m200413_090245_create_ondemand_award_tbl
 */
class m200413_090245_create_ondemand_award_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("CREATE TABLE `ondemand_award` (
            `id` INT(11) NOT NULL AUTO_INCREMENT,
            `academic_year_code` SMALLINT(6) NOT NULL,
            `block_code` SMALLINT(6) NOT NULL,
            `regional_code` INT(11) NOT NULL,
            `subject_code` SMALLINT(6) NOT NULL,
            `exam_date` DATE NOT NULL,
            `sheet_serial_no` INT(11) NOT NULL,
            `fictitious_rllno` INT(11) NOT NULL,
            `created_on` INT(11) DEFAULT NULL,
            `modified_on` INT(11) DEFAULT NULL,
            `created_by` INT(11) DEFAULT NULL,
            `modified_by` INT(11) DEFAULT NULL,
            PRIMARY KEY (`id`),
            UNIQUE KEY `on_demand_award_composite` (`academic_year_code`,`block_code`,`regional_code`,`subject_code`,`exam_date`,`sheet_serial_no`),
            KEY `ondemand_award_regional_code` (`regional_code`),
            KEY `ondemand_award_block_code` (`block_code`),
            KEY `ondemand_award_subject_id` (`subject_code`),
            KEY `ondemand_award_created_by` (`created_by`),
            KEY `ondemand_award_modified_by` (`modified_by`),
            CONSTRAINT `ondemand_award_academic_year_code` FOREIGN KEY (`academic_year_code`) REFERENCES `academic_year` (`code`) ON UPDATE NO ACTION,
            CONSTRAINT `ondemand_award_block_code` FOREIGN KEY (`block_code`) REFERENCES `block` (`code`) ON UPDATE NO ACTION,
            CONSTRAINT `ondemand_award_created_by` FOREIGN KEY (`created_by`) REFERENCES `user` (`id`) ON UPDATE NO ACTION,
            CONSTRAINT `ondemand_award_modified_by` FOREIGN KEY (`modified_by`) REFERENCES `user` (`id`) ON UPDATE NO ACTION,
            CONSTRAINT `ondemand_award_regional_code` FOREIGN KEY (`regional_code`) REFERENCES `regional` (`code`) ON UPDATE NO ACTION,
            CONSTRAINT `ondemand_award_subject_id` FOREIGN KEY (`subject_code`) REFERENCES `subject` (`code`) ON UPDATE NO ACTION
          ) ENGINE=INNODB DEFAULT CHARSET=latin1;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m200413_090245_create_ondemand_award_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m200413_090245_create_ondemand_award_tbl cannot be reverted.\n";

        return false;
    }
    */
}
