<?php
Yii::app()->clientScript->registerScript('report', '
	$("#header").addClass("hide");
	$("#mainmenu").addClass("hide");
	$(".breadcrumbs").addClass("hide");
	$("#footer").addClass("hide");

	$("#EndDate").val("' . $endDate . '");
	$("#CurrentSort").val("' . $currentSort . '");
');
Yii::app()->clientScript->registerCssFile(Yii::app()->request->baseUrl . '/css/transaction/report.css');
?>

<div class="hide">
    <div class="form" style="text-align: center">

        <?php echo CHtml::beginForm(array(''), 'get'); ?>
        <div class="row">
            <?php echo CHtml::label('Customer', ''); ?>
           <?php echo CHtml::textField('CustomerName', $customerName, array('size' => 20)); ?> 
        </div>
        
        <div class="row">
            Tanggal Mulai
            <?php $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                'name' => 'StartDate',
                'options' => array(
                    'dateFormat' => 'yy-mm-dd',
                    'changeMonth'=>true,
                    'changeYear'=>true,
                ),
                'htmlOptions' => array(
                    'readonly' => true,
                ),
            )); ?>

            Sampai
            <?php $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                'name' => 'EndDate',
                'options' => array(
                    'dateFormat' => 'yy-mm-dd',
                    'changeMonth'=>true,
                    'changeYear'=>true,
                ),
                'htmlOptions' => array(
                    'readonly' => true,
                ),
            )); ?>
        </div>

        <div class="row">
            <?php echo CHtml::hiddenField('sort', '', array('id' => 'CurrentSort')); ?>
        </div>

        <div class="row button">
            <?php echo CHtml::submitButton('Show', array('onclick' => '$("#CurrentSort").val(""); return true;')); ?>
            <?php echo CHtml::resetButton('Clear'); ?>
        </div>

        <?php echo CHtml::endForm(); ?>

    </div>

    <hr />
    <div class="right"><?php //echo ReportHelper::summaryText($creditSaleSummary->dataProvider); ?></div>
    <div class="clear"></div>
    <div class="right"><?php //echo ReportHelper::sortText($creditSaleSummary->dataProvider->sort, array('Customer')); ?></div>
    <div class="clear"></div>
</div>

<div>
    <?php $this->renderPartial('_summary', array(
        'creditTransactionSummary' => $creditTransactionSummary,
        'endDate' => $endDate
    )); ?>
</div>

<div class="hide">
    <div class="right">
        <?php /*
        $this->widget('system.web.widgets.pagers.CLinkPager', array(
            'itemCount' => $creditSaleSummary->dataProvider->pagination->itemCount,
            'pageSize' => $creditSaleSummary->dataProvider->pagination->pageSize,
            'currentPage' => $creditSaleSummary->dataProvider->pagination->getCurrentPage(false),
        ));
        */?>
    </div>
    <div class="clear"></div>
</div>