<?php
$this->breadcrumbs = array(
    'PurchasePayment' => array('create'),
    'View',
);
?>
<h1>View Pembayaran Pembelian</h1>

<?php
$this->widget('zii.widgets.CDetailView', array(
    'data' => $purchasePayment,
    'attributes' => array(
        array(
            'label' => 'Tanda Terima #',
            'value' => $purchasePayment->getCodeNumber(PurchasePaymentHeader::CN_CONSTANT),
        ),
        array(
            'label' => 'Tanggal',
            'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::encode(CHtml::value($purchasePayment, 'date'))),
        ),
        array(
            'label' => 'Supplier',
            'value' => CHtml::encode(CHtml::value($purchasePayment, 'supplier.company')),
        ),
        array(
            'label' => 'Jenis Pembayaran',
            'value' => CHtml::encode(CHtml::value($purchasePayment, 'paymentType.name')),
        ),
        array(
            'label' => 'Catatan',
            'value' => CHtml::encode(CHtml::value($purchasePayment, 'note')),
        ),
    ),
));
?>

<?php
$this->widget('zii.widgets.grid.CGridView', array(
    'id' => 'purchaseReceipt-detail-grid',
    'dataProvider' => $detailsDataProvider,
    'columns' => array(
        array(
            'name' => 'supplier_invoice',
            'header' => 'Invoice Pembelian #',
            'value' => '$data->purchaseInvoiceHeader->getCodeNumber(PurchaseInvoiceHeader::CN_CONSTANT)',
        ),
        array(
            'header' => 'Tanggal',
            'name' => 'date',
            'value' => 'Yii::app()->dateFormatter->format("d MMMM yyyy", 
				CHtml::encode(CHtml::value($data, "purchaseInvoiceHeader.date")))'
        ),
        array(
            'header' => 'Total Invoice',
            'value' => 'number_format(CHtml::encode(CHtml::value($data, "purchaseInvoiceHeader.grandTotal")), 2)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
        array(
            'header' => 'Jumlah',
            'value' => 'number_format(CHtml::encode(CHtml::value($data, "amount")), 2)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
    ),
));
?>

<table>
    <tr style="background-color: skyblue">
        <td style="font-weight: bold; text-align: right; width: 40%">TOTAL</td>
        <td style="font-weight: bold; text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchasePayment->totalInvoice)); ?></td>
        <td style="font-weight: bold; text-align: right; width: 20%">TOTAL Bayar</td>
        <td style="font-weight: bold; text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchasePayment->totalPayment)); ?></td>
        <td style="font-weight: bold; text-align: right; width: 20%">&nbsp;</td>
    </tr>
</table>

<div id="link">
    <?php echo CHtml::link('Create', array('create')); ?>
    <?php echo CHtml::link('Manage', array('admin')); ?>
    <?php echo CHtml::link('Edit', array('update', 'id' => $purchasePayment->id)); ?>
    <?php echo CHtml::link('Print', array('memo', 'id' => $purchasePayment->id), array('target' => '_blank')); ?>
</div>