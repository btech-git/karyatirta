<?php
Yii::app()->clientScript->registerCss('_report', '

	.width1-1 { width: 100% }
	
	.width2-1 { width: 15% }
	.width2-2 { width: 15% }
	.width2-3 { width: 15% }
	.width2-4 { width: 35% }
	.width2-5 { width: 20% }
	
');
$startDate = $startDate ? $startDate : date('Y-m-d');
$endDate = $endDate ? $endDate : date('Y-m-d');
?>

<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger">Laporan Penjualan By Customer</div>
    <div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($startDate))) . ' &nbsp;&ndash;&nbsp; ' . CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
</div>

<br />

<table class="report">
    <tr id="header1">
        <th class="width1-1" style="text-align: left">Customer</th>
    </tr>
    <tr id="header2">
        <td>
            <table>
                <tr>
                    <th class="width2-1" style="text-align: left">Tanggal</th>
                    <th class="width2-2" style="text-align: left">Faktur#</th>
                    <th class="width2-3" style="text-align: left">PO #</th>
                    <th class="width2-4" style="text-align: left">Catatan</th>
                    <th class="width2-5" style="text-align: right">Grand Total</th>

                </tr>
            </table>
        </td>
    </tr>	
    <?php $grandTotal = 0; ?>
    <?php foreach ($saleOrderByCustomerSummary->dataProvider->data as $header): ?>
        <tr class="items1">
            <td class="width1-1"><?php echo CHtml::encode(CHtml::value($header, 'company')); ?></td>
        </tr>
        <tr class="items2">
            <td>
                <table>
                    <?php $subGrandTotal = 0; ?>
                    <?php foreach ($header->saleOrderHeaders as $saleOrderHeader): ?>
                        <?php //if ($saleOrderHeader->is_inactive == 0 && $saleOrderHeader->date >= $startDate && $saleOrderHeader->date <= $endDate): ?>         
							<tr>
								<td class="width2-1" style="text-align: left;">
									<?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMM yyyy', CHtml::value($saleOrderHeader, 'date'))); ?>
								</td>
								<td class="width2-2">
									<?php echo CHtml::encode($saleOrderHeader->getCodeNumber(SaleOrderHeader::CN_CONSTANT)); ?>
								</td>
								<td class="width2-3" style="text-align: left">
									<?php echo CHtml::encode(CHtml::value($saleOrderHeader, 'reference')); ?>
								</td>
								<td class="width2-4" style="text-align: left">
									<?php echo CHtml::encode(CHtml::value($saleOrderHeader, 'note')); ?>
								</td>
								<td class="width2-5" style="text-align: right">
									<?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($saleOrderHeader, 'grand_total'))); ?>
								</td>
							</tr>
							<?php $subGrandTotal += $saleOrderHeader->grand_total; ?>
                        <?php //endif; ?>
                    <?php endforeach; ?>
                    <tr>
                        <td colspan="4" style="text-align: right">Total</td>
                        <td class="width2-5" style="text-align: right;border-top: 1px solid;">
							<?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $subGrandTotal)); ?>
						</td>
                    </tr>
                </table>
            </td>
        </tr>
        <?php $grandTotal += $subGrandTotal; ?>
    <?php endforeach; ?>
    <tr id="header1">
		<td style="text-align: right; font-size: larger; border-bottom: 0px solid; font-weight: bold">
			GRAND TOTAL : 
			<?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $grandTotal)); ?>
		</td>
    </tr>	 
</table>