<div class="form">
    <?php echo CHtml::beginForm(); ?>
    <?php echo CHtml::errorSummary($saleOrder->header); ?>
    <div class="container">
        <div class="span-12">
            <?php $saleOrderCustomer = $saleOrder->header->customer(array('scopes' => 'resetScope')); ?>
            <div class="row">
                <?php echo CHtml::label('Penjualan #', false); ?>
                <?php if ($saleOrder->header->isNewRecord): ?> 
                    <?php echo CHtml::activeTextField($saleOrder->header, 'cn_ordinal'); ?>
                <?php else: ?>
                    <?php echo CHtml::encode($saleOrder->header->getCodeNumber(SaleOrderHeader::CN_CONSTANT)); ?>
                <?php endif; ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Tanggal', ''); ?>
                <?php
                $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                    'model' => $saleOrder->header,
                    'attribute' => 'date',
                    // additional javascript options for the date picker plugin
                    'options' => array(
                        'dateFormat' => 'yy-mm-dd',
                    ),
                ));
                ?>
                <?php echo CHtml::error($saleOrder->header, 'date'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Jatuh Tempo', ''); ?>
                <?php
                $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                    'model' => $saleOrder->header,
                    'attribute' => 'due_date',
                    // additional javascript options for the date picker plugin
                    'options' => array(
                        'dateFormat' => 'yy-mm-dd',
                    ),
                ));
                ?>
                <?php echo CHtml::error($saleOrder->header, 'date'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Catatan', false); ?>
                <?php echo CHtml::activeTextArea($saleOrder->header, 'note', array('rows' => 5, 'cols' => 30)); ?>
                <?php echo CHtml::error($saleOrder->header, 'note'); ?>
            </div>
        </div>

        <div class="span-12 last">
            <div class="row">
                <?php echo CHtml::label('PPn / non', false); ?>
                <?php echo CHtml::activeDropDownList($saleOrder->header, 'is_tax', array(
                    '1' => 'PPn',
                    '0' => 'Non-PPn'), array(
                        'onchange' => CHtml::ajax(array(
                            'type' => 'POST',
                            'dataType' => 'JSON',
                            'url' => CController::createUrl('ajaxJsonTaxTotal', array('id' => $saleOrder->header->id)), //index is any number
                            'success' => 'function(data) {
                                $("#taxPercentage").html(data.taxPercentage);
                                $("#taxValue").html(data.taxValue);
                                $("#grand_total").html(data.grandTotal);
                            }',
                        )
                    ) . 'hideShowTotalAndPpn();',
                ));
                ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Customer', ''); ?>
                <?php $this->widget('zii.widgets.jui.CJuiAutoComplete', array(
                    'model' => $saleOrder->header,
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
                            $("#customer_company").html(ui.item.id);
                            $("#customer_salesman").html(ui.item.salesman);
                        }',
                    )
                )); ?>
                <?php echo CHtml::error($saleOrder->header, 'customer_id'); ?>
            </div>
            
            <div class="row">
                <?php echo CHtml::openTag('span', array('id' => 'customer_company')); ?>
                <?php echo CHtml::encode(CHtml::value($saleOrderCustomer, 'company')); ?>
                <?php echo CHtml::closeTag('span'); ?>
            </div>
            
            <div class="row">
                <?php echo CHtml::label('Salesman', false); ?>
                <?php echo CHtml::openTag('span', array('id' => 'customer_salesman')); ?>
                <?php echo CHtml::encode(CHtml::value($saleOrderCustomer, 'employee.name')); ?>
                <?php echo CHtml::closeTag('span'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('PO #', false); ?>
                <?php echo CHtml::activeTextField($saleOrder->header, 'reference'); ?>
                <?php echo CHtml::error($saleOrder->header, 'reference'); ?>
            </div>
            
            <div class="row">
                <?php echo CHtml::label('Note Internal', false); ?>
                <?php echo CHtml::activeTextArea($saleOrder->header, 'note_internal', array('rows' => 3, 'cols' => 30)); ?>
                <?php echo CHtml::error($saleOrder->header, 'note_internal'); ?>
            </div>
        </div>
    </div>

    <hr />

    <div class="row">
        <?php echo CHtml::button('Cari Barang', array('name' => 'Search', 'onclick' => '$("#search-dialog").dialog("open"); return false;', 'onkeypress' => 'if (event.keyCode == 13) { $("#search-dialog").dialog("open"); return false; }')); ?>
        <?php echo CHtml::hiddenField('ProductId'); ?>
    </div>

    <div id="detail_div">
        <?php $this->renderPartial('_detail', array('saleOrder' => $saleOrder)); ?>
    </div>

    <div class="row buttons">
        <?php echo CHtml::submitButton('Submit', array('name' => 'Submit', 'confirm' => 'Are you sure you want to save?')); ?>
    </div>

<?php echo CHtml::endForm(); ?>

</div><!-- form -->

<?php
$this->beginWidget('zii.widgets.jui.CJuiDialog', array(
    'id' => 'search-dialog',
    // additional javascript options for the dialog plugin
    'options' => array(
        'title' => 'Products',
        'autoOpen' => false,
        'width' => 'auto',
        'modal' => true,
    ),
));
?>
<?php echo CHtml::beginForm('', 'post'); ?>
<?php $this->widget('zii.widgets.grid.CGridView', array(
    'id' => 'product-grid',
    'dataProvider' => $productDataProvider,
    'filter' => $product,
    'columns' => array(
        array(
            'id' => 'selectedIds',
            'class' => 'CCheckBoxColumn',
            'selectableRows' => '50',
         ),
        'name',
        'size',
        array(
            'header' => 'Merk',
            'name' => 'brand_id',
            'filter' => CHtml::listData(Brand::model()->findAll(), 'id', 'name'),
            'value' => 'CHtml::value($data, "brand.name")',
        ),
        array(
            'header' => 'Category',
            'name' => 'product_category_id',
            'filter' => CHtml::listData(ProductCategory::model()->findAll(), 'id', 'name'),
            'value' => 'CHtml::value($data, "productCategory.name")',
        ),
    ),
)); ?>

<?php echo CHtml::ajaxSubmitButton('Add Product', CController::createUrl('ajaxHtmlAddProduct', array(
    'id' => $saleOrder->header->id)), array(
        'type' => 'POST',
        'data' => 'js:$("form").serialize()',
        'success' => 'js:function(html) {
            $("#search-dialog").dialog("close");
            $("#detail_div").html(html);
            
        }'
    )
); ?>

<?php echo CHtml::endForm(); ?>
<?php $this->endWidget('zii.widgets.jui.CJuiDialog'); ?>
