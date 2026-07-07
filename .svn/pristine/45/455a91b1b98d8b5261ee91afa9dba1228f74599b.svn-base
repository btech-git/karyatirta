<h1>List Penerimaan Barang</h1>
<?php
$this->widget('zii.widgets.grid.CGridView', array(
    'id' => 'work-order-machining-grid',
    'dataProvider' => $receiveHeaderDataProvider,
    'filter' => $receiveHeader,
    'columns' => array(
        array(
            'name' => 'cn_ordinal',
            'header' => 'Penerimaan #',
            'filter' => '<div style="display: inline-block">' . CHtml::activeTextField($receiveHeader, 'cn_ordinal', array('maxLength' => 4, 'size' => 2)) . '</div>' .
            '<div style="display: inline-block"> &nbsp; /' . ReceiveHeader::CN_CONSTANT . '/ &nbsp; </div>' .
            '<div style="display: inline-block">' . CHtml::activeDropDownList($receiveHeader, 'cn_month', array(1 => 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'), array('empty' => '')) . '</div>' .
            '<div style="display: inline-block"> &nbsp; / &nbsp; </div>' .
            '<div style="display: inline-block">' . CHtml::activeTextField($receiveHeader, 'cn_year', array('maxLength' => 2, 'size' => 2)) . '</div>',
            'value' => '$data->getCodeNumber(ReceiveHeader::CN_CONSTANT)',
            'htmlOptions' => array('style' => 'width: 300px'),
        ),
        array(
            'header' => 'Tanggal',
            'name' => 'date',
            'filter' => false,
            'value' => 'Yii::app()->dateFormatter->format("d MMMM yyyy", $data->date)',
        ),
        array(
            'header' => 'PO #',
            'name' => 'purchaseHeaderId',
            'type' => 'raw',
            'filter' => '<div style="display: inline-block">' . CHtml::textField('PurchaseCnOrdinal', $purchaseCnOrdinal, array('maxLength' => 4, 'size' => 2)) . '</div>' .
            '<div style="display: inline-block"> &nbsp; /' . PurchaseHeader::CN_CONSTANT . '/ &nbsp; </div>' .
            '<div style="display: inline-block">' . CHtml::dropDownList('PurchaseCnMonth', $purchaseCnMonth, array(1 => 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'), array('empty' => '')) . '</div>' .
            '<div style="display: inline-block"> &nbsp; / &nbsp; </div>' .
            '<div style="display: inline-block">' . CHtml::textField('PurchaseCnYear', $purchaseCnYear, array('maxLength' => 2, 'size' => 2)) . '</div>',
            'value' => 'CHtml::link($data->purchaseHeader->getCodeNumber(PurchaseHeader::CN_CONSTANT), array("purchase/view", "id" => $data->purchase_header_id), array("target" => "_blank"))',
            'htmlOptions' => array('style' => 'width: 300px'),
        ),
        array(
            'header' => 'Supplier',
            'name' => 'supplierCompanyName',
            'filter' => CHtml::textField('SupplierCompany', $supplierCompany, array('maxLength' => 60, 'size' => 10)),
            'value' => 'CHtml::value($data, "purchaseHeader.supplier.company")',
        ),
        'supplier_delivery_number: SJ #',
        array(
            'header' => '',
            'type' => 'raw',
            'value' => 'CHtml::link("Create", array("create", "receiveHeaderId"=>$data->id))',
            'htmlOptions' => array(
                'style' => 'text-align: center;'
            ),
        ),
    ),
));
?>
