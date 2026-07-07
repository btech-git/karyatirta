<?php
Yii::app()->clientScript->registerCss('_report', '
	.width1-1 { width: 35%; border-right: 2px solid #555; border-left: 2px solid #555;}
	.width1-2 { width: 10%; border-right: 2px solid #555; }
    .width1-3 { width: 10%; border-right: 2px solid #555; }
	.width1-4 { width: 10%; border-right: 2px solid #555; }
	.width1-5 { width: 15%;border-right: 2px solid #555; }
    .width1-6 { width: 10%;border-right: 2px solid #555; }
    .width1-7 { width: 10%; border-right: 2px solid #555; }
');
?>

<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger">Laporan Stok Barang</div>
</div>

<br />

<table class="report">
    <tr id="header1">
        <th class="width1-1" style="text-align: left; border-bottom: 2px solid #555;">Product Name</th>
        <th class="width1-2" style="text-align: left; border-bottom: 2px solid #555;">Size</th>
        <th class="width1-3" style="text-align: left; border-bottom: 2px solid #555;">Merk</th>
        <th class="width1-4" style="text-align: right; border-bottom: 2px solid #555;">Stock</th>
        <th class="width1-5" style="text-align: right; border-bottom: 2px solid #555;">Value</th>
        <th class="width1-6" style="text-align: right; border-bottom: 2px solid #555;">Satuan</th>
        <th class="width1-7" style="text-align: left; border-bottom: 2px solid #555;">Category</th>
    </tr>

    <?php foreach ($stockCheckSummary->dataProvider->data as $product): ?>
        <tr class="items1">
            <td class="width1-1" style="border-bottom: 1px solid #555;">
                <?php echo CHtml::encode(CHtml::value($product, 'name')); ?>
            </td>
            <td class="width1-2" style="border-bottom: 1px solid #555;">
                <?php echo CHtml::encode(CHtml::value($product, 'size')); ?>
            </td>
            <td class="width1-3" style="border-bottom: 1px solid #555;">
                <?php echo CHtml::encode(CHtml::value($product, 'brand.name')); ?>
            </td>
            <td class="width1-4" style="text-align: right; border-bottom: 1px solid #555; ">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format("#,##0", $product->inventoryStock)); ?>
            </td>
            <td class="width1-5" style="text-align: right; border-bottom: 1px solid #555; ">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format("#,##0", $product->inventoryStockValue));     ?>
            </td>
            <td class="width1-6" style="border-bottom: 1px solid #555;text-align: right;">
                <?php echo CHtml::encode(CHtml::value($product, 'unit.name')); ?>
            </td>
            <td class="width1-7" style="border-bottom: 1px solid #555;">
                <?php echo CHtml::encode(CHtml::value($product, 'productCategory.name')); ?>
            </td>
        </tr>
    <?php endforeach; ?>
</table>