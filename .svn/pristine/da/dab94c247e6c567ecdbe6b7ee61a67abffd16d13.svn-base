<?php
Yii::app()->clientScript->registerCss('_report', '
	.width1-1 { width: 23% }
	.width1-2 { width: 10% }
	.width1-3 { width: 10% }
	.width1-4 { width: 10% }
	.width1-5 { width: 13% }
	.width1-6 { width: 13% }
    .width1-7 { width: 13% }
    .width1-8 { width: 8% }
        
    @page {
        size:auto;
        margin: 0px 0px 0px 0px;
    }
');
?>

<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger">Piutang Penjualan</div>
    <div>per Tanggal <?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
</div>

<br />

<table class="report">
    <tr id="header1">
        <th class="width1-1" style="text-align: left;border-bottom: 2px solid;">Customer</th>
        <th class="width1-2" style="text-align: left;border-bottom: 2px solid;">Tanggal</th>
        <th class="width1-3" style="text-align: left;border-bottom: 2px solid;">Jatuh Tempo</th>
        <th class="width1-4" style="text-align: left;border-bottom: 2px solid;">Faktur #</th>
        <th class="width1-5" style="text-align: right;border-bottom: 2px solid;">Jumlah</th>
        <th class="width1-6" style="text-align: right;border-bottom: 2px solid;">Pelunasan</th>
        <th class="width1-7" style="text-align: right;border-bottom: 2px solid;">Sisa</th>
        <th class="width1-8" style="text-align: center;border-bottom: 2px solid;">Lama (hari)</th>
    </tr>

    <?php
    $totalSaleInvoice = 0;
    $grandTotalQuantity = 0;
    $grandTotalRemaining = 0;
    ?>
    <?php foreach ($creditSaleSummary->dataProvider->data as $header): ?>
        <?php $currentCustomer = null; ?>

        <?php
        $totalPerCustomer = 0;
        $totalRemaining = 0;
        $totalQuantity = 0;
        ?>
        <?php
        $saleOrderHeaders = $header->saleOrderHeaders;
        usort($saleOrderHeaders, function($a, $b) {
            return strtotime($a['date']) - strtotime($b['date']);
        });
        ?>
        <?php foreach ($saleOrderHeaders as $saleOrderHeader): ?>
            <?php if ($saleOrderHeader->is_inactive == 0): ?>

                <?php
                $checkEndDate = TRUE;
                if ($endDate) {
                    if ($saleOrderHeader->date <= $endDate)
                        $checkEndDate = TRUE;
                    else
                        $checkEndDate = FALSE;
                }
                ?>

                <?php if ($checkEndDate) : ?>
                    <?php if ($saleOrderHeader->totalRemaining > 0): ?>
                        <tr class="items1">
                            <td class="width1-1">
                                <?php if ($currentCustomer == null || $currentCustomer != $header->id): ?>
                                    <?php echo CHtml::encode(CHtml::value($header, 'company')); ?>
                                <?php endif; ?>
                            </td>
                            <td class="width1-2" style="text-align: left;">
                                <?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMM yyyy', CHtml::value($saleOrderHeader, 'date'))); ?>
                            </td>
                            <td class="width1-3" style="text-align: left;">
                                <?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMM yyyy', CHtml::value($saleOrderHeader, 'due_date'))); ?>
                            </td>
                            <td class="width1-4"> 
                                <?php echo CHtml::encode($saleOrderHeader->getCodeNumber(SaleOrderHeader::CN_CONSTANT)); ?>
                            </td>
                            <td class="width1-5" style="text-align: right">
                                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($saleOrderHeader, 'grand_total'))); ?>
                            </td>
                            <td class="width1-6" style="text-align: right">
                                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($saleOrderHeader, 'total_payment'))); ?>
                            </td>
                            <td class="width1-7" style="text-align: right;"> 
                                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($saleOrderHeader, 'totalRemaining'))); ?>
                            </td>
                            <td class="width1-8" style="text-align: center;"> 
                                <?php echo CHtml::encode(CHtml::value($saleOrderHeader, 'outstandingDays')); ?> 
                            </td>
                        </tr>   
                        <?php $currentCustomer = $header->id; ?>
                        <?php $totalPerCustomer += $saleOrderHeader->grandTotal; ?>
                        <?php $totalRemaining += $saleOrderHeader->totalRemaining; ?>
                        <?php $totalQuantity += $saleOrderHeader->getQuantityTotal(); ?>
                    <?php endif; ?>
                <?php endif; ?>
            <?php endif; ?>
        <?php endforeach; ?>
        <tr class="items1">
            <td style="text-align: right;border-bottom: 1px dotted; font-weight: bold" colspan="6">Total</td>
            <td class="width1-7" style="text-align: right;border-top:1px solid;border-bottom: 1px dotted; font-weight: bold"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $totalRemaining)); ?></td>
            <td style="text-align: left;border-bottom: 1px dotted"></td>
        </tr>   
        <?php $totalSaleInvoice += $totalPerCustomer; ?>
        <?php $grandTotalQuantity += $totalQuantity; ?>
        <?php $grandTotalRemaining += $totalRemaining; ?>
    <?php endforeach; ?>
    <tr id="header1">
        <th style="text-align: right" colspan="6">Grand Total</th>
        <th class="width1-7" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $grandTotalRemaining)); ?></th>
        <th class="width1-8"></th>
    </tr>
</table>
