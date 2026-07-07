<?php
Yii::app()->clientScript->registerScript('report', '
	$("#header").addClass("hide");
	$("#mainmenu").addClass("hide");
	$(".breadcrumbs").addClass("hide");
	$("#footer").addClass("hide");

	$("#StartDate").val("' . $startDate . '");
	$("#EndDate").val("' . $endDate . '");
	$("#PageSize").val("' . $saleOrderByCustomerSummary->dataProvider->pagination->pageSize . '");
	$("#CurrentPage").val("' . ($saleOrderByCustomerSummary->dataProvider->pagination->getCurrentPage(false) + 1) . '");
	$("#CurrentSort").val("' . $currentSort . '");
');
Yii::app()->clientScript->registerCssFile(Yii::app()->request->baseUrl . '/css/transaction/report.css');
?>

<div class="hide">
    <div class="form" style="text-align: center">

        <?php echo CHtml::beginForm(array(''), 'get'); ?>
        <div class="row">
            <?php echo CHtml::label('Customer', ''); ?>
            <?php echo CHtml::button('Clear All', array('onclick' => '$(".customer-list").prop("checked", false);')); ?>
        </div>
        
        <div style="border: 1px solid; text-align: left; padding: 5px">
            <?php $customers = Customer::model()->findAll(); ?>
            <?php foreach ($customers as $i => $customer): ?>
                <div style="display: inline-block; width: 19.75%">
                    <div style="display: inline-block; vertical-align: middle">
                        <?php echo Chtml::checkBox("CustomerId[$customer->id]", isset($customerIds[$customer->id]), array('class' => 'customer-list')); ?>
                    </div>
                    <div style="display: inline-block; width: 90%; vertical-align: middle">
                        <?php echo CHtml::label($customer->company, "CustomerId_{$customer->id}"); ?>
                    </div>
                </div>
            <?php endforeach; ?>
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

        <div class="row button">
            <?php echo CHtml::submitButton('Save to Excel', array('name' => 'SaveExcel')); ?>
        </div>

        <?php echo CHtml::endForm(); ?>

    </div>

    <hr />

    <div class="right"><?php //echo ReportHelper::summaryText($saleOrderByCustomerSummary->dataProvider); ?></div>
    <div class="clear"></div>
    <div class="right"><?php //echo ReportHelper::sortText($saleOrderByCustomerSummary->dataProvider->sort, array('Customer')); ?></div>
    <div class="clear"></div>
</div>

<div>
    <?php $this->renderPartial('_summary', array('saleOrderByCustomerSummary' => $saleOrderByCustomerSummary, 'startDate' => $startDate, 'endDate' => $endDate)); ?>
</div>

<div class="hide">
    <div class="right">
        <?php $this->widget('system.web.widgets.pagers.CLinkPager', array(
            'itemCount' => $saleOrderByCustomerSummary->dataProvider->pagination->itemCount,
            'pageSize' => $saleOrderByCustomerSummary->dataProvider->pagination->pageSize,
            'currentPage' => $saleOrderByCustomerSummary->dataProvider->pagination->getCurrentPage(false),
        )); ?>
    </div>
    <div class="clear"></div>
</div>