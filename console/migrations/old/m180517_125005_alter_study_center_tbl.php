<?php

use yii\db\Migration;

/**
 * Class m180517_125005_alter_study_center_tbl
 */
class m180517_125005_alter_study_center_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `study_center`   
  DROP COLUMN `naxal`, 
  DROP COLUMN `miniority`, 
  DROP COLUMN `madarsa`, 
  DROP COLUMN `muslim`, 
  DROP COLUMN `board`, 
  DROP COLUMN `vccode`, 
  DROP COLUMN `cordinator_name`, 
  DROP COLUMN `cordinator_designation`, 
  DROP COLUMN `phone_no2_office`, 
  DROP COLUMN `phone_no1_residence`, 
  DROP COLUMN `phone_no2_residence`, 
  DROP COLUMN `fax1`, 
  DROP COLUMN `fax2`, 
  DROP COLUMN `email2`, 
  DROP COLUMN `email3`, 
  DROP COLUMN `class_room`, 
  DROP COLUMN `lab`, 
  DROP COLUMN `physics_lab`, 
  DROP COLUMN `chemistry_lab`, 
  DROP COLUMN `biology_lab`, 
  DROP COLUMN `math_lab`, 
  DROP COLUMN `computer_lab`, 
  DROP COLUMN `home_science_lab`, 
  DROP COLUMN `library`, 
  DROP COLUMN `total_tgt_staff`, 
  DROP COLUMN `total_pgt_staff`, 
  drop column `affilate_board`, 
  change `phone_no1_office` `phone_no` varchar(15) CHARSET latin1 COLLATE latin1_swedish_ci NULL,
  change `email1` `email` varchar(50) CHARSET latin1 COLLATE latin1_swedish_ci NULL;
")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180517_125005_alter_study_center_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180517_125005_alter_study_center_tbl cannot be reverted.\n";

        return false;
    }
    */
}
