<div class="form">
    <?php echo CHtml::beginForm(); ?>
    <div class="container">
        <div class="span-12">
            <div class="row">
                <?php echo CHtml::label('Tanggal', false); ?>
                <?php $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                    'model' => $receive->header,
                    'attribute' => 'date',
                    // additional javascript options for the date picker plugin
                    'options' => array(
                        'dateFormat' => 'yy-mm-dd',
                    ),
                    'htmlOptions' => array(
                        'readonly' => true,
                    ),
                )); ?>
                <?php echo CHtml::error($receive->header, 'date'); ?>
            </div>
            
            <div class="row">
                <?php echo CHtml::label('Supplier SJ #', ''); ?>
                <?php echo CHtml::activeTextField($receive->header, 'supplier_delivery_number'); ?>
                <?php echo CHtml::error($receive->header, 'supplier_delivery_number'); ?>
            </div>
            
            <div class="row">
                <?php echo CHtml::label('Catatan', ''); ?>
                <?php echo CHtml::activeTextArea($receive->header, 'note', array('rows' => 5, 'cols' => 30)); ?>
                <?php echo CHtml::error($receive->header, 'note'); ?>
            </div>
        </div>

        <div class="span-12 last">
            <div class="row">
                <?php echo CHtml::label('Purchase #', false); ?>
                <?php echo $receive->header->purchaseHeader->getCodeNumber(PurchaseHeader::CN_CONSTANT); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Tanggal Beli', ''); ?>
                <?php echo CHtml::encode(Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::value($receive->header, 'purchaseHeader.date'))); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Supplier', ''); ?>
                <?php echo CHtml::encode(CHtml::value($receive->header, 'purchaseHeader.supplier.company')); ?>
            </div>
            
            <div class="row">
                <?php echo CHtml::label('Gudang', '', array('required' => true)); ?>
                <?php echo CHtml::activeDropDownList($receive->header, 'warehouse_id', CHtml::listData(Warehouse::model()->findAll(), 'id', 'name'), array('empty' => '-- Pilih Gudang --')); ?>
                <?php echo CHtml::error($receive->header, 'warehouse_id'); ?>
            </div>
        </div>
    </div>

    <hr />

    <div id="detail_div">
        <?php $this->renderPartial('_detail', array('receive' => $receive)); ?>
    </div>

    <div class="row buttons">
        <?php echo CHtml::submitButton('Submit', array('name' => 'Submit', 'confirm' => 'Are you sure you want to save?', 'class' => 'btn_blue')); ?>
    </div>

    <?php echo CHtml::endForm(); ?>

</div><!-- form -->
