<?php
$this->breadcrumbs = array(
    'Sale Downpayment' => array('create'),
    'View',
);
?>
<h1><?php echo $this->id . '/' . $this->action->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
    'data' => $saleDownpayment,
    'attributes' => array(
        array(
            'label' => 'Sale Downpayment #',
            'value' => $saleDownpayment->getCodeNumber(SaleDownpayment::CN_CONSTANT),
        ),
        array(
            'label' => 'Tanggal',
            'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", $saleDownpayment->date),
        ),
        'customer.company',
        array(
            'label' => 'Jumlah',
            'value' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($saleDownpayment, 'amount'))),
        ),
        array(
            'label' => 'Akun',
            'value' => CHtml::encode(CHtml::value($saleDownpayment, 'account.name')),
        ),
        array(
            'label' => 'Jenis Pembayaran',
            'value' => CHtml::encode(CHtml::value($saleDownpayment, 'paymentType.name')),
        ),
        array(
            'label' => 'Bank',
            'value' => CHtml::encode(CHtml::value($saleDownpayment, 'bank_name')),
        ),
        array(
            'label' => 'Cek / Giro #',
            'value' => CHtml::encode(CHtml::value($saleDownpayment, 'cheque_number')),
        ),
        array(
            'label' => 'Catatan',
            'value' => CHtml::encode(CHtml::value($saleDownpayment, 'note')),
        ),
    ),
)); ?>

<br/>

<div id="link">
    <?php echo CHtml::link('Create', array('create')); ?>
    <?php echo CHtml::link('Manage', array('admin')); ?>
    <?php echo CHtml::link('Edit', array('update', 'id' => $saleDownpayment->id)); ?>
    <?php echo CHtml::link('Print', array('memo', 'id' => $saleDownpayment->id), array('target' => '_blank')); ?>
</div>
