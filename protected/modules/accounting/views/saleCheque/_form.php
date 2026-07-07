<div class="form">
    
    <?php echo CHtml::beginForm(); ?>
    
    <div class="container">
        <div class="span-12">
            <div>
                <?php echo CHtml::errorSummary($saleCheque->header) ; ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Tanggal', ''); ?>
                <?php $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                    'model' => $saleCheque->header,
                    'attribute' => 'date',
                    // additional javascript options for the date picker plugin
                    'options' => array(
                        'dateFormat' => 'yy-mm-dd',
                    ),
                    'htmlOptions' => array(
                        'readonly' => true,
                    ),
                )); ?>
                <?php echo CHtml::error($saleCheque->header, 'date'); ?>
            </div>
            
            <div class="row">
                <?php echo CHtml::label('Jatuh Tempo', ''); ?>
                <?php $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                    'model' => $saleCheque->header,
                    'attribute' => 'due_date',
                    // additional javascript options for the date picker plugin
                    'options' => array(
                        'dateFormat' => 'yy-mm-dd',
                    ),
                    'htmlOptions' => array(
                        'readonly' => true,
                    ),
                )); ?>
                <?php echo CHtml::error($saleCheque->header, 'due_date'); ?>
            </div>
            
            <div class="row">
                <?php echo CHtml::label('Bank', ''); ?>
                <?php echo CHtml::activeTextField($saleCheque->header, 'bank_name'); ?>
                <?php echo CHtml::error($saleCheque->header, 'bank_name'); ?>
            </div>
            
            <div class="row">
                <?php echo CHtml::label('Giro #', ''); ?>
                <?php echo CHtml::activeTextField($saleCheque->header, 'cheque_number'); ?>
                <?php echo CHtml::error($saleCheque->header, 'cheque_number'); ?>
            </div>
            
            <div class="row">
                <?php echo CHtml::label('Jumlah', ''); ?>
                <?php echo CHtml::activeTextField($saleCheque->header, 'amount'); ?>
                <?php echo CHtml::error($saleCheque->header, 'amount'); ?>
            </div>
        </div>
        <div class="span-12 last">          
            <div class="row">
                <?php echo CHtml::label('Sales Invoice #', ''); ?>
                <?php echo CHtml::encode($saleCheque->header->purchaseInvoiceHeader->getCodeNumber(PurchaseInvoiceHeader::CN_CONSTANT)); ?>
            </div>
            
            <div class="row">
                <?php echo CHtml::label('Tanggal Invoice', ''); ?>
                <?php echo CHtml::encode(Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::value($saleCheque->header, 'purchaseInvoiceHeader.date'))); ?>
            </div>
            
            <div class="row">
                <?php echo CHtml::label('Supplier', ''); ?>
                <?php echo CHtml::encode(CHtml::value($saleCheque->header, 'purchaseInvoiceHeader.supplier.company')); ?>
            </div>
            
            <div class="row">
                <?php echo CHtml::label('Catatan', ''); ?>
                <?php echo CHtml::activeTextArea($saleCheque->header, 'note', array('rows' => 5, 'cols' => 30)); ?>
                <?php echo CHtml::error($saleCheque->header, 'note'); ?>
            </div>
        </div>
    </div>
    
    <hr />
    
    <div class="row buttons">
        <?php echo CHtml::submitButton('Submit', array('name' => 'Submit', 'confirm' => 'Are you sure you want to save?')); ?>
    </div>
    
    <?php echo CHtml::endForm(); ?>
    
</div><!-- form -->