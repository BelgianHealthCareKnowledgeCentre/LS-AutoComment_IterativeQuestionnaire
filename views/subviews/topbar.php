<?php
/**
 * Hidden buttons moved to the admin topbar (right part)
 * @var string|null $topbarSubmit label of the submit button, null to not show it
 * @var string $topbarCancel label of the cancel button
 * @var integer $surveyid
 *
 * @since 4.4.0
 */
?>
<div class='d-none' data-aciq-moveto='topbar'>
    <?php
    if ($topbarSubmit) {
        echo CHtml::htmlButton('<i class="fa fa-check" aria-hidden="true"></i> ' . $topbarSubmit, array('type' => 'submit','form' => 'validatekce','name' => 'confirm','value' => 'confirm','class' => 'btn btn-primary'));
        echo " ";
    }
    echo CHtml::link($topbarCancel, Yii::app()->createUrl('admin/survey', array('sa' => 'view','surveyid' => $surveyid)), array('class' => 'btn btn-danger'));
    ?>
</div>
<?php
Yii::app()->getClientScript()->registerScript(
    'aciqTopbarButtons',
    "$('[data-aciq-moveto=\"topbar\"]').each(function() {
        var target = $('.topbar .ls-topbar-buttons.text-end').first();
        if (target.length) {
            target.append($(this).children());
            $(this).remove();
        }
    });",
    CClientScript::POS_READY
);
