<?php
$this->breadcrumbs=array(
	'Transfer'=>array('/transaction/transfer/create'),
	'View',
);?>
<h1><?php echo $this->id . '/' . $this->action->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$transfer,
	'attributes'=>array(
		array(
			'label'=>'Transfer #',
			'value'=>$transfer->getCodeNumber(TransferHeader::CN_CONSTANT),
		),
		array(
			'label' => 'Tanggal',
			'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", $transfer->date),
		),
		array(
			'label'=>'Gudang Asal',
			'value'=>CHtml::encode(CHtml::value($transfer, 'warehouseIdFrom.name')),
		),
		array(
			'label'=>'Gudang Tujuan',
			'value'=>CHtml::encode(CHtml::value($transfer, 'warehouseIdTo.name')),
		),
		array(
			'label'=>'Catatan',
			'value'=>$transfer->note,
		),
	),
)); ?>

<?php $this->widget('zii.widgets.grid.CGridView', array(
	'id'=>'transfer-detail-grid',
	'dataProvider'=>new CArrayDataProvider($transfer->transferDetails),
	'columns'=>array(
		'product.name: Nama Barang',
		'product.size: Ukuran',
		array(
			'header'=>'Jumlah',
			'value'=>'number_format($data->quantity, 0)',
			'htmlOptions'=>array(
				'style'=>'text-align: right',
			),
		),
		'product.unit.name: Satuan',
		array(
			'header'=>'Harga',
			'value'=>'number_format(CHtml::encode(CHtml::value($data, "unit_price")), 2)',
			'htmlOptions'=>array(
				'style'=>'text-align: right',
			),
		),
		array(
			'header'=>'Total',
			'value'=>'number_format(CHtml::encode(CHtml::value($data, "total")), 2)',
			'htmlOptions'=>array(
					'style'=>'text-align: right',
			),
		),
	),
)); ?>
<table>
	<tr style="background-color: skyblue">
            <td style="text-align: right; width: 55%; font-weight: bold">Total:</td>
        <td style="text-align: right; font-weight: bold">
			<?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', 
				CHtml::encode(CHtml::value($transfer, 'quantityTotal')))); ?>
        </td>
        <td style="text-align: right; width: 30%; font-weight: bold">Sub Total:</td>
        <td style="text-align: right; font-weight: bold">
			<?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', 
				CHtml::encode(CHtml::value($transfer, 'subTotal')))); ?>
        </td>
    </tr>
</table>
<div id="link">
	<?php echo CHtml::link('Create', array('create')); ?>
	<?php echo CHtml::link('Print', array('memo', 'id'=>$transfer->id), array('target'=>'_blank')); ?>
</div>