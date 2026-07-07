<?php
$this->breadcrumbs = array(
    'Sale Cheque' => array('create'),
    'View',
);
?>
<h1><?php echo $this->id . '/' . $this->action->id; ?></h1>

<?php
$this->widget('zii.widgets.CDetailView', array(
    'data' => $saleCheque,
    'attributes' => array(
        array(
            'label' => 'Sale Cheque #',
            'value' => $saleCheque->getCodeNumber(SaleCheque::CN_CONSTANT),
        ),
        array(
            'label' => 'Tanggal',
            'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", $saleCheque->date),
        ),
        array(
            'label' => 'Due Date',
            'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", $saleCheque->due_date),
        ),
        array(
            'label' => 'Purchase Invoice #',
            'value' => $saleCheque->purchaseInvoiceHeader->getCodeNumber(PurchaseInvoiceHeader::CN_CONSTANT),
        ),
        array(
            'label' => 'Tanggal Invoice',
            'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", $saleCheque->purchaseInvoiceHeader->date),
        ),
        array(
            'label' => 'Supplier',
            'value' => CHtml::encode(CHtml::value($saleCheque, 'purchaseInvoiceHeader.supplier.company')),
        ),
        array(
            'label' => 'Bank',
            'value' => CHtml::encode(CHtml::value($saleCheque, 'bank_name')),
        ),
        array(
            'label' => 'Giro #',
            'value' => CHtml::encode(CHtml::value($saleCheque, 'cheque_number')),
        ),
        array(
            'label' => 'Jumlah',
            'value' => CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($saleCheque, 'amount'))),
        ),
        array(
            'label' => 'Catatan',
            'value' => CHtml::encode(CHtml::value($saleCheque, 'note')),
        ),
    ),
));
?>

<br/>

<div id="link">
    <?php echo CHtml::link('Create', array('purchaseInvoiceHeaderList')); ?>
    <?php echo CHtml::link('Manage', array('admin')); ?>
    <?php echo CHtml::link('Edit', array('update', 'id' => $saleCheque->id)); ?>
</div>

<br/>

<?php if ((int)$saleCheque->admin_id_approval == null && ($saleCheque->admin_id != Yii::app()->user->id || Yii::app()->user->checkAccess('administrator'))): ?>
	<div>
		<?php echo CHtml::beginForm(); ?>
		<?php echo CHtml::submitButton('APPROVE', array('name' => 'Submit', 'class' => 'btn-approve', 'style' => 'bg-color:green')); ?>
		<?php echo CHtml::endForm(); ?>
	</div>
<?php endif; ?>