<?php

use yii\db\Migration;

/**
 * Class m190510_121556_alter_study_center_tbl
 */
class m190510_121556_alter_study_center_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `study_center`   
                CHANGE `study_center_type` `study_center_type` TINYINT(2) DEFAULT 0  NOT NULL;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m190510_121556_alter_study_center_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m190510_121556_alter_study_center_tbl cannot be reverted.\n";

        return false;
    }
    */
}
