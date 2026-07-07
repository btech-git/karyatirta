<?php
$this->breadcrumbs = array(
    'Purchase Invoice' => array('admin'),
    'Update',
);
?>

<h1>Revisi Faktur Pembelian Barang</h1>

<?php
echo $this->renderPartial('_form', array(
    'purchaseInvoice' => $purchaseInvoice,
    'product' => $product,
    'productDataProvider' => $productDataProvider,
    'customer' => $customer,

));
?>