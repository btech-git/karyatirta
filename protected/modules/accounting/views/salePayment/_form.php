<?php
Yii::app()->clientScript->registerCss('main', '
	.ui-dialog {
		width: 85% !important;
	 }
');
?>

<div class="form">
    <?php echo CHtml::beginForm(); ?>
    <?php echo CHtml::errorSummary($salePayment->header); ?>
    <div class="container">
        <div class="span-12">
            <div class="row">
                <?php echo CHtml::label('Tanggal', false); ?>
                <?php
                $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                    'model' => $salePayment->header,
                    'attribute' => 'date',
                    // additional javascript options for the date picker plugin

                    'options' => array(
                        'dateFormat' => 'yy-mm-dd',
                    ),
                ));
                ?>

                <?php echo CHtml::error($salePayment->header, 'date'); ?>          
            </div>

            <div class="row">
                <?php echo CHtml::label('Catatan', false); ?>
                <?php echo CHtml::activeTextArea($salePayment->header, 'note', array('rows' => 5, 'cols' => 30)); ?>
                <?php echo CHtml::error($salePayment->header, 'note'); ?>
            </div>
        </div>

        <div class="span-12 last">
            <div class="row">
                <?php echo CHtml::label('Customer', ''); ?>
                <?php if ($salePayment->header->isNewRecord): ?>
                    <?php
                    $this->widget('zii.widgets.jui.CJuiAutoComplete', array(
                        'id' => 'customerId',
                        'model' => $salePayment->header,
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
                            $("#customerId").val(ui.item.value);
                            $.ajax({
								type: "POST",
								url: "' . CController::createUrl('ajaxHtmlResetDetail', array('id' => $salePayment->header->id)) . '",
								data: $("form").serialize(),
								success: function(html) { $("#detail_div").html(html); },
                            });
                            $.fn.yiiGridView.update("sale-order-grid", {
								data: $("form").serialize()
                            });   
                        }',
                        )
                    ));
                    ?>
                <?php endif; ?>
                <?php $salePaymentCustomer = $salePayment->header->customer(array('scopes' => 'resetScope')); ?>
                <?php echo CHtml::openTag('span', array('id' => 'customer_name')); ?>
                <?php echo CHtml::encode(CHtml::value($salePaymentCustomer, 'company')); ?>
                <?php echo CHtml::closeTag('span'); ?>

            </div>
            
            <div class="row">
                <?php echo CHtml::label('Akun', false); ?>
                <?php echo CHtml::activeDropDownList($salePayment->header, "account_id", CHtml::listData(Account::model()->findAll(array(
                    'condition' => 't.account_category_id IN (1, 2)',
                )), 'id', 'name'), array(
                    'empty' => '-- Pilih --'
                )); ?>
                <?php echo CHtml::error($salePayment->header, 'account_id'); ?>
            </div>
            
            <div class="row">
                <?php echo CHtml::label('Jenis Pembayaran', false); ?>
                <?php echo CHtml::activeDropDownList($salePayment->header, "payment_type_id", CHtml::listData(PaymentType::model()->findAll(), 'id', 'name'), array('empty' => '-- Pilih --')); ?>
                <?php echo CHtml::error($salePayment->header, 'payment_type_id'); ?>
            </div>
        </div>
    </div>

    <hr />

    <div class="row">
        <?php echo CHtml::button('Tambah Faktur', array('name' => 'Search', 'onclick' => '$("#sale-order-dialog").dialog("open"); return false;', 'onkeypress' => 'if (event.keyCode == 13) { $("#sale-order-dialog").dialog("open"); return false; }')); ?>
        <?php echo CHtml::hiddenField('SaleOrderId'); ?>
    </div>

    <div id="detail_div">
        <?php $this->renderPartial('_detail', array('salePayment' => $salePayment)); ?>
    </div>

    <div class="row buttons">
        <?php echo CHtml::submitButton('Submit', array('name' => 'Submit', 'confirm' => 'Are you sure you want to save?')); ?>
    </div>

    <?php echo CHtml::endForm(); ?>

