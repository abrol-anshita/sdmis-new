<?php

use yii\db\Migration;

/**
 * Class m180514_075319_create_regional_center
 */
class m180514_075319_create_regional_center extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        /*$this->db->createCommand("CREATE TABLE `regional_centers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `guid` varchar(36) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `user_id` int(11) NOT NULL,
  `reg` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `rd_name` varchar(255) NOT NULL,
  `r_code` varchar(20) NOT NULL,
  `designation` varchar(100) NOT NULL,
  `state_id` int(11) NOT NULL,
  `district_id` int(11) NOT NULL,
  `address` varchar(2000) NOT NULL,
  `mobile` varchar(11) NOT NULL,
  `phone` varchar(12) NOT NULL,
  `fax` varchar(11) NOT NULL,
  `email` varchar(40) NOT NULL,
  `email1` varchar(40) NOT NULL,
  `email2` varchar(40) NOT NULL,
  `is_active` tinyint(1) NOT NULL,
  `created_on` INT,
  `created_by` int(11) NOT NULL,
  `modified_on` INT,
  `modified_by` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `guid_UNIQUE` (`guid`),
  UNIQUE KEY `r_code_UNIQUE` (`r_code`),
  UNIQUE KEY `reg_UNIQUE` (`reg`),
  UNIQUE KEY `user_id_UNIQUE` (`user_id`),
  KEY `regional_centers_state_id_idx` (`state_id`),
  KEY `regional_centers_district_id_idx` (`district_id`),
  KEY `regional_centers_user_id_idx` (`user_id`),
  CONSTRAINT `regional_centers_district_id` FOREIGN KEY (`district_id`) REFERENCES `districts` (`id`) ON UPDATE NO ACTION,
  CONSTRAINT `regional_centers_state_id` FOREIGN KEY (`state_id`) REFERENCES `states` (`id`) ON UPDATE NO ACTION,
  CONSTRAINT `regional_centers_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE NO ACTION
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=latin1
")->execute();
         * 
         */

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180514_075319_create_regional_center cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180514_075319_create_regional_center cannot be reverted.\n";

        return false;
    }
    */
}
