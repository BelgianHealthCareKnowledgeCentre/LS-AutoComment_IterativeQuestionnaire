<?php

/**
 * Survey selection form : old response table to be used
 *
 * @since 4.4.0 Bootstrap 5 (LimeSurvey 7) : card, topbar buttons
 * @since 1.0.0
 */

?>
<div class="row">
    <div class="col-lg-12 content-right">
        <h1 id="aciq-select-title" class="page-title h3"><?php echo $title ?></h1>
        <?php echo CHtml::form($updateUrl, 'post', array('id' => 'validatekce', 'name' => 'validatekce', 'class' => 'form-horizontal', 'enctype' => 'multipart/form-data')); ?>
        <div class="card mb-3">
            <div class="card-body">
        <?php $this->widget('ext.SettingsWidget.SettingsWidget', array(
                'formHtmlOptions' => array(
                    'class' => 'form-core',
                ),
                'fieldHtmlOptions' => array(
                    'aria-labelledby' => 'aciq-select-title',
                ),
                'labelWidth' => 6,
                'controlWidth' => 6,
                'settings' => $settings,
                'form' => false,
            )); ?>
            </div>
        </div>
            <div class='row'>
              <div class='offset-md-6 submit-buttons'>
                <?php
                if ($buttons['validate']) {
                    echo CHtml::htmlButton('<i class="fa fa-check" aria-hidden="true"></i> ' . $buttons['validate'], array('type' => 'submit','name' => 'confirm','value' => 'confirm','class' => 'btn btn-primary'));
                    echo " ";
                }
                  echo CHtml::link($buttons['cancel'], Yii::app()->createUrl('surveyAdministration/view', array('surveyid' => $surveyid)), array('class' => 'btn btn-danger'));
                ?>
                <?php
                $topbarSubmit = $buttons['validate'];
                $topbarCancel = $buttons['cancel'];
                include __DIR__ . "/subviews/topbar.php";
                ?>
              </div>
            </div>
        </form>
    </div>
</div>
