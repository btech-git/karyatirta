<?php
Yii::app()->clientScript->registerCss('_report', '
	.width1-1 { width: 10% }
	.width1-2 { width: 10% }
	.width1-3 { width: 20% }
	.width1-4 { width: 10% }
	.width1-5 { width: 10% }
	.width1-6 { width: 10% }
	.width1-7 { width: 10% }
	.width1-8 { width: 10% }
	.width1-9 { width: 10% }
');
?>

<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger">Laporan Penjualan Indent (Summary)</div>
    <?php if ($startDate || $endDate) : ?>
        <div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($startDate))) . ' &nbsp;&ndash;&nbsp; ' . CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
    <?php endif; ?>
</div>

<br />

<table class="report">
    <tr id="header1">
        <th class="width1-1" style="text-align: left; border-bottom: 2px solid;">Tanggal PO</th>
        <th class="width1-2" style="text-align: left; border-bottom: 2px solid;">Order Indent #</th>
        <th class="width1-3" style="text-align: left; border-bottom: 2px solid;">Customer</th>
        <th class="width1-8" style="text-align: right; border-bottom: 2px solid;">Grand Total</th>
    </tr>	

    <?php $grandTotal = 0; $grandSubTotal = 0; ?>
    <?php foreach ($saleIndentSummary->dataProvider->data as $header): ?>
        
    <tr class="items1">
            <td class="width1-1"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMM yyyy', strtotime($header->date))); ?></td>
            <td class="width1-2"><?php echo CHtml::encode($header->getCodeNumber(SaleIndentHeader::CN_CONSTANT)); ?></td>
            <td class="width1-3"><?php echo CHtml::encode(CHtml::value($header, 'customer.company')); ?></td>
            <td class="width1-8" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'grandTotal'))); ?></td>
    </tr>
        <?php $grandTotal += $header->grandTotal; ?>
        <?php $grandSubTotal += $header->subTotal; ?>

    <?php endforeach; ?>

    <tr>
        <th class="width1-1" style="text-align: left; border-top: 2px solid;"></th>
        <th class="width1-2" style="text-align: left; border-top: 2px solid;"></th>
        <th colspan="1" class="width1-3" style="text-align: right; border-top: 2px solid;">Total</th>
        <th class="width1-4" style="text-align: right; border-top: 2px solid;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $grandTotal)); ?></th>
    </tr>
</table>