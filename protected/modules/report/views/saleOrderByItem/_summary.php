<?php
Yii::app()->clientScript->registerCss('_report', '
	@page {
		size:auto;
		margin: 5px 0px 0px 0px;
	}
            
	.width1-1 { width: 40% }
	.width1-2 { width: 10% }
	.width1-3 { width: 20% }
	.width1-4 { width: 10% }
	.width1-5 { width: 20% }

	.width2-1 { width: 10% }
	.width2-2 { width: 10% }
	.width2-3 { width: 35% }
	.width2-4 { width: 10% }
	.width2-5 { width: 10% }
	.width2-6 { width: 10% }
	.width2-7 { width: 8% }        
	.width2-8 { width: 8% }
	
');
?>

<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger">Laporan Penjualan By Item</div>
    <div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($startDate))) . ' &nbsp;&ndash;&nbsp; ' . CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
</div>

<br />

<table class="report">
    <tr id="header1">
        <th class="width1-1" style="text-align: left">Nama Barang</th>
        <th class="width1-2" style="text-align: left">Ukuran</th>
        <th class="width1-3" style="text-align: left">Brand</th>
        <th class="width1-4" style="text-align: left">Kategori</th>
        <th class="width1-5" style="text-align: left">Satuan</th>
    </tr>
    <tr id="header2">
        <td colspan="5">
            <table>
                <tr>
                    <th class="width2-1" style="text-align: left">Tanggal</th>
                    <th class="width2-2" style="text-align: left">Faktur #</th>
                    <th class="width2-3" style="text-align: left">Customer</th>
                    <th class="width2-4" style="text-align: right">Qty</th>
                    <th class="width2-5" style="text-align: right">Unit Price</th>
                    <th class="width2-6" style="text-align: right">Diskon (%)</th>
                    <th class="width2-7" style="text-align: right">PPN</th>                    
                    <th class="width2-8" style="text-align: right">Total</th>
                </tr>
            </table>
        </td>
    </tr>
    <?php $grandTotalAmount = 0.00; $grandTotalQuantity = 0.00; ?>
    <?php foreach ($saleOrderByItemSummary->dataProvider->data as $header): ?>
        <tr class="items1">
            <td class="width1-1"><?php echo CHtml::encode(CHtml::value($header, 'name')); ?></td>
            <td class="width1-2"><?php echo CHtml::encode(CHtml::value($header, 'size')); ?></td>
            <td class="width1-3"><?php echo CHtml::encode(CHtml::value($header, 'brand.name')); ?></td>
            <td class="width1-4"><?php echo CHtml::encode(CHtml::value($header, 'productCategory.name')); ?></td>
            <td class="width1-5"><?php echo CHtml::encode(CHtml::value($header, 'unit.name')); ?></td>
        </tr>
        <tr class="items2">
            <td colspan="5">
                <table>
                    <?php $totalQuantity = 0; $totalInvoice = 0; $totalTax = 0;?>
                    <?php foreach ($header->saleOrderDetails as $saleOrderDetail): ?>
                        <?php //if ($saleOrderDetail->is_inactive == 0): ?>
                            <?php $saleOrderHeader = $saleOrderDetail->saleOrderHeader; ?>
                            <?php //if ($saleOrderHeader->date >= $startDate && $saleOrderHeader->date <= $endDate): ?>
                                <tr>
                                    <td class="width2-1" style="text-align: left">
                                        <?php echo CHtml::encode(Yii::app()->dateFormatter->format('d-MMM-yyyy', CHtml::value($saleOrderHeader, 'date'))); ?>
                                    </td>
                                    <td class="width2-2">
                                        <?php echo CHtml::encode($saleOrderHeader->getCodeNumber(SaleOrderHeader::CN_CONSTANT)); ?>
                                    </td>
                                    <td class="width2-3">
                                        <?php echo CHtml::encode(CHtml::value($saleOrderHeader, 'customer.company')); ?>
                                    </td>
                                    <td class="width2-4" style="text-align: right">
                                        <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($saleOrderDetail, 'quantity'))); ?>
                                    </td>

                                    <td class="width2-5" style="text-align: right">
                                        <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($saleOrderDetail, 'unit_price'))); ?>
                                    </td>

                                    <td class="width2-6" style="text-align: right">
                                        <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($saleOrderDetail, 'discount'))); ?>
                                    </td>
                                    <td class="width2-7" style="text-align: right">
                                        <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($saleOrderDetail, 'ppn'))); ?>                                        
                                    </td>
                                    <td class="width2-8" style="text-align: right">
                                        <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($saleOrderDetail, 'reportTotalAfterTax'))); ?>
                                    </td>                                    
                                </tr>
                                <?php $totalQuantity += CHtml::value($saleOrderDetail, 'quantity'); ?>
                                <?php $totalInvoice += CHtml::value($saleOrderDetail, 'reportTotalAfterTax'); ?>
                                <?php //$totalTax += CHtml::value($saleOrderDetail, 'reportTaxDetail'); ?>      
                            <?php //endif; ?>   
                        <?php //endif; ?>      
                    <?php endforeach; ?>
                    <tr>
                        <td style="font-weight: bold; text-align: right;" colspan="3">Total Quantity</td>
                        <td style="font-weight: bold; text-align: right; border-top: thin solid #222;">
                            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $totalQuantity)); ?>
                        </td>

                        <td style="font-weight: bold; text-align: right;" colspan="3">Sub Total</td>
                        <td style="font-weight: bold; text-align: right; border-top: thin solid #222;">
                            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $totalInvoice)); ?>
                        </td>
                        
                    </tr>
                </table>
            </td>
        </tr>
        <?php $grandTotalAmount += $totalInvoice + $totalTax;
         $grandTotalQuantity += $totalQuantity; ?>
    <?php endforeach; ?>

    <tr id="header1">
        <td colspan="2" style="text-align: right; font-weight: bold">GRAND TOTAL QTY</td>
		<td class="width1-3" style="text-align: right; font-weight: bold; font-size: larger"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $grandTotalQuantity)); ?></td>
		<td class="width1-4" style="text-align: right; font-weight: bold">GRAND TOTAL PENJUALAN</td>
		<td class="width1-5" style="text-align: right; font-weight: bold; font-size: larger"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $grandTotalAmount)); ?></td>
    </tr>        

</table>