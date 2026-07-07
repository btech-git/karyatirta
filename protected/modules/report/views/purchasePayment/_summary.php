<?php
Yii::app()->clientScript->registerCss('_report', '
	.width1-1 { width: 20% }
	.width1-2 { width: 25% }
	.width1-3 { width: 40% }
        .width1-4 { width: 15% }
        
	.width2-1 { width: 15% }
	.width2-2 { width: 15% }
	.width2-3 { width: 20% }
	.width2-4 { width: 19% }
        .width2-6 { width: 5% }
        .width2-7 { width: 10% }
        .width2-8 { width: 15% }

');
?>

<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger">Laporan Pembayaran Pembelian (Detail)</div>
   <?php if ($startDate || $endDate) : ?>
        <div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($startDate))) . ' &nbsp;&ndash;&nbsp; ' . CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
    <?php endif; ?>
</div>

<br />

<table class="report">
    <tr id="header1">
        <th class="width1-1" style="text-align: left">Tanda Terima #</th>
        <th class="width1-2" style="text-align: left">Tanggal</th>
        <th class="width1-3" style="text-align: left">Supplier</th>
        <th class="width1-4" style="text-align: left">Tipe Pembayaran</th>

    </tr>	
    <tr id="header2">
        <td colspan="4">
            <table>
                <tr>
                    <th class="width2-1" style="text-align: left">Nomor Faktur</th>
                    <th class="width2-8" style="text-align: left">Tanggal Faktur</th>
                    <th class="width2-2" style="text-align: right">Jumlah</th>
                    <th class="width2-6" style="text-align: right"></th>
                    <th class="width2-7" style="text-align: right">Jumlah Bayar </th>
                    <th class="width2-4" style="text-align: right"></th>
<!--                    <th class="width2-3" style="text-align: left">Memo </th>-->
                </tr>
            </table>
        </td>
    </tr>
    <?php
    $grandTotal = 0.00;
    $grandTotalQuantity = 0;
    $grandPayment = 0;
    ?>
    <?php foreach ($purchasePaymentSummary->dataProvider->data as $header): ?>
        <tr class="items1">
            <td class="width1-1"><?php echo CHtml::encode($header->getCodeNumber(PurchasePaymentHeader::CN_CONSTANT)); ?></td>
            <td class="width1-2"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMM yyyy', strtotime($header->date))); ?></td>
            <td class="width1-3"><?php echo CHtml::encode(CHtml::value($header, 'supplier.company')); ?></td>
            <td class="width1-4"><?php echo CHtml::encode(CHtml::value($header, 'paymentType.name')); ?></td>
        </tr>
        <tr class="items2">
            <td colspan="4">
                <table>  
                    <?php foreach ($header->purchasePaymentDetails as $detail): ?>
                        <?php if ($detail->is_inactive == 0): ?>
                            <tr>
                                <td class="width2-1" style="text-align: left"><?php echo CHtml::encode(CHtml::value($detail, 'purchaseInvoiceHeader.supplier_invoice')); ?></td>
                                <td class="width2-8"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMM yyyy', strtotime($detail->purchaseInvoiceHeader->date))); ?></td>
                                <td class="width2-2" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'purchaseInvoiceHeader.grandTotal'))); ?></td>
                                <td class="width2-6" style="text-align: right"></td>
                                <td class="width2-7" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'amount'))); ?></td>
                                <td class="width2-4" style="text-align: right"></td>
            <!--                            <td class="width2-3" style="text-align: left"><?php echo CHtml::encode(CHtml::value($detail, 'memo')); ?></td>-->
                            </tr>
                        <?php endif; ?>
                    <?php endforeach; ?>
                    <tr>
                        <td class="width2-1" style="text-align: left"></td>
                        <td class="width2-8" style="text-align: right;font-weight: bold;">Total</td>
                        <td class="width2-2" style="text-align: right;border-top: 1px solid; font-weight: bold;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'totalInvoice'))); ?></td>
                        <td class="width2-6" style="text-align: right;font-weight: bold;">Total Bayar</td>
                        <td class="width2-7" style="text-align: right;border-top: 1px solid; font-weight: bold;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'totalPayment'))); ?></td>             
                        <td class="width2-4" style="text-align: right"></td>
    <!--                            <td class="width2-3" style="text-align: right"></td>-->
                    </tr>    

                </table>
            </td>
        </tr>
        <?php $grandTotal += $header->totalInvoice; ?>
        <?php $grandPayment += $header->totalPayment; ?>
    <?php endforeach; ?>

    <tr id="header2">
        <td colspan="4" style="border-bottom: 0px solid;">
            <table>
                <tr>
                    <td class="width2-1" style="text-align: left;border-bottom: 0px solid;"></td>
                    <td class="width2-8" style="text-align: right;font-weight: bold;border-bottom: 0px solid;">Total</td>
                    <td class="width2-2" style="text-align: right; font-weight: bold;border-bottom: 0px solid;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $grandTotal)); ?></td>
                    <td class="width2-6" style="text-align: right;font-weight: bold;border-bottom: 0px solid;">Total Bayar</td>
                    <td class="width2-7" style="text-align: right;font-weight: bold;border-bottom: 0px solid;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $grandPayment)); ?></td>             
                    <td class="width2-4" style="text-align: right;border-bottom: 0px solid;"></td>
<!--                    <td class="width2-3" style="text-align: right"></td>-->
                </tr>    

            </table>
        </td>
    </tr>








</table>