<div class="form">
    
    <?php echo CHtml::beginForm(); ?>
    
    <div class="container">
        <div class="span-12">
            <div>
                <?php echo CHtml::errorSummary($saleDownpayment->header) ; ?>
            </div>
            <div class="row">
                <?php echo CHtml::label('Penjualan #', false); ?>
                <?php if ($saleDownpayment->header->isNewRecord): ?> 
                    <?php echo CHtml::activeTextField($saleDownpayment->header, 'cn_ordinal'); ?>
                <?php else: ?>
                    <?php echo CHtml::encode($saleDownpayment->header->getCodeNumber(SaleDownpayment::CN_CONSTANT)); ?>
                <?php endif; ?>
                <?php echo CHtml::error($saleDownpayment->header, 'cn_ordinal'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Tanggal', ''); ?>
                <?php $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                    'model' => $saleDownpayment->header,
                    'attribute' => 'date',
                    // additional javascript options for the date picker plugin
                    'options' => array(
                        'dateFormat' => 'yy-mm-dd',
                    ),
                    'htmlOptions' => array(
                        'readonly' => true,
                    ),
                )); ?>
                <?php echo CHtml::error($saleDownpayment->header, 'date'); ?>
            </div>
            
            <div class="row">
                <?php echo CHtml::label('Customer', ''); ?>
                <?php $this->widget('zii.widgets.jui.CJuiAutoComplete', array(
                    'model' => $saleDownpayment->header,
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
                            $("#customer_company").html(ui.item.id);
                        }',
                    )
                )); ?>
                <?php echo CHtml::error($saleDownpayment->header, 'customer_id'); ?>
            </div>
            
            <div class="row">
                <?php $saleDownpaymentCustomer = $saleDownpayment->header->customer(array('scopes' => 'resetScope')); ?>
                <?php echo CHtml::openTag('span', array('id' => 'customer_name')); ?>
                <?php echo CHtml::encode(CHtml::value($saleDownpaymentCustomer, 'name')); ?>
                <?php echo CHtml::closeTag('span'); ?>
            </div>
            
            <div class="row">
                <?php echo CHtml::openTag('span', array('id' => 'customer_company')); ?>
                <?php echo CHtml::encode(CHtml::value($saleDownpaymentCustomer, 'company')); ?>
                <?php echo CHtml::closeTag('span'); ?>
            </div>
            
            <div class="row">
                <?php echo CHtml::label('Catatan', ''); ?>
                <?php echo CHtml::activeTextArea($saleDownpayment->header, 'note', array('rows' => 5, 'cols' => 30)); ?>
                <?php echo CHtml::error($saleDownpayment->header, 'note'); ?>
            </div>
        </div>
        
        <div class="span-12 last">
            <div class="row">
                <?php echo CHtml::label('Akun Kas/Bank', false); ?>
                <?php echo CHtml::activeDropDownList($saleDownpayment->header, "account_id", CHtml::listData(Account::model()->findAll(array(
                    'condition' => 't.account_category_id IN (1, 2)',
                )), 'id', 'name'), array(
                    'empty' => '-- Pilih --'
                )); ?>
                <?php echo CHtml::error($saleDownpayment->header, 'account_id'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Jenis Bayar', false); ?>
                <?php echo CHtml::activeDropDownList($saleDownpayment->header, "payment_type_id", CHtml::listData(PaymentType::model()->findAll(), 'id', 'name'), array(
                    'empty' => '-- Pilih --'
                )); ?>
                <?php echo CHtml::error($saleDownpayment->header, 'payment_type_id'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Jumlah', ''); ?>
                <?php echo CHtml::activeTextField($saleDownpayment->header, 'amount'); ?>
                <?php echo CHtml::error($saleDownpayment->header, 'amount'); ?>
            </div>
            
            <div class="row">
                <?php echo CHtml::label('Bank', ''); ?>
                <?php echo CHtml::activeTextField($saleDownpayment->header, 'bank_name'); ?>
                <?php echo CHtml::error($saleDownpayment->header, 'bank_name'); ?>
            </div>
            
            <div class="row">
                <?php echo CHtml::label('Cek / Giro #', ''); ?>
                <?php echo CHtml::activeTextField($saleDownpayment->header, 'cheque_number'); ?>
                <?php echo CHtml::error($saleDownpayment->header, 'cheque_number'); ?>
            </div>
            
        </div>
    </div>
    
    <hr />
    
    <div class="row buttons">
        <?php echo CHtml::submitButton('Submit', array('name' => 'Submit', 'confirm' => 'Are you sure you want to save?')); ?>
    </div>
    
    <?php echo CHtml::endForm(); ?>
    
</div><!-- form -->