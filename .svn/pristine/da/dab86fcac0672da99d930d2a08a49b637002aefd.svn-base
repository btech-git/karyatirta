<?php
Yii::app()->clientScript->registerCss('_report', '
	.width1-1 { width: 20% }
	.width1-2 { width: 20% }
	.width1-3 { width: 40% }
	.width1-4 { width: 20% }

	.width2-1 { width: 25% }
	.width2-2 { width: 15% }
	.width2-3 { width: 10% }
	.width2-4 { width: 10% }
	.width2-5 { width: 15% }
	.width2-6 { width: 10% }
	.width2-7 { width: 15% }

');
?>

<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger">Laporan Penjualan (Detail)</div>
    <?php if ($startDate || $endDate) : ?>
        <div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($startDate))) . ' &nbsp;&ndash;&nbsp; ' . CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
    <?php endif; ?>
</div>

<br />

<table class="report">
    <tr id="header1">
        <th class="width1-1" style="text-align: left">Tanggal</th>
        <th class="width1-2" style="text-align: left">Penjualan #</th>
        <th class="width1-3" style="text-align: left">Customer</th>
        <th class="width1-4" style="text-align: left">PO #</th>

    </tr>	
    <tr id="header2">
        <td colspan="4">
            <table>
                <tr>
                    <th class="width2-1" style="text-align: left">Nama Barang</th>
                    <th class="width2-2" style="text-align: left">Size</th>
                    <th class="width2-3" style="text-align: right">Jumlah</th>
                    <th class="width2-4" style="text-align: right">Satuan </th>
                    <th class="width2-5" style="text-align: right">Harga Satuan </th>
                    <th class="width2-6" style="text-align: right">Diskon (%)</th>
                    <th class="width2-7" style="text-align: right">Total</th>

                </tr>
            </table>
        </td>
    </tr>
    <?php $grandTotal = 0.00; ?>
    <?php foreach ($saleOrderSummary->dataProvider->data as $header): ?>
        <tr class="items1">
            <td class="width1-1"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMM yyyy', strtotime($header->date))); ?></td>
            <td class="width1-2"><?php echo CHtml::encode($header->getCodeNumber(SaleOrderHeader::CN_CONSTANT)); ?></td>
            <td class="width1-3"><?php echo CHtml::encode(CHtml::value($header, 'customer.company')); ?></td>
            <td class="width1-4"><?php echo CHtml::encode(CHtml::value($header, 'reference')); ?></td>
        </tr>
        <tr class="items2">
            <td colspan="4">
                <table>  
                    <?php foreach ($header->saleOrderDetails as $detail): ?>
						<?php if ($detail->is_inactive == 0): ?>
							<tr>
								<td class="width2-1" style="text-align: left"><?php echo CHtml::encode(CHtml::value($detail, 'product.name')); ?></td>
								<td class="width2-2"><?php echo CHtml::encode(CHtml::value($detail, 'product.size')); ?></td>
								<td class="width2-3" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'quantity'))); ?></td>
								<td class="width2-4" style="text-align: right"><?php echo CHtml::encode(CHtml::value($detail, 'product.unit.name')); ?></td>
								<td class="width2-5" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'unit_price'))); ?></td>
								<td class="width2-6" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'discount'))); ?></td>
								<td class="width2-7" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'total'))); ?></td>
							</tr>
						<?php endif; ?>
                    <?php endforeach; ?>
                    <tr>
                        <td colspan="6" style="text-align: right;font-weight: bold;">Sub Total</td>
                        <td class="width2-7" style="text-align: right; border-top:1px solid;font-weight: bold;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'subTotal'))); ?></td>
                    </tr>
                    <?php if ($header->discount_value > 0): ?>
                        <tr>
                            <td colspan="6" style="text-align: right;font-weight: bold;">Diskon <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::encode(CHtml::value($header, 'discount_percentage')))); ?>%</td>
                            <td class="width2-7" style="text-align: right;font-weight: bold;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'discount_value'))); ?></td>
                        </tr>
                    <?php endif; ?>
                    <?php if ($header->shipping_fee > 0): ?>
                        <tr>
                            <td colspan="6" style="text-align: right;font-weight: bold;">Shipping Fee</td>
                            <td class="width2-7" style="text-align: right;font-weight: bold;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'shipping_fee'))); ?></td>
                        </tr>
                    <?php endif; ?>
                    <?php if ($header->is_tax): ?>
                        <tr>
                            <td colspan="6" style="text-align: right;font-weight: bold;">PPN 10%</td>
                            <td class="width2-7" style="text-align: right;font-weight: bold;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'calculatedTax'))); ?></td>
                        </tr>
                    <?php endif; ?>
                    <tr>
                        <td colspan="6" style="text-align: right;font-weight: bold;">Grand Total</td>
                        <td class="width2-7" style="text-align: right;border-top:1px solid;font-weight: bold;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'grand_total'))); ?></td>
                    </tr>
                    <?php if ($header->downpayment_value > 0): ?>
                        <tr>
                            <td colspan="6" style="text-align: right;font-weight: bold;">Uang Muka <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode(CHtml::value($header, 'downpayment_percentage')))); ?>%</td>
                            <td class="width2-7" style="text-align: right;font-weight: bold;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'downpayment_value'))); ?></td>
                        </tr>
                    <?php endif; ?>
                </table>
            </td>
        </tr>
        <?php $grandTotal += $header->grand_total; ?>
    <?php endforeach; ?>

    <tr>
        <td colspan="3" style="text-align: right; font-weight: bold;">TOTAL</td>
		<td class="width1-4" style="text-align: right;font-weight: bold;">
			<?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $grandTotal)); ?>
		</td>
    </tr>
</table>