<?php if (!empty($messages)): ?>
    <form class="bootbox-form has-margin-top-20" id="rejectAdmissionForm">
            <div class="form-group">
                <select class="chzn-select document--reason">
                    <option value="">Select template</option>
                    <?php if (!empty($messages)): ?>
                        <?php foreach ($messages as $doc): ?>
                            <option value="<?= $doc['id'] ?>"><?= $doc['template'] ?></option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>
            <div class="form-group">
                <textarea class="form-conrol messageTextarea" placeholder="Write a reason..."></textarea>
            </div>
    </form>
<?php endif; ?>