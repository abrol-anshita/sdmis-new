<?php

use yii\db\Migration;

/**
 * Class m210905_140133_alt_tbl_exam_on_demand
 */
class m210905_140133_alt_tbl_exam_on_demand extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->craeteCommand("ALTER TABLE `sdmis`.`exam_on_demand`  
        ADD CONSTRAINT `exam_on_demand_practical_centre_code` FOREIGN KEY (`practical_centre_code`) REFERENCES `sdmis`.`exam_centre_practical`(`code`);
      ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m210905_140133_alt_tbl_exam_on_demand cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m210905_140133_alt_tbl_exam_on_demand cannot be reverted.\n";

        return false;
    }
    */
}
