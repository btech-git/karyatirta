 
<div class="form">

    <?php echo CHtml::beginForm(); ?>

    <div class="container">
        <div class="span-12">
           
            <div class="row">
                <?php echo CHtml::label('Tanggal', false); ?>
                <?php
                $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                    'model' => $transfer->header,
                    'attribute' => 'date',
                    // additional javascript options for the date picker plugin
                    'options' => array(
                        'dateFormat' => 'yy-mm-dd',
                    ),
                    'htmlOptions' => array(
                        'readonly' => true,
                    ),
                ));
                ?>
                <?php echo CHtml::error($transfer->header, 'date'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Gudang Asal', false); ?>
                <?php
                echo CHtml::activeDropDownList($transfer->header, 'warehouse_id_from', CHtml::listData(Warehouse::model()->findAll(), 'id', 'name'), array('empty' => '-- Pilih Warehouse --',
                    'onchange' => CHtml::ajax(array(
                        'type' => 'POST',
                        'url' => CController::createUrl('updateAllProduct', array('id' => $transfer->header->id)),
                        'update' => '#detail_div',
                    )),
                ));
                ?>
                <?php echo CHtml::error($transfer->header, 'warehouse_id_from'); ?>
            </div>
            <div class="row">
                <?php echo CHtml::label('Gudang Tujuan', false); ?>
                <?php echo CHtml::activeDropDownList($transfer->header, 'warehouse_id_to', CHtml::listData(Warehouse::model()->findAll(), 'id', 'name'), array('empty' => '-- Pilih Warehouse --')); ?>
                <?php echo CHtml::error($transfer->header, 'warehouse_id_to'); ?>
            </div>
        </div>

        <div class="span-12 last">
            <div class="row">
            </div>
            <div class="row">
                <?php echo CHtml::label('Catatan', ''); ?>
                <?php echo CHtml::activeTextArea($transfer->header, 'note', array('rows' => 5, 'cols' => 30)); ?>
                <?php echo CHtml::error($transfer->header, 'note'); ?>
            </div>
        </div>
    </div>

    <hr />

    <div class="row">
        <?php echo CHtml::button('Cari Barang', array('name' => 'Search', 'class' => 'btn_blue', 'onclick' => '$("#search-dialog").dialog("open"); return false;', 'onkeypress' => 'if (event.keyCode == 13) { $("#search-dialog").dialog("open"); return false; }')); ?>
        <?php echo CHtml::hiddenField('ProductId'); ?>
    </div>

    <div id="detail_div">
        <?php $this->renderPartial('_detail', array('transfer' => $transfer)); ?>
    </div>

    <div class="row buttons">
        <?php echo CHtml::submitButton('Submit', array('name' => 'Submit', 'confirm' => 'Are you sure you want to save?', 'class' => 'btn_blue')); ?>
    </div>

    <?php echo CHtml::endForm(); ?>

</div><!-- form -->

<div>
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
//        'selectionChanged' => 'js:function(id) {
//			$("#ProductId").val($.fn.yiiGridView.getSelection(id));
//			$("#search-dialog").dialog("close");
//			$.ajax({
//				type: "POST",
//				url: "' . CController::createUrl('ajaxHtmlAddProduct', array('id' => $transfer->header->id,)) . '",
//				data: $("form").serialize(),
//				success: function(html) { $("#detail_div").html(html); },
//			});
//		}',
        'columns' => array(
            array(
                'id' => 'selectedIds',
                'class' => 'CCheckBoxColumn',
                'selectableRows' => '50',
            ),
            'name',
            'size',
            array(
                'header' => 'Category',
                'name' => 'productCategoryName',
                'filter' => CHtml::dropDownList('ProductCategoryId', $productCategoryId, CHtml::listData(ProductCategory::model()->findAll(array('order' => 'name')), 'id', 'name'), array('empty' => '')),
                'value' => 'CHtml::value($data, "productCategory.name")',
            ),
        ),
    ));
    ?>
    <?php
    echo CHtml::ajaxSubmitButton('Add Product', CController::createUrl('ajaxHtmlAddProduct', array('id' => $transfer->header->id)), array(
        'type' => 'POST',
        'data' => 'js:$("form").serialize()',
        'success' => 'js:function(html) {
					$("#detail_div").html(html);
					$("#search-dialog").dialog("close");
				}'
    ));
    ?>

    <?php echo CHtml::endForm(); ?>
    <?php $this->endWidget('zii.widgets.jui.CJuiDialog'); ?>
</div>