<?php

use yii\db\Migration;

/**
 * Class m210827_123306_create_tbl_exam_centre_practical
 */
class m210827_123306_create_tbl_exam_centre_practical extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createCommand("CREATE TABLE `exam_centre_practical` (
            `code` INT(11) NOT NULL,
            `guid` VARCHAR(36) NOT NULL,
            `regional_code` INT(11) NOT NULL,
            `name` VARCHAR(255) NOT NULL,
            `address` VARCHAR(255)NOT NULL,
            `address1` VARCHAR(255) DEFAULT NULL,
            `address2` VARCHAR(255) DEFAULT NULL,
            `country_code` SMALLINT(6) NOT NULL,
            `state_code` MEDIUMINT(9) NOT NULL,
            `district_code` INT(11) NOT NULL,
            `pincode` INT(11) DEFAULT NULL,
            `is_active` TINYINT(1) NOT NULL DEFAULT '1',
            `is_deleted` TINYINT(1) NOT NULL DEFAULT '0',
            `modified_by` INT(11) DEFAULT NULL,
            `created_by` INT(11) DEFAULT NULL,
            `modified_on` INT(11) DEFAULT NULL,
            `created_on` INT(11) DEFAULT NULL,
            PRIMARY KEY (`code`),
            UNIQUE KEY `exam_centre_practical_guid` (`guid`),
            CONSTRAINT `exam_centre_practical_country_code` FOREIGN KEY (`country_code`) REFERENCES `country` (`code`) ON UPDATE NO ACTION,
            CONSTRAINT `exam_centre_practical_created_by` FOREIGN KEY (`created_by`) REFERENCES `user` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
            CONSTRAINT `exam_centre_practical_location` FOREIGN KEY (`state_code`, `district_code`) REFERENCES `district` (`state_code`, `code`),
            CONSTRAINT `exam_centre_practical_modified_by` FOREIGN KEY (`modified_by`) REFERENCES `user` (`id`) ON UPDATE NO ACTION,
            CONSTRAINT `exam_centre_practical_regional_code` FOREIGN KEY (`regional_code`) REFERENCES `regional` (`code`) ON UPDATE NO ACTION
          ) ENGINE=INNODB DEFAULT CHARSET=latin1
          ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m210827_123306_create_tbl_exam_centre_practical cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m210827_123306_create_tbl_exam_centre_practical cannot be reverted.\n";

        return false;
    }
    */
}
