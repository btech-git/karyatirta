<?php
$this->breadcrumbs = array(
    'SalePayment' => array('create'),
    'View',
);
?>
<h1>View Pembayaran Penjualan</h1>

<?php
$this->widget('zii.widgets.CDetailView', array(
    'data' => $salePayment,
    'attributes' => array(
        array(
            'label' => 'Tanda Terima #',
            'value' => $salePayment->getCodeNumber(SalePaymentHeader::CN_CONSTANT),
        ),
        array(
            'label' => 'Tanggal',
            'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::encode(CHtml::value($salePayment, 'date'))),
        ),
        array(
            'label' => 'Customer',
            'value' => CHtml::encode(CHtml::value($salePayment, 'customer.company')),
        ),
        array(
            'label' => 'Jenis Pembayaran',
            'value' => CHtml::encode(CHtml::value($salePayment, 'paymentType.name')),
        ),
        array(
            'label' => 'Catatan',
            'value' => CHtml::encode(CHtml::value($salePayment, 'note')),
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
            'name' => 'cn_ordinal',
            'header' => 'Penjualan #',
            'type' => 'raw',
            'value' => 'CHtml::link($data->saleOrderHeader->getCodeNumber(SaleOrderHeader::CN_CONSTANT), array("saleOrder/view", "id" => $data->sale_order_header_id), array("target" => "_blank"))',
            'htmlOptions' => array('style' => 'width: 200px'),
        ),
        array(
            'header' => 'Tanggal',
            'name' => 'date',
            'value' => 'Yii::app()->dateFormatter->format("d MMMM yyyy", 
				CHtml::encode(CHtml::value($data, "saleOrderHeader.date")))'
        ),
        array(
            'header' => 'Total Invoice',
            'value' => 'number_format(CHtml::encode(CHtml::value($data, "saleOrderHeader.grandTotalAfterDownpayment")), 2)',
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
        'memo: Memo',
    ),
));
?>

<table>
    <tr style="background-color: skyblue">
        <td style="font-weight: bold; text-align: right; width: 40%">TOTAL</td>
        <td style="font-weight: bold; text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $salePayment->totalInvoice)); ?></td>
        <td style="font-weight: bold; text-align: right; width: 20%">TOTAL Bayar</td>
        <td style="font-weight: bold; text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $salePayment->totalPayment)); ?></td>
        <td style="font-weight: bold; text-align: right; width: 20%">&nbsp;</td>
    </tr>
</table>

<div id="link">
    <?php echo CHtml::link('Create', array('create')); ?>
    <?php echo CHtml::link('Manage', array('admin')); ?>
    <?php echo CHtml::link('Edit', array('update', 'id' => $salePayment->id)); ?>
    <?php echo CHtml::link('Print', array('memo', 'id' => $salePayment->id), array('target' => '_blank')); ?>
</div>