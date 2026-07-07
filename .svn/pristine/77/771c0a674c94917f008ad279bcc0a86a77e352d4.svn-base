<?php
$this->breadcrumbs = array(
	'Products'=>array('admin'),
	$model->name,
);

$this->menu = array(
//	array('label'=>'List Product', 'url'=>array('index')),
	array('label'=>'Create Product', 'url'=>array('create')),
	array('label'=>'Update Product', 'url'=>array('update', 'id'=>$model->id)),
//	array('label'=>'Delete Product', 'url'=>'#', 'linkOptions'=>array('submit'=>array('delete', 'id'=>$model->id), 'confirm'=>'Are you sure you want to delete this item?')),
	array('label'=>'Manage Product', 'url'=>array('admin')),
);
?>

<h1>View Product #<?php echo $model->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'id',
        array(
			'label' => 'Product Category',
			'value' => CHtml::encode(CHtml::value($model, 'productCategory.name')),
		),
		'code',
		'name',
		'size',
        array(
			'label' => 'Brand',
			'value' => CHtml::encode(CHtml::value($model, 'brand.name')),
		),
		'selling_price',
		'minimum_stock',
		array(
			'label' => 'Unit',
			'value' => CHtml::encode(CHtml::value($model, 'unit.name')),
		),
		'status',
	),
)); ?>
