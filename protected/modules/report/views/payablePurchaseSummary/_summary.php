<?php
Yii::app()->clientScript->registerCss('_report', '
	.width1-1 { width: 40% }
	.width1-2 { width: 15% }
	.width1-3 { width: 15% }
        .width1-4 { width: 15% }
	.width1-5 { width: 15% }
');
?>

<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger">Hutang Pembelian (Summary)</div>
    <div>Per Tanggal <?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
</div>

<br />

<table class="report">
    <tr id="header1">
        <th class="width1-1" style="text-align: left;border-bottom: 2px solid;" rowspan="2">Supplier</th>
        <th class="width1-2" style="text-align: right;border-bottom: 2px solid;" rowspan="2">Total</th>
        <th style="text-align: center; border-bottom: 1px" colspan="3">Lama Piutang (hari)</th>
    </tr>

    <tr id="header1">
        <th class="width1-3" style="text-align: right;border-bottom: 2px solid;">1-30</th>
        <th class="width1-4" style="text-align: right;border-bottom: 2px solid;">31-60</th>
        <th class="width1-5" style="text-align: right;border-bottom: 2px solid;">61+</th>
    </tr>

    <?php
    $totalPurchaseInvoice = 0;
    $grandTotalQuantity = 0;
    $grandTotalRemaining = 0;
    $grandTotalAging1 = 0;
    $grandTotalAging2 = 0;
    $grandTotalAging3 = 0;
    ?>
    <?php foreach ($payablePurchaseSummary->dataProvider->data as $header): ?>
        <tr class="items1">
            <td class="width1-1"><?php echo CHtml::encode(CHtml::value($header, 'company')); ?></td>

            <?php
            $totalPerSupplier = 0;
            $totalRemaining = 0;
            $totalQuantity = 0;
            ?>
            <?php foreach ($header->purchaseInvoiceHeaders as $purchaseInvoiceHeader): ?>
                <?php //$temp = $purchaseInvoiceHeader->totalRemaining; ?>
                <?php if ($purchaseInvoiceHeader->totalRemaining > 0 && $purchaseInvoiceHeader->is_inactive == 0): ?>               

                    <?php
                    $checkEndDate = TRUE;
                    if ($endDate) {
                        if ($purchaseInvoiceHeader->date <= $endDate)
                            $checkEndDate = TRUE;
                        else
                            $checkEndDate = FALSE;
                    }
                    ?>

                    <?php if ($checkEndDate) : ?>
                        <?php $totalPerSupplier += $purchaseInvoiceHeader->grandTotal; ?>
                        <?php $totalRemaining += $purchaseInvoiceHeader->totalRemaining; ?>
                        <?php $totalQuantity += $purchaseInvoiceHeader->subTotalQuantity; ?>
                    <?php endif; ?>
                <?php endif; ?>
            <?php endforeach; ?>

            <td class="width1-2" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $totalRemaining)); ?></td>
            <td class="width1-3" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $header->aging1)); ?></td>
            <td class="width1-4" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $header->aging2)); ?></td>
            <td class="width1-5" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $header->aging3)); ?></td>

        </tr>
        <?php $grandTotalAging1 += $header->aging1; ?>
        <?php $grandTotalAging2 += $header->aging2; ?>
        <?php $grandTotalAging3 += $header->aging3; ?>
        <?php //$totalPurchaseInvoice += $totalPerSupplier; ?>
        <?php //$grandTotalQuantity += $totalQuantity; ?>
        <?php $grandTotalRemaining += $totalRemaining; ?>
    <?php endforeach; ?>

    <tr>
        <td class="width1-1" style="text-align: right;font-weight: bold; border-top: 2px solid;">Total</td>
        <td class="width1-2" style="text-align: right;font-weight: bold; border-top: 2px solid;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $grandTotalRemaining)); ?></td>
        <td class="width1-3" style="text-align: right;font-weight: bold; border-top: 2px solid;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $grandTotalAging1)); ?></td>
        <td class="width1-4" style="text-align: right;font-weight: bold; border-top: 2px solid;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $grandTotalAging2)); ?></td>
        <td class="width1-5" style="text-align: right;font-weight: bold; border-top: 2px solid;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $grandTotalAging3)); ?></td>
    </tr>

</table>