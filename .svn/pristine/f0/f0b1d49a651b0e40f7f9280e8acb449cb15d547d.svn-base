<?php
$this->breadcrumbs = array(
    'Sale Invoice' => array('/accounting/saleInvoice/create'),
    'View',
);
?>
<h1><?php echo $this->id . '/' . $this->action->id; ?></h1>

<?php if (Yii::app()->user->hasFlash('confirm')): ?>
    <div class="flash-success">
        <?php echo Yii::app()->user->getFlash('confirm'); ?>
    </div>
<?php endif; ?>

<?php
$this->widget('zii.widgets.CDetailView', array(
    'data' => $saleOrder,
    'attributes' => array(
        array(
            'label' => 'Faktur #',
            'value' => $saleOrder->getCodeNumber(SaleOrderHeader::CN_CONSTANT),
        ),
        array(
            'label' => 'Tanggal',
            'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", $saleOrder->date),
        ),
        array(
            'label' => 'Customer',
            'value' => $saleOrder->customer->company,
        ),
//        array(
//            'label' => 'Salesman',
//            'value' => $saleOrder->customer->employee->name,
//        ),
        array(
            'label' => 'PO #',
            'value' => $saleOrder->reference,
        ),
        array(
            'label' => 'Catatan',
            'value' => $saleOrder->note,
        ),
        array(
            'label' => 'Catatan Internal',
            'value' => $saleOrder->note_internal,
        ),
    ),
));
?>

<?php
$this->widget('zii.widgets.grid.CGridView', array(
    'id' => 'purchase-detail-grid',
    'dataProvider' => $detailsDataProvider,
    'columns' => array(
        'product_name: Nama Barang',
        'product.size: Ukuran',
        array(
            'header' => 'Jumlah',
            'value' => 'number_format($data->quantity, 0)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
        'product.unit.name: Satuan',
        array(
            'header' => 'Harga Satuan',
            'value' => 'number_format($data->memoUnitPrice, 2)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
        array(
            'header' => 'Diskon (%)',
            'value' => 'number_format($data->discount, 2)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
        array(
            'header' => 'Total',
            'value' => 'number_format($data->memoTotal, 2)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
    ),
));
?>

<table>
    <tr style="background-color: skyblue">
        <td style="text-align: right; width: 45%; font-weight: bold">Total:</td>
        <td style="text-align: right; font-weight: bold">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::encode(CHtml::value($saleOrder, 'quantityTotal')))); ?>
        </td>
        <td style="text-align: right; width: 28%; font-weight: bold">Sub Total:</td>
        <td style="text-align: right; font-weight: bold">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode(CHtml::value($saleOrder, 'memoSubTotal')))); ?>
        </td>
    </tr>

    <tr style="background-color: skyblue">
        <td colspan="3" style="font-weight: bold; width: 80%; text-align:right">DP</td>
        <td style="text-align: right; font-weight: bold">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode(CHtml::value($saleOrder, 'downpayment_value')))); ?>
        </td>
    </tr>

    <?php if ($saleOrder->is_tax): ?>
        <tr style="background-color: skyblue">
            <td colspan="3" style="text-align: right; width: 80%; font-weight: bold">PPN 10%</td>
            <td style="text-align: right; font-weight: bold">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode(CHtml::value($saleOrder, 'memoCalculatedTax')))); ?>
            </td>
        </tr>
    <?php endif; ?>

    <tr style="background-color: skyblue">
        <td colspan="3" style="text-align: right; width: 80%; font-weight: bold">Shipping Fee:</td>
        <td style="text-align: right; font-weight: bold">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode(CHtml::value($saleOrder, 'shipping_fee')))); ?>
        </td>
    </tr>

    <tr style="background-color: skyblue">
        <td colspan="3" style="font-weight: bold; width: 80%; text-align:right">Grand Total:</td>
        <td style="text-align: right; font-weight: bold">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode(CHtml::value($saleOrder, 'memoGrandTotal')))); ?>
        </td>
    </tr>

</table>

<div id="link">
    <?php echo CHtml::link('Create', array('create')); ?>
    <?php echo CHtml::link('Manage', array('admin')); ?>
    <?php echo CHtml::link('Edit', array('update', 'id' => $saleOrder->id)); ?>
	<?php echo CHtml::link('Print SJ', array('memoDelivery', 'id' => $saleOrder->id), array('target' => '_blank')); ?>
	<?php echo CHtml::link('Print Invoice', array('memoInvoice', 'id' => $saleOrder->id), array('target' => '_blank')); ?>
</div>

<?php
$this->widget('zii.widgets.grid.CGridView', array(
    'id' => 'payment-detail-grid',
    'dataProvider' => $paymentDetailsDataProvider,
    'columns' => array(
        array(
            'header' => 'Pembayaran #',
            'value' => '$data->salePaymentHeader->getCodeNumber(SalePaymentHeader::CN_CONSTANT)',
        ),
        array(
            'header' => 'Tanggal',
            'value' => 'Yii::app()->dateFormatter->format("d MMMM yyyy", $data->salePaymentHeader->date)',
        ),
        'salePaymentHeader.paymentType.name: Jenis Pembayaran',
        array(
            'header' => 'Jumlah',
            'value' => 'number_format($data->amount, 0)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
        'memo',
    ),
));
?>
