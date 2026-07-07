<div class="form">
    <?php echo CHtml::beginForm(); ?>
    <?php echo CHtml::errorSummary($purchaseInvoice->header); ?>
    <div class="container">
        <div class="span-12">

            <div class="row">
                <?php echo CHtml::label('Tanggal', ''); ?>
                <?php
                $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                    'model' => $purchaseInvoice->header,
                    'attribute' => 'date',
                    // additional javascript options for the date picker plugin
                    'options' => array(
                        'dateFormat' => 'yy-mm-dd',
                    ),
                ));
                ?>
                <?php echo CHtml::error($purchaseInvoice->header, 'date'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Jatuh Tempo', ''); ?>
                <?php
                $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                    'model' => $purchaseInvoice->header,
                    'attribute' => 'due_date',
                    // additional javascript options for the date picker plugin
                    'options' => array(
                        'dateFormat' => 'yy-mm-dd',
                    ),
                ));
                ?>
                <?php echo CHtml::error($purchaseInvoice->header, 'due_date'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Supplier Faktur Pajak #', false); ?>
                <?php echo CHtml::activeTextField($purchaseInvoice->header, 'tax_invoice_number'); ?>
                <?php echo CHtml::error($purchaseInvoice->header, 'tax_invoice_number'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Supplier Invoice #', false); ?>
                <?php echo CHtml::activeTextField($purchaseInvoice->header, 'supplier_invoice'); ?>
                <?php echo CHtml::error($purchaseInvoice->header, 'supplier_invoice'); ?>
            </div>

        </div>

        <div class="span-12 last">
            <div class="row">
                <?php echo CHtml::label('Penerimaan #', false); ?>
                <?php echo $purchaseInvoice->header->receiveHeader->getCodeNumber(ReceiveHeader::CN_CONSTANT); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Supplier #', false); ?>
                <?php echo $purchaseInvoice->header->supplier->company; ?>
            </div>
            
            <div class="row">
                <?php echo CHtml::label('SJ #', false); ?>
                <?php echo $purchaseInvoice->header->receiveHeader->supplier_delivery_number; ?>
            </div>
            
            <div class="row">
                <?php echo CHtml::label('Catatan', false); ?>
                <?php echo CHtml::activeTextArea($purchaseInvoice->header, 'note', array('rows' => 5, 'cols' => 30)); ?>
                <?php echo CHtml::error($purchaseInvoice->header, 'note'); ?>
            </div>

        </div>
    </div>

    <hr />

    <div class="row">
        <?php echo CHtml::error($purchaseInvoice->header, 'error'); ?>
    </div>

    <div id="detail_div">
        <?php $this->renderPartial('_detail', array('purchaseInvoice' => $purchaseInvoice)); ?>
    </div>

    <div class="row buttons">
        <?php echo CHtml::submitButton('Submit', array('name' => 'Submit', 'confirm' => 'Are you sure you want to save?')); ?>
    </div>

    <?php echo CHtml::endForm(); ?>

</div><!-- form -->
