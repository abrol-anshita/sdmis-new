<?php if (!empty($messages)): ?>
    <form class="bootbox-form" id="rejectAdmissionForm">
            <div class="form-group">
                <select class="chzn-select document--reason">
                    <option value="">Select Document Reason</option>
                    <?php if (!empty($messages)): ?>
                        <?php foreach ($messages as $doc): ?>
                            <option value="<?= $doc['id'] ?>"><?= $doc['template'] ?></option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>
            <div class="form-group">
                <textarea class="form-conrol messageBox" placeholder="Write a reason..."></textarea>
            </div>
    </form>
<?php endif; ?>