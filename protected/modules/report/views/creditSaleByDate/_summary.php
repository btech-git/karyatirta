<?php
Yii::app()->clientScript->registerCss('_report', '
	.width1-1 { width: 60% }
	.width1-2 { width: 40% }
    
    .width2-1 { width: 25% }
	.width2-2 { width: 25% }
    .width2-3 { width: 25% }
	.width2-4 { width: 25% }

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
        <th class="width1-2" style="text-align: right;border-bottom: 2px solid;" ></th>
    </tr>
    <tr id="header2">
        <td colspan="2">
            <table>
                <tr>
                    <th class="width2-1" style="text-align: left">Tanggal</th>
                    <th class="width2-2" style="text-align: left">Faktur #</th>
                    <th class="width2-3" style="text-align: right">Jumlah</th>
                    <th class="width2-4" style="text-align: left">Jatuh Tempo</th>
                </tr>
            </table>
        </td>
    </tr>
	<?php $grandTotalRemaining = 0.00; ?>
    <?php foreach ($customers as $customer): ?>
        <?php $receivableValue = $customer->getSaleReceivablesByDate($endDate); ?>
        <?php if ($receivableValue > 0.00): ?>
        <tr class="items1">
            <td class="width1-1"><?php echo CHtml::encode(CHtml::value($customer, 'company')); ?></td>
            <td class="width1-2" style="text-align: right">
				<?php //echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $receivableValue)); ?>
			</td>
        </tr>
        <tr class="items2">
            <td colspan="2">
                <table>
                    <?php $totalInvoice = 0; ?>
                    <?php foreach ($customer->saleOrderHeaders as $saleOrderHeader): ?>
                        <?php $remaining = $saleOrderHeader->getRemainingReceivableByDate($endDate); ?>
                        <?php if (CHtml::value($saleOrderHeader, 'date') <= $endDate && $saleOrderHeader->is_inactive == 0 && $remaining > 0): ?>
                            <tr>
                                <td class="width2-1" style="text-align: left">
                                    <?php echo CHtml::encode(Yii::app()->dateFormatter->format('d-MMM-yyyy', CHtml::value($saleOrderHeader, 'date'))); ?>
                                </td>
                                <td class="width2-2">
                                    <?php echo CHtml::encode($saleOrderHeader->getCodeNumber(SaleOrderHeader::CN_CONSTANT)); ?>
                                </td>
                                <td class="width2-3" style="text-align: right">
                                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $remaining)); ?>
                                </td>
                                <td class="width2-4">
                                    <?php echo CHtml::encode(Yii::app()->dateFormatter->format('d-MMM-yyyy', CHtml::value($saleOrderHeader, 'due_date'))); ?>
                                </td>
                            </tr>
                            <?php $totalInvoice += $remaining; ?>
                        <?php endif; ?>
                    <?php endforeach; ?>
                    <tr>
                        <td style="font-weight: bold; text-align: right; border-top: thin solid #222;" colspan="2">Total</td>
                        <td style="font-weight: bold; text-align: right; border-top: thin solid #222;">
                            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $totalInvoice)); ?>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
		<?php $grandTotalRemaining += $receivableValue; ?>
        <?php endif; ?>
    <?php endforeach; ?>
    <tr>
        <td class="width1-1" style="text-align: right;font-weight: bold; border-top: 2px solid;">Total</td>
        <td class="width1-2" style="text-align: right;font-weight: bold; border-top: 2px solid;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $grandTotalRemaining)); ?></td>
    </tr>
</table>