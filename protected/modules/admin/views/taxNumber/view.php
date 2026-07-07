<?php
$this->breadcrumbs = array(
	'Tax Numbers'=>array('admin'),
	$model->id,
);

$this->menu = array(
//	array('label'=>'List TaxNumber', 'url'=>array('index')),
	array('label'=>'Create TaxNumber', 'url'=>array('create')),
	array('label'=>'Update TaxNumber', 'url'=>array('update', 'id'=>$model->id)),
//	array('label'=>'Delete TaxNumber', 'url'=>'#', 'linkOptions'=>array('submit'=>array('delete', 'id'=>$model->id), 'confirm'=>'Are you sure you want to delete this item?')),
	array('label'=>'Manage TaxNumber', 'url'=>array('admin')),
);
?>

<h1>View TaxNumber #<?php echo $model->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'code_number',
	),
)); ?>
