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
    <div style="font-size: larger">Laporan Penjualan (Summary)</div>
    <?php if ($startDate || $endDate) : ?>
        <div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($startDate))) . ' &nbsp;&ndash;&nbsp; ' . CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
    <?php endif; ?>
</div>

<br />

<table class="report">
    <tr id="header1">
        <th class="width1-2" style="text-align: left; border-bottom: 2px solid;">Penjualan #</th>
        <th class="width1-1" style="text-align: left; border-bottom: 2px solid;">Tanggal</th>
        <th class="width1-3" style="text-align: left; border-bottom: 2px solid;">Customer</th>
        <th class="width1-4" style="text-align: right; border-bottom: 2px solid;">PO #</th>
        <th class="width1-5" style="text-align: right; border-bottom: 2px solid;">Penjualan</th>
        <th class="width1-6" style="text-align: right; border-bottom: 2px solid;">HPP</th>
        <th class="width1-7" style="text-align: right; border-bottom: 2px solid;">Laba/Rugi</th>
        <th class="width1-8" style="text-align: right; border-bottom: 2px solid;">DP</th>
        <th class="width1-9" style="text-align: right; border-bottom: 2px solid;">P/L</th>
    </tr>	

    <?php 
    $grandTotal = 0; 
    $totalAveragePrice = 0; 
    $totalProfitLoss = 0;
    $totalDownpayment = 0;
    $totalProfitLossNoDownpayment = 0;
    ?>
    <?php foreach ($saleOrderSummary->dataProvider->data as $header): ?>
        <?php 
        $totalSales = CHtml::value($header, 'grand_total');
        $averagePrice = CHtml::value($header, 'totalAveragePurchasePrice'); 
        $profitLoss = CHtml::value($header, 'profitLoss'); 
        $downpayment = CHtml::value($header, 'downpayment_value');
        $profitLossNoDownpayment = CHtml::value($header, 'profitLossNoDownpayment'); 
        ?>
    
        <tr class="items1">
            <td class="width1-2"><?php echo CHtml::encode($header->getCodeNumber(SaleOrderHeader::CN_CONSTANT)); ?></td>
            <td class="width1-1"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMM yyyy', strtotime($header->date))); ?></td>
            <td class="width1-3"><?php echo CHtml::encode(CHtml::value($header, 'customer.company')); ?></td>
            <td class="width1-4" style="text-align: right">
                <?php echo CHtml::encode(CHtml::value($header, 'reference')); ?>
            </td>
            <td class="width1-5" style="text-align: right">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $totalSales)); ?>
            </td>
            <td class="width1-6" style="text-align: right">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $averagePrice)); ?>
            </td>
            <td class="width1-7" style="text-align: right">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $profitLoss)); ?>
            </td>
            <td class="width1-8" style="text-align: right">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $downpayment)); ?>
            </td>
            <td class="width1-9" style="text-align: right">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $profitLossNoDownpayment)); ?>
            </td>
        </tr>
        <?php 
        $grandTotal += $totalSales; 
        $totalAveragePrice += $averagePrice;
        $totalProfitLoss += $profitLoss;
        $totalDownpayment += $downpayment;
        $totalProfitLossNoDownpayment += $profitLossNoDownpayment;  
        ?>
    <?php endforeach; ?>
		
    <tr>
        <th colspan="4" style="text-align: right; border-top: 2px solid;">Total</th>
        <th class="width1-5" style="text-align: right; border-top: 2px solid;">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $grandTotal)); ?>
        </th>
        <th class="width1-6" style="text-align: right; border-top: 2px solid;">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $totalAveragePrice)); ?>
        </th>
        <th class="width1-7" style="text-align: right; border-top: 2px solid;">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $totalProfitLoss)); ?>
        </th>
        <th class="width1-8" style="text-align: right; border-top: 2px solid;">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $totalDownpayment)); ?>
        </th>
        <th class="width1-9" style="text-align: right; border-top: 2px solid;">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $totalProfitLossNoDownpayment)); ?>
        </th>
    </tr>
</table>