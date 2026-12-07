<?php

/**
 * Result list after submission
 *
 * @since 4.4.0 Bootstrap 5 (LimeSurvey 7) : one card by state
 * @since 1.0.0
 */

?>
<!-- RESULT LIST -->
<?php
$aResultStates = array(
    'success' => array(
        'label' => $lang['Success'],
        'detail' => $lang['Actions done successfully.'],
        'context' => 'success',
    ),
    'warning' => array(
        'label' => $lang['Warning'],
        'detail' => $lang['Actions done, but with some warnings.'],
        'context' => 'warning',
    ),
    'error' => array(
        'label' => $lang['Error'],
        'detail' => $lang['Actions that could not be done.'],
        'context' => 'danger',
    ),
);
foreach ($aResultStates as $sResultState => $aResultState) {
    if (empty($aResult[$sResultState])) {
        continue;
    }
    ?>
    <div class="card mb-3 border-<?php echo $aResultState['context'] ?>">
        <div class="card-header">
            <h2 class="h6 mb-0">
                <strong class="badge bg-<?php echo $aResultState['context'] ?>"><?php echo $aResultState['label'] ?></strong>
                <?php echo $aResultState['detail'] ?>
            </h2>
        </div>
        <div class="card-body">
            <ul class="mb-0">
            <?php foreach ($aResult[$sResultState] as $string) { ?>
                <li><?php echo $string ?></li>
            <?php } ?>
            </ul>
        </div>
    </div>
<?php } ?>
