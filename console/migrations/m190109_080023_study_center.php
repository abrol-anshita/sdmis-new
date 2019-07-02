<?php

use yii\db\Migration;

/**
 * Class m190109_080023_study_center
 */
class m190109_080023_study_center extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        // For Changing IS_SCIENCE column datatype
        $this->db->createCommand("ALTER TABLE `study_center` 
                                    CHANGE COLUMN `is_science` `is_science` VARCHAR(10) NOT NULL DEFAULT 'N';")->execute();
        
        $this->db->createCommand("UPDATE  study_center SET is_science = 1 WHERE is_science = 'Y';")->execute();
        $this->db->createCommand("UPDATE  study_center SET is_science = 0 WHERE is_science = 'N';")->execute();
        $this->db->createCommand("ALTER TABLE `study_center` 
                                    CHANGE COLUMN `is_science` `is_science` TINYINT(1) NOT NULL DEFAULT 0 ;")->execute();
        
        // For Changing GENDER_FOR column datatype
        $this->db->createCommand("ALTER TABLE `study_center` 
                                CHANGE COLUMN `gender_for` `gender_for`  VARCHAR(10) NOT NULL DEFAULT 'BOTH' ;")->execute();

        $this->db->createCommand("UPDATE  study_center SET gender_for = '1' WHERE gender_for = 'Boy';")->execute();

        $this->db->createCommand("UPDATE  study_center SET gender_for = '2' WHERE gender_for = 'Girl';")->execute();

        $this->db->createCommand("UPDATE  study_center SET gender_for = '3' WHERE gender_for = 'Both';")->execute();

        $this->db->createCommand("ALTER TABLE `study_center` 
                                    CHANGE COLUMN `gender_for` `gender_for` TINYINT(4) NOT NULL DEFAULT 3;")->execute();
        
        // For Changing JAIL column datatype
        $this->db->createCommand("ALTER TABLE `study_center` 
                                    CHANGE COLUMN `jail` `jail` VARCHAR(10) NOT NULL DEFAULT 'N';")->execute();
        $this->db->createCommand("UPDATE  study_center SET jail = 1 WHERE jail = 'Y';")->execute();

        $this->db->createCommand("UPDATE  study_center SET jail = 0 WHERE jail = 'N';")->execute();

        $this->db->createCommand("ALTER TABLE  `study_center` 
                                    CHANGE COLUMN `jail` `jail` TINYINT(1) NOT NULL DEFAULT 0;")->execute();
                                    
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m190109_080023_study_center cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m190109_080023_study_center cannot be reverted.\n";

        return false;
    }
    */
}