</div><!-- form -->


<div>
    <?php $this->beginWidget('zii.widgets.jui.CJuiDialog', array(
        'id' => 'sale-order-dialog',
        // additional javascript options for the dialog plugin
        'options' => array(
            'title' => 'Penjualan',
            'autoOpen' => false,
            'width' => 'auto',
            'modal' => true,
        ),
    )); ?>
    <?php echo CHtml::beginForm('', 'post'); ?>
		<?php $this->widget('zii.widgets.grid.CGridView', array(
			'id' => 'sale-order-grid',
			'dataProvider' => $saleOrderDataProvider,
			'filter' => $saleOrder,
			'columns' => array(
				array(
					'id' => 'selectedIds',
					'class' => 'CCheckBoxColumn',
					'selectableRows' => '50',
				),
				array(
					'name' => 'cn_ordinal',
					'header' => 'Faktur Penjualan #',
					'filter' => '<div style="display: inline-block">' . CHtml::activeTextField($saleOrder, 'cn_ordinal', array('maxLength' => 5, 'size' => 2)) . '</div>' .
					'<div style="display: inline-block"> &nbsp; /' . SaleOrderHeader::CN_CONSTANT . '/ &nbsp; </div>' .
					'<div style="display: inline-block">' . CHtml::activeDropDownList($saleOrder, 'cn_month', array(1 => 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'), array('empty' => '')) . '</div>' .
					'<div style="display: inline-block"> &nbsp; / &nbsp; </div>' .
					'<div style="display: inline-block">' . CHtml::activeTextField($saleOrder, 'cn_year', array('maxLength' => 2, 'size' => 2)) . '</div>',
					'value' => 'CHtml::encode($data->getCodeNumber(SaleOrderHeader::CN_CONSTANT))',
					'htmlOptions' => array('style' => 'width: 300px'),
				),
				array(
					'header' => 'Tanggal',
					'name' => 'date',
					'value' => 'Yii::app()->dateFormatter->format("d MMMM yyyy", $data->date)',
					'htmlOptions' => array('style' => 'width: 150px'),
				),
				array(
					'name' => 'customer_id',
					'header' => 'Customer',
					'filter' => false, //CHtml::listData(Supplier::model()->findAll(), 'id', 'company'),
					'value' => 'CHtml::value($data, "customer.company")',
					'htmlOptions' => array('style' => 'width: 350px'),
				),
				array(
					'header' => 'Total',
					'filter' => false,
					'value' => 'number_format($data->grand_total, 2)',
					'htmlOptions' => array('style' => 'text-align: right'),
				),
//				array(
//					'header' => 'DP',
//					'filter' => false,
//					'value' => 'number_format($data->downpayment_value, 2)',
//					'htmlOptions' => array('style' => 'text-align: right'),
//				),
				array(
					'header' => 'Lunas',
					'filter' => false,
					'value' => 'number_format($data->total_payment, 2)',
					'htmlOptions' => array('style' => 'text-align: right'),
				),
				array(
					'header' => 'Sisa',
					'filter' => false,
					'value' => 'number_format($data->totalRemaining, 2)',
					'htmlOptions' => array('style' => 'text-align: right'),
				),
			),
		)); ?>
	
		<?php echo CHtml::ajaxSubmitButton('Add Invoice', CController::createUrl('ajaxHtmlAddInvoices', array('id' => $salePayment->header->id)), array(
			'type' => 'POST',
			'data' => 'js:$("form").serialize()',
			'success' => 'js:function(html) {
				$("#detail_div").html(html);
				$("#sale-order-dialog").dialog("close");
			}'
		)); ?>
	
    <?php echo CHtml::endForm(); ?>
    <?php $this->endWidget('zii.widgets.jui.CJuiDialog'); ?>
</div>
