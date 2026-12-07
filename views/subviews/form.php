<?php

/**
 * Validation form : one card by question
 *
 * @since 4.4.0 Bootstrap 5 (LimeSurvey 7) : card with aria-labelledby, topbar buttons
 * @since 1.0.0
 */

?>
<!-- VALIDATE FORM -->
<?php echo CHtml::form($updateUrl, 'post', array('id' => 'validatekce', 'name' => 'validatekce', 'class' => 'form-horizontal', 'enctype' => 'multipart/form-data')); ?>
<?php
$iCard = 0;
foreach ($aSettings as $legend => $aSetting) {
    $sCardHeaderId = 'aciq-card-header-' . (++$iCard);
    echo CHtml::openTag('div', array('class' => 'card mb-3'));
    /* Section heading (h2 under the page h1), visual size kept small */
    echo CHtml::tag('div', array('class' => 'card-header'), CHtml::tag('h2', array('class' => 'h6 mb-0', 'id' => $sCardHeaderId), $legend));
    echo CHtml::openTag('div', array('class' => 'card-body'));
    $this->widget('ext.SettingsWidget.SettingsWidget', array(
        //'id'=>'summary',
        //'prefix' => $pluginClass, This break the label (id!=name)
        'form' => false,
        'formHtmlOptions' => array(
            'class' => 'form-core',
        ),
        'fieldHtmlOptions' => array(
            'aria-labelledby' => $sCardHeaderId,
        ),
        'labelWidth' => 6,
        'controlWidth' => 6,
        'settings' => $aSetting,
    ));
    echo CHtml::closeTag('div');
    echo CHtml::closeTag('div');
}
?>
        <div class='row'>
          <div class='offset-md-6 submit-buttons'>
            <?php
              echo CHtml::htmlButton('<i class="fa fa-check" aria-hidden="true"></i> ' . $buttons['confirm'], array('type' => 'submit','name' => 'confirm','value' => 'confirm','class' => 'btn btn-primary'));
              echo " ";
              echo CHtml::link($buttons['cancel'], Yii::app()->createUrl('surveyAdministration/view', array('surveyid' => $surveyid)), array('class' => 'btn btn-danger'));
            ?>
            <?php
            $topbarSubmit = $buttons['confirm'];
            $topbarCancel = $buttons['cancel'];
            include __DIR__ . "/topbar.php";
            ?>
          </div>
        </div>
<?php echo CHtml::endForm(); ?>
