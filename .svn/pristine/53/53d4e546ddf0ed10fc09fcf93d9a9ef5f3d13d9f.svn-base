<?php
Yii::app()->clientScript->registerCss('_report', '
	.width1-1 { width: 20% }
	.width1-2 { width: 15% }
	.width1-3 { width: 15% }
	.width1-3 { width: 50% }

	.width2-1 { width: 27% }
	.width2-2 { width: 10% }
	.width2-3 { width: 12% }
	.width2-4 { width: 10% }
    .width2-5 { width: 10% }
    .width2-6 { width: 12% }
    .width2-7 { width: 7% }
    .width2-8 { width: 12% }

');
?>

<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger">Laporan Faktur Pembelian (Detail)</div>
    <?php if ($startDate || $endDate) : ?>
        <div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($startDate))) . ' &nbsp;&ndash;&nbsp; ' . CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
    <?php endif; ?>
</div>

<br />

<table class="report">
    <tr id="header1">
        <th class="width1-1" style="text-align: left">Supplier</th>
        <th class="width1-2" style="text-align: left">Tanggal Faktur</th>
        <th class="width1-3" style="text-align: left">Faktur Supplier #</th>
        <th class="width1-4" style="text-align: left">Catatan</th>
    </tr>	
    <tr id="header2">
        <td colspan="4">
            <table>
                <tr>
                    <th class="width2-1" style="text-align: left">Nama Barang</th>
                    <th class="width2-2" style="text-align: left">Size</th>
                    <th class="width2-3" style="text-align: left">Merk</th>
                    <th class="width2-4" style="text-align: right">Jumlah</th>
                    <th class="width2-5" style="text-align: right">Satuan </th>
                    <th class="width2-6" style="text-align: right">Harga Satuan </th>
                    <th class="width2-7" style="text-align: right">Disc (%)</th>
                    <th class="width2-8" style="text-align: right">Total</th>
                </tr>
            </table>
        </td>
    </tr>
    <?php $grandTotal = 0.00;
    $grandTotalQuantity = 0; ?>
    <?php foreach ($purchaseInvoiceSummary->dataProvider->data as $header): ?>
        <tr class="items1">
            <td class="width1-1"><?php echo CHtml::encode(CHtml::value($header, 'supplier.company')); ?></td>
            <td class="width1-2"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMM yyyy', strtotime($header->date))); ?></td>
            <td class="width1-3"><?php echo CHtml::encode(CHtml::value($header, 'supplier_invoice')); ?></td>
            <td class="width1-4"><?php echo CHtml::encode(CHtml::value($header, 'note')); ?></td>
        </tr>
        <tr class="items2">
            <td colspan="4">
                <table>  
                    <?php $subTotalQuantity = 0; ?>
                    <?php foreach ($header->purchaseInvoiceDetails as $detail): ?>
                        <?php if ($detail->is_inactive == 0): ?>
                            <tr>
                                <td class="width2-1" style="text-align: left">
                                    <?php echo CHtml::encode(CHtml::value($detail, 'receiveDetail.purchaseDetail.product.name')); ?>
                                </td>
                                <td class="width2-2" style="text-align: left">
                                    <?php echo CHtml::encode(CHtml::value($detail, 'receiveDetail.purchaseDetail.product.size')); ?>
                                </td>
                                <td class="width2-3">
                                    <?php echo CHtml::encode(CHtml::value($detail, 'receiveDetail.purchaseDetail.product.brand.name')); ?>
                                </td>
                                <td class="width2-4" style="text-align: right">
                                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'quantity'))); ?>
                                </td>
                                <td class="width2-5" style="text-align: right">
                                    <?php echo CHtml::encode(CHtml::value($detail, 'receiveDetail.purchaseDetail.product.unit.name')); ?>
                                </td>
                                <td class="width2-6" style="text-align: right">
                                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'unit_price'))); ?>
                                </td>
                                <td class="width2-7" style="text-align: right">
                                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'discount'))); ?>
                                </td> 
                                <td class="width2-8" style="text-align: right">
                                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'total'))); ?>
                                </td>
                            </tr>
                        <?php endif; ?>
                    <?php endforeach; ?>
                    <tr>
                        <td colspan="7" style="text-align: right;font-weight: bold;">Sub Total</td>
                        <td class="width2-8" style="text-align: right; border-top:1px solid;font-weight: bold;">
                            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'subTotal'))); ?>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="7" style="text-align: right;font-weight: bold;">
                            Discount 
                            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($header, 'receiveHeader.purchaseHeader.discount_percentage'))); ?>%
                        </td>
                        <td class="width2-8" style="text-align: right;font-weight: bold;">
                            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'receiveHeader.purchaseHeader.discount_value'))); ?>
                        </td>
                    </tr>
                    <?php if ($header->is_tax): ?>
                        <tr>
                            <td colspan="7" style="text-align: right;font-weight: bold;">PPN 10%</td>
                            <td class="width2-8" style="text-align: right;font-weight: bold;">
                                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'calculatedTax'))); ?>
                            </td>
                        </tr>
                    <?php endif; ?>
                    <tr>
                        <td colspan="7" style="text-align: right;font-weight: bold;">Grand Total</td>
                        <td class="width2-8" style="text-align: right;border-top:1px solid;font-weight: bold;">
                            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'grandTotal'))); ?>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="7" style="text-align: right;font-weight: bold;">DP <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($header, 'downpayment_percentage'))); ?>%</td>
                        <td class="width2-8" style="text-align: right;font-weight: bold;">
                            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($header, 'downpayment_value'))); ?>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <?php $grandTotal += $header->grandTotal; ?>
    <?php endforeach; ?>
    <tr>
        <td colspan="3" style="text-align: right; font-weight: bold;">TOTAL</td>
        <td class="width1-4" style="text-align: right;font-weight: bold;">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $grandTotal)); ?>
        </td>
    </tr>
</table>