<?php
$this->breadcrumbs = array(
	'PurchaseCurrency'=>array('admin'),
	'Create',
);
?>
	
<h1>Sale Cheque</h1>

<?php echo $this->renderPartial('_form', array( 
    'saleCheque' => $saleCheque,
    'supplier' => $supplier,
    'supplierDataProvider' => $supplierDataProvider,
)); ?>