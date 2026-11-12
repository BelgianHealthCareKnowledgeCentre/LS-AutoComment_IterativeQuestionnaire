<!-- VALIDATE FORM -->
<?php echo CHtml::form($updateUrl, 'post', array('id'=>'validatekce', 'name'=>'validatekce', 'class'=>'form-horizontal', 'enctype'=>'multipart/form-data')); ?>
<?php
foreach($aSettings as $legend=>$aSetting) {
    $this->widget('ext.SettingsWidget.SettingsWidget', array(
        //'id'=>'summary',
        'title'=>$legend,
        //'prefix' => $pluginClass, This break the label (id!=name)
        'form' => false,
        'formHtmlOptions'=>array(
            'class'=>'form-core',
        ),
        'labelWidth'=>6,
        'controlWidth'=>6,
        'settings' => $aSetting,
    ));
}
?>
        <div class='row'>
          <div class='offset-md-6 submit-buttons'>
            <?php
              echo CHtml::htmlButton('<i class="fa fa-check" aria-hidden="true"></i> '.$buttons['confirm'],array('type'=>'submit','name'=>'confirm','value'=>'confirm','class'=>'btn btn-primary'));
              echo " ";
              echo CHtml::link($buttons['cancel'],Yii::app()->createUrl('admin/survey',array('sa'=>'view','surveyid'=>$surveyid)),array('class'=>'btn btn-danger'));
            ?>
            <?php
            $topbarSubmit = $buttons['confirm'];
            $topbarCancel = $buttons['cancel'];
            include __DIR__ . "/topbar.php";
            ?>
          </div>
        </div>
<?php echo CHtml::endForm(); ?>
