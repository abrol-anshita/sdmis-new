<?php

use yii\db\Migration;

/**
 * Class m180613_193318_download_paper_log_table
 */
class m180613_193318_download_paper_log_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("CREATE TABLE `download_examination_paper`( `id` INT NOT NULL AUTO_INCREMENT, `examination_paper_id` INT, `user_id` INT, `ipaddress` VARCHAR(255), `datetime` DATETIME, `useragent` VARCHAR(255), `origin` VARCHAR(255), `created_on` INT, PRIMARY KEY (`id`), CONSTRAINT `download_examination_paper_id` FOREIGN KEY (`examination_paper_id`) REFERENCES `examination_paper`(`id`) ON UPDATE NO ACTION ON DELETE CASCADE, FOREIGN KEY (`user_id`) REFERENCES `user`(`id`) ON UPDATE NO ACTION ON DELETE CASCADE ); ")->execute();
    
        $this->db->createCommand("ALTER TABLE `regional` ADD COLUMN `name` VARCHAR(255) NULL AFTER `user_id`; ")->execute();
        
        $this->db->createCommand("ALTER TABLE `district` DROP COLUMN `regional_center_code`, DROP COLUMN `region_code`, DROP INDEX `district_regional_center_code`;  ")->execute();
        
        $this->db->createCommand("ALTER TABLE `regional` CHANGE `country_code` `country_code` SMALLINT(11) NULL, CHANGE `state_code` `state_code` MEDIUMINT(11) NULL, ADD UNIQUE INDEX `guid` (`guid`), ADD CONSTRAINT `regional_user_id` FOREIGN KEY (`user_id`) REFERENCES `user`(`id`) ON UPDATE NO ACTION ON DELETE RESTRICT, ADD CONSTRAINT `regional_country_code` FOREIGN KEY (`country_code`) REFERENCES `country`(`code`) ON UPDATE NO ACTION ON DELETE RESTRICT, ADD CONSTRAINT `regional_state_code` FOREIGN KEY (`state_code`) REFERENCES `state`(`code`) ON UPDATE NO ACTION ON DELETE RESTRICT, ADD CONSTRAINT `regional_district_code` FOREIGN KEY (`district_code`) REFERENCES `district`(`code`) ON UPDATE NO ACTION ON DELETE RESTRICT, ADD CONSTRAINT `regional_modified_by` FOREIGN KEY (`modified_by`) REFERENCES `user`(`id`) ON UPDATE NO ACTION ON DELETE RESTRICT, ADD CONSTRAINT `regional_created_by` FOREIGN KEY (`created_by`) REFERENCES `user`(`id`) ON UPDATE NO ACTION ON DELETE RESTRICT; ")->execute();
        $this->db->createCommand("ALTER TABLE `regional` CHANGE `user_id` `user_id` INT(11) NULL; ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180613_193318_download_paper_log_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180613_193318_download_paper_log_table cannot be reverted.\n";

        return false;
    }
    */
}
