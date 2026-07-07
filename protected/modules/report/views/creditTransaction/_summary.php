<?php
Yii::app()->clientScript->registerCss('_report', '
	.width1-1 { width: 60% }
	.width1-2 { width: 40% }
    
    .width2-1 { width: 25% }
	.width2-2 { width: 25% }
    .width2-3 { width: 25% }
	.width2-4 { width: 25% }

    .width3-1 { width: 25% }
	.width3-2 { width: 25% }
    .width3-3 { width: 25% }
	.width3-4 { width: 25% }

');

$endDateCurrent = $endDate ? $endDate : date('Y-m-d');
?>

<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger">Piutang Penjualan per Tanggal</div>
    <?php if ($endDate) : ?>
        <div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
    <?php endif; ?>
</div>

<br />

<table class="report">
    <tr id="header1">
        <th class="width1-1" style="text-align: left;border-bottom: 2px solid;" >Customer</th>
        <th class="width1-2" style="text-align: right;border-bottom: 2px solid;" >PIC</th>
    </tr>
    <tr id="header2">
        <td colspan="2">
            <table>
                <tr>
                    <th class="width2-1" style="text-align: left">Tanggal</th>
                    <th class="width2-2" style="text-align: left">Faktur #</th>
                    <th class="width2-3" style="text-align: left">Jatuh Tempo</th>
                    <th class="width2-4" style="text-align: right">Jumlah</th>
                </tr>
            </table>
        </td>
    </tr>
    <tr id="header2">
        <td colspan="2">
            <table>
                <tr>
                    <th class="width3-1" style="text-align: left">Tanggal</th>
                    <th class="width3-2" style="text-align: left">Pelunasan #</th>
                    <th class="width3-3" style="text-align: left">Memo</th>
                    <th class="width3-4" style="text-align: right">Jumlah</th>
                </tr>
            </table>
        </td>
    </tr>
	<?php //$grandTotalRemaining = 0.00; ?>
    <?php foreach ($creditTransactionSummary->dataProvider->data as $header): ?>
        <tr class="items1">
            <td class="width1-1"><?php echo CHtml::encode(CHtml::value($header, 'company')); ?></td>
            <td class="width1-2"><?php echo CHtml::encode(CHtml::value($header, 'name')); ?></td>
        </tr>
        <tr class="items2">
            <td colspan="2">
                <table>
                    <?php $totalInvoice = 0; ?>
                    <?php foreach ($header->saleOrderHeaders as $saleOrderHeader): ?>
                        <?php if ($saleOrderHeader->is_inactive == 0): ?> 
                            <tr>
                                <td class="width2-1" style="text-align: left">
                                    <?php echo CHtml::encode(Yii::app()->dateFormatter->format('d-MMM-yyyy', CHtml::value($saleOrderHeader, 'date'))); ?>
                                </td>
                                <td class="width2-2">
                                    <?php echo CHtml::encode($saleOrderHeader->getCodeNumber(SaleOrderHeader::CN_CONSTANT)); ?>
                                </td>
                                <td class="width2-3">
                                    <?php echo CHtml::encode(Yii::app()->dateFormatter->format('d-MMM-yyyy', CHtml::value($saleOrderHeader, 'due_date'))); ?>
                                </td>
                                <td class="width2-4" style="text-align: right">
                                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', 'grand_total')); ?>
                                </td>
                            </tr>
                        <?php endif; ?>
                    <?php endforeach; ?>
                    <tr>
                        <td style="font-weight: bold; text-align: right; border-top: thin solid #222;" colspan="3">Total Penjualan</td>
                        <td style="font-weight: bold; text-align: right; border-top: thin solid #222;">
                            <?php //echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $totalInvoice)); ?>
                        </td>
                    </tr>
                </table>
                
                <table>
                    <?php $totalPayment = 0; ?>
                    <?php foreach ($header->salePaymentHeaders as $salePaymentHeader): ?>
                        <?php foreach ($salePaymentHeader->salePaymentDetails as $salePaymentDetail): ?>
                            <?php if ($salePaymentDetail->is_inactive == 0): ?> 
                                <tr>
                                    <td class="width2-1" style="text-align: left">
                                        <?php echo CHtml::encode(Yii::app()->dateFormatter->format('d-MMM-yyyy', CHtml::value($salePaymentHeader, 'date'))); ?>
                                    </td>
                                    <td class="width2-2">
                                        <?php echo CHtml::encode($salePaymentHeader->getCodeNumber(SalePaymentHeader::CN_CONSTANT)); ?>
                                    </td>
                                    <td class="width2-3">
                                        <?php echo CHtml::encode(CHtml::value($salePaymentDetail, 'memo')); ?>
                                    </td>
                                    <td class="width2-4" style="text-align: right">
                                        <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($salePaymentDetail, 'amount'))); ?>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    <?php endforeach; ?>
                    <tr>
                        <td style="font-weight: bold; text-align: right; border-top: thin solid #222;" colspan="3">Total Pelunasan</td>
                        <td style="font-weight: bold; text-align: right; border-top: thin solid #222;">
                            <?php //echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $totalInvoice)); ?>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
		<?php //$grandTotalRemaining += $receivableValue; ?>
    <?php endforeach; ?>
    <tr>
        <td class="width1-1" style="text-align: right;font-weight: bold; border-top: 2px solid;">Total</td>
        <td class="width1-2" style="text-align: right;font-weight: bold; border-top: 2px solid;">
            <?php //echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $grandTotalRemaining)); ?>
        </td>
    </tr>
</table>