<?php
$this->breadcrumbs = array(
    'Purchase Payment' => array('admin'),
    'Create',
);
?>

<h1>Revisi Pembayaran Pembelian</h1>

<?php
echo $this->renderPartial('_form', array(
    'purchasePayment' => $purchasePayment,
    'purchaseInvoice' => $purchaseInvoice, 
    'purchaseInvoiceDataProvider' => $purchaseInvoiceDataProvider, 
));
?>