<?php

use yii\db\Migration;

/**
 * Class m190104_062111_alter_pcp_batch
 */
class m190104_062111_alter_pcp_batch extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand(" ALTER TABLE `nios_v5`.`pcp_batch` DROP INDEX `composite_study_center_academic_block_subject`, ADD UNIQUE `composite_study_center_academic_block_subject_name` (`study_center_id`, `academic_year_code`, `block_code`, `subject_code`, `name`) USING BTREE; ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m190104_062111_alter_pcp_batch cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m190104_062111_alter_pcp_batch cannot be reverted.\n";

        return false;
    }
    */
}
