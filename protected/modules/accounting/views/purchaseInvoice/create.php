<?php
$this->breadcrumbs = array(
    'Purchase Invoice' => array('admin'),
    'Create',
);
?>

<h1>Faktur Pembelian Barang</h1>

<?php
echo $this->renderPartial('_form', array(
    'purchaseInvoice' => $purchaseInvoice,
));
?>