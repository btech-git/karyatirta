<?php
Yii::app()->clientScript->registerCss('_report', '
	.width1-1 { width: 20% }
	.width1-2 { width: 20% }
	.width1-3 { width: 40% }
	.width1-4 { width: 20% }
	
	.width2-1 { width: 15% }
	.width2-2 { width: 15% }
	.width2-3 { width: 15% }
	.width2-4 { width: 15% }
	.width2-5 { width: 40% }

');
?>

<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger">Laporan Pembayaran Penjualan (Detail)</div>
    <?php if ($startDate || $endDate) : ?>
        <div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($startDate))) . ' &nbsp;&ndash;&nbsp; ' . CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
    <?php endif; ?>
</div>

<br />

<table class="report">
    <tr id="header1">
        <th class="width1-1" style="text-align: left">Tanggal</th>
        <th class="width1-2" style="text-align: left">Pembayaran #</th>
        <th class="width1-3" style="text-align: left">Customer</th>
        <th class="width1-4" style="text-align: left">Tipe Pembayaran</th>
    </tr>	
    <tr id="header2">
        <td colspan="4">
            <table>
                <tr>
                    <th class="width2-1" style="text-align: left">Nomor Faktur</th>
                    <th class="width2-2" style="text-align: left">Tanggal</th>
					<th class="width2-5" style="text-align: left">Memo </th>
                    <th class="width2-3" style="text-align: right">Jumlah Faktur</th>
                    <th class="width2-4" style="text-align: right">Jumlah Bayar </th>
                    
                </tr>
            </table>
        </td>
    </tr>
    <?php $grandTotalPayment = 0; ?>
    <?php foreach ($salePaymentSummary->dataProvider->data as $header): ?>
        <tr class="items1">
            <td class="width1-1"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMM yyyy', strtotime($header->date))); ?></td>
            <td class="width1-2"><?php echo CHtml::encode($header->getCodeNumber(SalePaymentHeader::CN_CONSTANT)); ?></td>
            <td class="width1-3"><?php echo CHtml::encode(CHtml::value($header, 'customer.company')); ?></td>
            <td class="width1-4"><?php echo CHtml::encode(CHtml::value($header, 'paymentType.name')); ?></td>
        </tr>
        <tr class="items2">
            <td colspan="4">
                <table>  
                    <?php foreach ($header->salePaymentDetails as $detail): ?>
                        <?php if ($detail->is_inactive == 0): ?>
                            <tr>
                                <td class="width2-1" style="text-align: left"><?php echo CHtml::encode($detail->saleOrderHeader->getCodeNumber(SaleOrderHeader::CN_CONSTANT)); ?></td>
                                <td class="width2-2"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMM yyyy', strtotime($detail->saleOrderHeader->date))); ?></td>
								<td class="width2-5" style="text-align: left"><?php echo CHtml::encode(CHtml::value($detail, 'memo')); ?></td>
                                <td class="width2-3" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'saleOrderHeader.grandTotalAfterDownpayment'))); ?></td>
                                <td class="width2-4" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'amount'))); ?></td>
								
                            </tr>
                        <?php endif; ?>
                    <?php endforeach; ?>

                    <tr>
                        <td colspan="3" style="text-align: right;font-weight: bold;">Total</td>
                        <td class="width2-3" style="text-align: right;border-top: 1px solid; font-weight: bold;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'totalInvoice'))); ?></td>
                        <td class="width2-4" style="text-align: right;border-top: 1px solid; font-weight: bold;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'totalPayment'))); ?></td>             
                    </tr>    

                </table>
            </td>
        </tr>
        <?php $grandTotalPayment += $header->totalPayment; ?>
    <?php endforeach; ?>

    <tr id="header1">
        <td colspan="3" style="border-bottom: 0px solid; text-align: right; font-weight: bold">Total Bayar</td>
		<td class="width1-4" style="text-align: right; font-weight: bold;border-bottom: 0px solid;">
			<?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $grandTotalPayment)); ?>
		</td>
    </tr>
</table>