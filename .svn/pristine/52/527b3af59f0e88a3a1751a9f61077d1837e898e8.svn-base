<?php
Yii::app()->clientScript->registerCss('_report', '

	.width1-2 { width: 100% }
	
	.width2-1 { width: 20% }
	.width2-2 { width: 20% }
	.width2-3 { width: 20% }
	.width2-4 { width: 20% }
	.width2-5 { width: 20% }
	
');
$startDate = $startDate ? $startDate : date('Y-m-d');
$endDate = $endDate ? $endDate : date('Y-m-d');
?>

<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger">Laporan Faktur Pembelian By Supplier</div>
    <div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($startDate))) . ' &nbsp;&ndash;&nbsp; ' . CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
</div>

<br />

<table class="report">
    <tr id="header1">
        <th class="width1-2" style="text-align: left">Supplier</th>

    </tr>
    <tr id="header2">
        <td>
            <table>
                <tr>
                    <th class="width2-1" style="text-align: left">Tanggal</th>
                    <th class="width2-2" style="text-align: left">Faktur Supplier #</th>
<!--                    <th class="width2-3" style="text-align: right">Sub Total</th>
                    <th class="width2-4" style="text-align: right">PPN</th>-->
                    <th class="width2-5" style="text-align: right">Grand Total</th>

                </tr>
            </table>
        </td>
    </tr>	
    <?php
    $grandSubTotal = 0;
    $grandTotalTax = 0;
    $grandTotal = 0;
    ?>
    <?php foreach ($purchaseInvoiceBySupplierSummary->dataProvider->data as $header): ?>
        <tr class="items1">
            <td class="width1-2"><?php echo CHtml::encode(CHtml::value($header, 'company')); ?></td>
        </tr>
        <tr class="items2">
            <td>
                <table>
                    <?php
                    $subTotal = 0;
                    $totalTax = 0;
                    $subGrandTotal = 0;
                    ?>
                    <?php foreach ($header->purchaseInvoiceHeaders as $purchaseInvoice): ?>
                        <?php if ($purchaseInvoice->is_inactive == 0): ?>                    
                            <?php if ($purchaseInvoice->date >= $startDate && $purchaseInvoice->date <= $endDate): ?>
                                <tr>
                                    <td class="width2-1" style="text-align: left;">
                                        <?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMM yyyy', CHtml::value($purchaseInvoice, 'date'))); ?>
                                    </td>
                                    <td class="width2-2">
                                        <?php echo CHtml::encode(CHtml::value($purchaseInvoice, 'supplier_invoice')); ?>
                                    </td>
                <!--                                <td class="width2-3" style="text-align: right"><?php //echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($purchaseInvoice, 'subTotal')));     ?></td>
                                    <td class="width2-4" style="text-align: right"><?php //echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($purchaseInvoice, 'calculatedTax')));     ?></td>-->
                                    <td class="width2-5" style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($purchaseInvoice, 'grandTotal'))); ?></td>

                                </tr>
                                <?php $subTotal += $purchaseInvoice->subTotal; ?>
                                <?php $totalTax += $purchaseInvoice->calculatedTax; ?>
                                <?php $subGrandTotal += $purchaseInvoice->grandTotal; ?>
                            <?php endif; ?>
                        <?php endif; ?>
                    <?php endforeach; ?>
                    <tr>
                        <td colspan="2" style="text-align: right">Total </td>
    <!--                        <td class="width2-3" style="text-align: right;border-top: 1px solid;"><?php //echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $subTotal));     ?></td>
                        <td class="width2-3" style="text-align: right;border-top: 1px solid;"><?php //echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $totalTax));     ?></td>-->
                        <td class="width2-3" style="text-align: right;border-top: 1px solid;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $subGrandTotal)); ?></td>


                    </tr>

                </table>

            </td>
        </tr>
        <?php $grandSubTotal += $subTotal; ?>
        <?php $grandTotalTax += $totalTax; ?>
        <?php $grandTotal += $subGrandTotal; ?>
    <?php endforeach; ?>
    <tr id="header2">
        <td style="border-bottom: 0px solid;">
            <table>
                <tr>
                    <th class="width2-1" style="text-align: left"></th>
                    <th class="width2-2" style="text-align: right">GRAND TOTAL</th>
<!--                    <th class="width2-3" style="text-align: right;font-size: smaller;"><?php //echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $grandSubTotal));     ?></th>
                    <th class="width2-4" style="text-align: right;font-size: smaller;"><?php //echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $grandTotalTax));     ?></th>-->
                    <th class="width2-5" style="text-align: right;font-size: smaller;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $grandTotal)); ?></th>
                </tr>
            </table>
        </td>
    </tr>	 

</table>