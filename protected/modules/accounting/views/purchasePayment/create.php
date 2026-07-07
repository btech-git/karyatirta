<?php
$this->breadcrumbs = array(
    'Purchase Payment' => array('admin'),
    'Create',
);
?>

<h1>Pembayaran Pembelian</h1>

<?php echo $this->renderPartial('_form', array(
	'purchasePayment' => $purchasePayment, 
	'purchaseInvoice' => $purchaseInvoice, 
	'supplier' => $supplier, 
	'purchaseInvoiceDataProvider' => $purchaseInvoiceDataProvider, 
	'supplierDataProvider' => $supplierDataProvider,

)); ?>