<?php
$this->breadcrumbs = array(
	'Deposit'=>array('admin'),
	'Create',
);
?>
<h1>Revisi Penerimaan Kas / Bank</h1>

<?php echo $this->renderPartial('_form', array( 
        'saleCheque' => $saleCheque,
        'supplier' => $supplier,
//        'supplierDataProvider' => $supplierDataProvider,
)); ?>