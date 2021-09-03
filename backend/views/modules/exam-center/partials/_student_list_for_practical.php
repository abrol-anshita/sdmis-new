<div class="is__review-container">
    <div class="is__review-section">
        <ul class="is__review-section__list">
            <?php foreach ($list as $key => $value): ?>
                <li>
                <input type="checkbox" class="permission" name="MapPracticalCentreForm[student][]" value="<?= $key ?>" /> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?= $value ?>
                </li>
            <?php
                endforeach;
            ?>
        </ul>  
    </div>
</div>