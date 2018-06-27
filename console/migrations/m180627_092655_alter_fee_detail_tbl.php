<?php

use yii\db\Migration;

/**
 * Class m180627_092655_alter_fee_detail_tbl
 */
class m180627_092655_alter_fee_detail_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `nios`.`fee_detail`   
            CHANGE `fee_type_id` `fee_type_id` ENUM('gen_category_male_fee','gen_category_female_fee','exempted_category_fee','gen_category_male_fee_additional_subject','gen_category_female_fee_addtional_subject','extemped_category_fee_additional_subject','toc_fee_per_subject','part_admission_registration_fee_per_subject','cost_of_course_material_per_subject','application_form_fee','late_fee','registration_fee_per_subject','exam_fee_per_subject','additional_fee_per_subject','practical_fee_per_subject') CHARSET latin1 COLLATE latin1_swedish_ci NOT NULL;
          ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180627_092655_alter_fee_detail_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180627_092655_alter_fee_detail_tbl cannot be reverted.\n";

        return false;
    }
    */
}
