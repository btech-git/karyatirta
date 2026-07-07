<?php
Yii::app()->clientScript->registerScript('report', '
	$("#header").addClass("hide");
	$("#mainmenu").addClass("hide");
	$(".breadcrumbs").addClass("hide");
	$("#footer").addClass("hide");

	$("#EndDate").val("' . $endDate . '");
	$("#PageSize").val("' . $creditSaleSummary->dataProvider->pagination->pageSize . '");
	$("#CurrentPage").val("' . ($creditSaleSummary->dataProvider->pagination->getCurrentPage(false) + 1) . '");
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
            <?php /*$this->widget('zii.widgets.jui.CJuiAutoComplete', array(
                'model' => $customer,
                'attribute' => 'id',
                'source' => 'js:function(request, response) {
                    $.ajax({
                        type: "GET",
                        dataType: "JSON",
                        url: "' . CController::createUrl('/completion/ajaxJsonCustomer') . '",
                        data: {"term": request["term"]},
                        success: function(data) {
                            response(data);
                        },
                        error: function(data) {
                            response("");
                        },
                    });
                }',
                //additional javascript options for the autocomplete plugin
                'options' => array(
                    'minLength' => '2',
                    'select' => 'js:function(event, ui) {
                        $("#customer_name").html(ui.item.id);
                    }',
                )
            )); */?>
        </div>
        <div class="row">
            <?php $customerCurrent = $customer != NULL ? Customer::model()->findByPk($customer->id) : ''; ?>
            <?php echo CHtml::openTag('span', array('id' => 'customer_name')); ?>
            <?php echo CHtml::encode(CHtml::value($customerCurrent, 'company')); ?>
            <?php echo CHtml::closeTag('span'); ?>
        </div>

        <div class="row">
            Jumlah per Halaman
            <?php echo CHtml::textField('PageSize', '', array('size' => 3)); ?>

            Halaman saat ini
            <?php echo CHtml::textField('page', '', array('size' => 3, 'id' => 'CurrentPage')); ?>
        </div>

        <div class="row">
            
            <?php /*$this->widget('zii.widgets.jui.CJuiDatePicker', array(
                'name' => 'StartDate',
                'options' => array(
                    'dateFormat' => 'yy-mm-dd',
                    'changeMonth' => true,
                    'changeYear' => true,
                ),
                'htmlOptions' => array(
                    'readonly' => true,
                ),
            )); */?>

            Per Tanggal
            <?php $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                'name' => 'EndDate',
                'options' => array(
                    'dateFormat' => 'yy-mm-dd',
                    'changeMonth' => true,
                    'changeYear' => true,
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

    <div class="right"><?php echo ReportHelper::summaryText($creditSaleSummary->dataProvider); ?></div>
    <div class="clear"></div>
    <div class="right"><?php echo ReportHelper::sortText($creditSaleSummary->dataProvider->sort, array('Customer')); ?></div>
    <div class="clear"></div>
</div>

<div>
    <?php $this->renderPartial('_summary', array('creditSaleSummary' => $creditSaleSummary, 'endDate' => $endDate)); ?>
</div>

<div class="hide">
    <div class="right">
        <?php $this->widget('system.web.widgets.pagers.CLinkPager', array(
            'itemCount' => $creditSaleSummary->dataProvider->pagination->itemCount,
            'pageSize' => $creditSaleSummary->dataProvider->pagination->pageSize,
            'currentPage' => $creditSaleSummary->dataProvider->pagination->getCurrentPage(false),
        )); ?>
    </div>
    <div class="clear"></div>
</div>