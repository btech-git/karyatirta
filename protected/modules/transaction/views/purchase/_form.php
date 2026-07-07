<script type="text/javascript">

    $(document).ready(function () {
        $('.dateClass').live("keyup", function (e) {
            var Length=$(this).attr("maxlength");

            if ($(this).val().length >= parseInt(Length)){
                $(this).next('.dateClass').focus();
            }
        });
    }

</script>


<div class="form">

    <?php echo CHtml::beginForm(); ?>
    <div class="container">
        <div class="span-12">
            <div class="row">
                <?php echo CHtml::label('Tanggal', false); ?>
                <?php
                $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                    'model' => $purchase->header,
                    'attribute' => 'date',
                    // additional javascript options for the date picker plugin

                    'options' => array(
                        'dateFormat' => 'yy-mm-dd',
                    ),
                ));
                ?>
                <?php echo CHtml::error($purchase->header, 'date'); ?>
       
            </div>

            <div class="row">
                <?php echo CHtml::label('Supplier', ''); ?>
                <?php
                $this->widget('zii.widgets.jui.CJuiAutoComplete', array(
                    'model' => $purchase->header,
                    'attribute' => 'supplier_id',
                    'source' => 'js:function(request, response) {
                        $.ajax({
                            type: "GET",
                            dataType: "JSON",
                            url: "' . CController::createUrl('/completion/ajaxJsonSupplier') . '",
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
                            $("#supplier_name").html(ui.item.id);
                        }',
                    )
                ));
                ?>
                <?php $purchaseSupplier = $purchase->header->supplier(array('scopes' => 'resetScope')); ?>
                <?php echo CHtml::openTag('span', array('id' => 'supplier_name')); ?>
                <?php echo CHtml::encode(CHtml::value($purchaseSupplier, 'company')); ?>
                <?php echo CHtml::closeTag('span'); ?>

            </div>

           
        </div>

        <div class="row">
            <?php echo CHtml::label('PPN / non-PPN', false); ?>
            <?php
            echo CHtml::activeDropDownList($purchase->header, 'is_tax', array(
                'empty' => '-- PPN/Non-PPN --',
                '1' => 'Tax',
                '0' => 'Non-tax'), array(
                'onchange' => CHtml::ajax(array(
                    'type' => 'POST',
                    'dataType' => 'JSON',
                    'url' => CController::createUrl('ajaxJsonTaxTotal', array('id' => $purchase->header->id)), //index is any number
                    'success' => 'function(data) {
                        $("#taxPercentage").html(data.taxPercentage);
                        $("#taxValue").html(data.taxValue);
                        $("#grand_total").html(data.grandTotal);
                        $("#downPaymentValue").html(data.$downPaymentValue);
                    }',
                )) . 'hideShowTotalAndPpn();',
            ));
            ?>
        </div>


        <div class="span-12 last">
            <div class="row">
                <?php echo CHtml::label('Catatan', ''); ?>
                <?php echo CHtml::activeTextArea($purchase->header, 'note', array('rows' => 5, 'cols' => 30)); ?>
                <?php echo CHtml::error($purchase->header, 'note'); ?>
            </div>
        </div>
    </div>

    <hr />

    <div class="row">
        <?php echo CHtml::button('Cari Barang', array('name' => 'Search', 'onclick' => '$("#search-dialog").dialog("open"); return false;', 'onkeypress' => 'if (event.keyCode == 13) { $("#search-dialog").dialog("open"); return false; }')); ?>
        <?php echo CHtml::hiddenField('ProductId'); ?>
    </div>

    <div id="detail_div">
        <?php $this->renderPartial('_detail', array('purchase' => $purchase)); ?>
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
<?php
$this->widget('zii.widgets.grid.CGridView', array(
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
));
?>
<?php echo CHtml::ajaxSubmitButton('Add Product', CController::createUrl('ajaxHtmlAddProduct', array(
    'id' => $purchase->header->id)), array(
        'type' => 'POST',
        'data' => 'js:$("form").serialize()',
        'success' => 'js:function(html) {
            $("#detail_div").html(html);
            $("#search-dialog").dialog("close");
        }'
    )
); ?>

<?php echo CHtml::endForm(); ?>
<?php $this->endWidget('zii.widgets.jui.CJuiDialog'); ?>
