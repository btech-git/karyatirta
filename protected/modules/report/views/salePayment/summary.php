<?php
Yii::app()->clientScript->registerScript('report', '
	$("#header").addClass("hide");
	$("#mainmenu").addClass("hide");
	$(".breadcrumbs").addClass("hide");
	$("#footer").addClass("hide");

	$("#StartDate").val("' . $startDate . '");
	$("#EndDate").val("' . $endDate . '");
	$("#PageSize").val("' . $salePaymentSummary->dataProvider->pagination->pageSize . '");
	$("#CurrentPage").val("' . ($salePaymentSummary->dataProvider->pagination->getCurrentPage(false) + 1) . '");
	$("#CurrentSort").val("' . $currentSort . '");
');
Yii::app()->clientScript->registerCssFile(Yii::app()->request->baseUrl . '/css/transaction/report.css');
?>

<div class="hide">
    <div class="form" style="text-align: center">

        <?php echo CHtml::beginForm(array(''), 'get'); ?>
        <div class="row">    
            <?php echo CHtml::label('Customer', ''); ?>
            <?php
            $this->widget('zii.widgets.jui.CJuiAutoComplete', array(
                'model' => $salePayment,
                'attribute' => 'customer_id',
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
            ));
            ?>
        </div>
        <div class="row">
            <?php $salePayment->customer(array('scopes' => 'resetScope')); ?>
            <?php echo CHtml::openTag('span', array('id' => 'customer_name')); ?>
            <?php echo CHtml::encode(CHtml::value($salePayment, 'customer.company')); ?>
            <?php echo CHtml::closeTag('span'); ?>
        </div>
        <!--			<div class="row" style="background-color: #DFDFDF">
                                        Customer
        <?php //echo CHtml::textField('CustomerName', $customerName); ?>
                                </div>-->

        <div class="row">
            Jumlah per Halaman
            <?php echo CHtml::textField('PageSize', '', array('size' => 3)); ?>

            Halaman saat ini
            <?php echo CHtml::textField('page', '', array('size' => 3, 'id' => 'CurrentPage')); ?>
        </div>

        <div class="row">
            Tanggal Mulai
            <?php
            $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                'name' => 'StartDate',
                'options' => array(
                    'dateFormat' => 'yy-mm-dd',
                    'changeMonth' => true,
                    'changeYear' => true,
                ),
                'htmlOptions' => array(
                    'readonly' => true,
                ),
            ));
            ?>

            Sampai
            <?php
            $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                'name' => 'EndDate',
                'options' => array(
                    'dateFormat' => 'yy-mm-dd',
                    'changeMonth' => true,
                    'changeYear' => true,
                ),
                'htmlOptions' => array(
                    'readonly' => true,
                ),
            ));
            ?>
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

    <div class="right"><?php echo ReportHelper::summaryText($salePaymentSummary->dataProvider); ?></div>
    <div class="clear"></div>
    <div class="right"><?php echo ReportHelper::sortText($salePaymentSummary->dataProvider->sort, array('Tanggal', 'Customer', 'No. Pembayaran')); ?></div>
    <div class="clear"></div>
</div>

<div>
    <?php $this->renderPartial('_summary', array('salePaymentSummary' => $salePaymentSummary, 'startDate' => $startDate, 'endDate' => $endDate)); ?>
</div>

<div class="hide">
    <div class="right">
        <?php
        $this->widget('system.web.widgets.pagers.CLinkPager', array(
            'itemCount' => $salePaymentSummary->dataProvider->pagination->itemCount,
            'pageSize' => $salePaymentSummary->dataProvider->pagination->pageSize,
            'currentPage' => $salePaymentSummary->dataProvider->pagination->getCurrentPage(false),
        ));
        ?>
    </div>
    <div class="clear"></div>
</div>