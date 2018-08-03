<?php

use yii\db\Migration;

/**
 * Class m180803_074530_alter_district_tbl
 */
class m180803_074530_alter_district_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `district`   
            ADD COLUMN `is_permanent` TINYINT(1) DEFAULT 1 NULL AFTER `is_study_center_district`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180803_074530_alter_district_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180803_074530_alter_district_tbl cannot be reverted.\n";

        return false;
    }
    */
}
