<?php
Yii::app()->clientScript->registerCss('_report', '
	.width1-1 { width: 10% }
	.width1-2 { width: 10% }
	.width1-3 { width: 10% }
	.width1-4 { width: 10% }
	.width1-5 { width: 10% }
	.width1-6 { width: 5% }
');
?>

<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger">Laporan Sale Cheque (Summary)</div>
    <?php if ($startDate || $endDate) : ?>
        <div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($startDate))) . ' &nbsp;&ndash;&nbsp; ' . CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
    <?php endif; ?>
</div>

<br />

<table class="report">
    <tr id="header1">
        <th class="width1-1" style="text-align: left; border-bottom: 2px solid;">Sale Cheque #</th>
        <th class="width1-2" style="text-align: left; border-bottom: 2px solid;">Tanggal Chaque</th>
        <th class="width1-3" style="text-align: left; border-bottom: 2px solid;">Due Date</th>
        <th class="width1-4" style="text-align: left; border-bottom: 2px solid;">Purchase Invoice #</th>
        <th class="width1-5" style="text-align: left; border-bottom: 2px solid;">Supplier</th>
        <th class="width1-6" style="text-align: left; border-bottom: 2px solid;">Biro #</th>
        <th class="width1-7" style="text-align: right; border-bottom: 2px solid;">Jumlah</th>
    </tr>	

    <?php $grandTotal = 0;?>
    <?php foreach ($saleChequeSummary->dataProvider->data as $header): ?>
        
    <tr class="items1">
            <td class="width1-1"><?php echo CHtml::encode($header->getCodeNumber(SaleCheque::CN_CONSTANT)); ?></td>
            <td class="width1-2"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMM yyyy', strtotime($header->date))); ?></td>
            <td class="width1-3"><?php echo CHtml::encode(Yii::app()->dateFormatter->format("d MMMM yyyy", strtotime($header->due_date))) ?></td>
            <td class="width1-4"><?php echo CHtml::encode($header->getCodeNumber(PurchaseInvoiceHeader::CN_CONSTANT)); ?></td>
            <td class="width1-5"><?php echo CHtml::encode(CHtml::value($header, 'purchaseInvoiceHeader.supplier.company')); ?></td>
            <td class="width1-6"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'cheque_number'))); ?></td>
            <td class="width1-7" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'amount'))); ?></td>
    </tr>

     <?php $grandTotal += $header->amount; ?>
    
    <?php endforeach; ?>

    <tr>
        <th class="width1-1" style="text-align: left; border-top: 2px solid;"></th>
        <th class="width1-2" style="text-align: left; border-top: 2px solid;"></th>
        <th colspan="4" class="width1-3" style="text-align: right; border-top: 2px solid;">Total</th>
        <th class="width1-6" style="text-align: right; border-top: 2px solid;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $grandTotal)); ?></th>
    </tr>
</table>