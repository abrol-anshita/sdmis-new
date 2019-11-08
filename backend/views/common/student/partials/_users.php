<div class='cog-select'>
    <select class='chzn-select userId'>
    <option value=''>Select User</option>
    <?php if(!empty($users)): ?>
        <?php foreach($users as $key => $user): ?>
            <option value='<?= $user['id']?>'><?= $user['username']; ?></option>
        <?php endforeach; ?>
    <?php endif; ?>
    </select>
</div>