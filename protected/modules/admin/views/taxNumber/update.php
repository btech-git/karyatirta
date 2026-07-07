<?php
$this->breadcrumbs = array(
//	'Tax Numbers'=>array('index'),
	$model->id=>array('view', 'id'=>$model->id),
	'Update',
);

$this->menu = array(
//	array('label'=>'List TaxNumber', 'url'=>array('index')),
//	array('label'=>'Create TaxNumber', 'url'=>array('create')),
	array('label'=>'View TaxNumber', 'url'=>array('view', 'id'=>$model->id)),
	array('label'=>'Manage TaxNumber', 'url'=>array('admin')),
);
?>

<h1>Update TaxNumber <?php echo $model->id; ?></h1>

<?php echo $this->renderPartial('_form', array('model'=>$model)); ?>