<?php
$this->breadcrumbs = array(
	'Tax Numbers'=>array('index'),
	'Create',
);

$this->menu = array(
	array('label'=>'List TaxNumber', 'url'=>array('index')),
	array('label'=>'Manage TaxNumber', 'url'=>array('admin')),
);
?>

<h1>Create TaxNumber</h1>

<?php echo $this->renderPartial('_form', array('model'=>$model)); ?>