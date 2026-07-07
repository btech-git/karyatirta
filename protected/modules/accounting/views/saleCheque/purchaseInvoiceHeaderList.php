<h1>List Faktur Pembelian</h1>
<?php
$this->widget('zii.widgets.grid.CGridView', array(
    'id' => 'delivery-grid',
    'dataProvider' => $purchaseInvoiceHeaderDataProvider,
    'filter' => $purchaseInvoiceHeader,
    'columns' => array(
        array(
            'name' => 'cn_ordinal',
            'header' => 'Faktur #',
            'filter' => '<div style="display: inline-block">' . CHtml::activeTextField($purchaseInvoiceHeader, 'cn_ordinal', array('maxLength' => 4, 'size' => 2)) . '</div>' .
            '<div style="display: inline-block"> &nbsp; /' . PurchaseInvoiceHeader::CN_CONSTANT . '/ &nbsp; </div>' .
            '<div style="display: inline-block">' . CHtml::activeDropDownList($purchaseInvoiceHeader, 'cn_month', array(1 => 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'), array('empty' => '')) . '</div>' .
            '<div style="display: inline-block"> &nbsp; / &nbsp; </div>' .
            '<div style="display: inline-block">' . CHtml::activeTextField($purchaseInvoiceHeader, 'cn_year', array('maxLength' => 2, 'size' => 2)) . '</div>',
            'value' => '$data->getCodeNumber(PurchaseInvoiceHeader::CN_CONSTANT)',
            'htmlOptions' => array('style' => 'width: 300px'),
        ),
        array(
            'header' => 'Tanggal',
            'name' => 'date',
            'filter' => false, //CHtml::activeTextField($deliveryHeader, 'date'),
            'value' => 'Yii::app()->dateFormatter->format("d MMMM yyyy", $data->date)',
        ),
        array(
            'header' => 'Jatuh Tempo',
            'name' => 'date',
            'filter' => false, //CHtml::activeTextField($deliveryHeader, 'date'),
            'value' => 'Yii::app()->dateFormatter->format("d MMMM yyyy", $data->due_date)',
        ),
        array(
            'header' => 'Supplier',
            'filter' => false,//CHtml::activeTextField($saleInvoice, 'supplier.company'),
            'value' => 'CHtml::encode(CHtml::value($data, "supplier.company"))',
        ),
//		array(
//            'header' => 'Penerimaan #',
//            'value' => 'CHtml::encode($data->saleOrderHeader->getCodeNumber(SaleOrderHeader::CN_CONSTANT))',
//        ),
        array(
            'header' => '',
            'type' => 'raw',
            'value' => 'CHtml::link("Create", array("create", "purchaseInvoiceHeaderId"=>$data->id))',
            'htmlOptions' => array(
                'style' => 'text-align: center;'
            ),
        ),
    ),
));
?>
