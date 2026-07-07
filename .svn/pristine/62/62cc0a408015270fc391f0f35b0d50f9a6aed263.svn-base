<?php
Yii::app()->clientScript->registerCss('_report', '
	.width1-1 { width: 15% }
	.width1-2 { width: 15% }
	.width1-3 { width: 50% }
	.width1-4 { width: 20% }
');
?>

<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger">Laporan Faktur Pembelian (Summary)</div>
    <?php if ($startDate || $endDate) : ?>
        <div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($startDate))) . ' &nbsp;&ndash;&nbsp; ' . CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
    <?php endif; ?>
</div>

<br />

<table class="report">
    <tr id="header1">
        <th class="width1-1" style="text-align: left; border-bottom: 2px solid;">Tanggal Faktur</th>
        <th class="width1-2" style="text-align: left; border-bottom: 2px solid;">Faktur Supplier #</th>
        <th class="width1-3" style="text-align: left; border-bottom: 2px solid;">Supplier</th>
        <th class="width1-4" style="text-align: right; border-bottom: 2px solid;">Grand Total</th>
    </tr>	

    <?php $grandTotal = 0.00; ?>
    
    <?php foreach ($purchaseInvoiceSummary->dataProvider->data as $header): ?>
        <tr class="items1">
            <td class="width1-1"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMM yyyy', strtotime($header->date))); ?></td>
            <td class="width1-2"><?php echo CHtml::encode(CHtml::value($header, 'supplier_invoice')); ?></td>
            <td class="width1-3"><?php echo CHtml::encode(CHtml::value($header, 'supplier.company')); ?></td>
            <td class="width1-4" style="text-align: right">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'grand_total'))); ?>
            </td>
        </tr>
        <?php $grandTotal += $header->grand_total; ?>
    <?php endforeach; ?>

    <tr>
        <th colspan="3" style="text-align: right; border-top: 2px solid;">Total</th>
        <th class="width1-4" style="text-align: right; border-top: 2px solid;">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $grandTotal)); ?>
        </th>
    </tr>
</table>