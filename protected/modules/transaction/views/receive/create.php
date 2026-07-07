<?php
$this->breadcrumbs = array(
	'Receive'=>array('admin'),
	'Create',
);
?>

<h1>Penerimaan Barang</h1>

<?php echo $this->renderPartial('_form', array(
	'receive'=>$receive,
	'purchaseHeader'=>$purchaseHeader,
	'purchaseHeaderDataProvider'=>$purchaseHeaderDataProvider,
//	'cnMonth' => strtoupper($cnMonth),
	'supplierCompany' => $supplierCompany,
));