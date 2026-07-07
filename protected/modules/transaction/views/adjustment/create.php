<?php
$this->breadcrumbs = array(
    'Adjustment' => array('admin'),
    'Create',
);
?>

<h1>Penyesuaian Stok Barang</h1>

<?php
echo $this->renderPartial('_form', array(
    'adjustment' => $adjustment,
    'product' => $product,
    'productDataProvider' => $productDataProvider,
    'productId' => $productId,
    'colorId' => $colorId,
    'productCategoryId' => $productCategoryId,
    'unitId' => $unitId,
    'sizeId' => $sizeId,
));