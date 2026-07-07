<?php
Yii::app()->clientScript->registerCss('_report', '
	.width1-1 { width: 55% }
	.width1-2 { width: 15% }
	.width1-3 { width: 15% }
	.width1-4 { width: 15% }

	.width2-1 { width: 55% }
	.width2-2 { width: 10% }
	.width2-3 { width: 15% }
	.width2-4 { width: 10% }
    .width2-5 { width: 10% }
');
?>

<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger">Laporan Penjualan Indent(Detail)</div>
    <?php if ($startDate || $endDate) : ?>
        <div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($startDate))) . ' &nbsp;&ndash;&nbsp; ' . CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
    <?php endif; ?>
</div>

<br />

<table class="report">
    <tr id="header1">
        <th class="width1-1" style="text-align: left">Customer</th>
        <th class="width1-2" style="text-align: left">Tanggal Order</th>
        <th class="width1-3" style="text-align: left">Tanggal Kirim</th>
        <th class="width1-4" style="text-align: left">Indent #</th>
    </tr>	
    <tr id="header2">
        <td colspan="4">
            <table>
                <tr>
                    <th class="width2-1" style="text-align: left">Nama Barang</th>
                    <th class="width2-2" style="text-align: left">Size</th>
                    <th class="width2-3" style="text-align: left">Merk</th>
                    <th class="width2-4" style="text-align: right">Quantity</th>
                    <th class="width2-5" style="text-align: right">Satuan</th>
                </tr>
            </table>
        </td>
    </tr>
    <?php foreach ($saleIndentSummary->dataProvider->data as $header): ?>
        <tr class="items1">
            <td class="width1-1">
                <?php echo CHtml::encode(CHtml::value($header, 'customer.company')); ?>
            </td>
            <td class="width1-2">
                <?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMM yyyy', strtotime($header->date))); ?>
            </td>
            <td class="width1-3">
                <?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMM yyyy', strtotime($header->date_delivery))); ?>
            </td>
            <td class="width1-4">
                <?php echo CHtml::encode($header->getCodeNumber(SaleIndentHeader::CN_CONSTANT)); ?>
            </td>

        </tr>
        <tr class="items2">
            <td colspan="4">
                <table>  
                    <?php $totalQuantity = 0; ?>
                    <?php foreach ($header->saleIndentDetails as $detail): ?>
                        <?php if ($detail->is_inactive == 0): ?>
                            <tr>
                                <td class="width2-1" style="text-align: left">
                                    <?php echo CHtml::encode(CHtml::value($detail, 'product.name')); ?>
                                </td>
                                <td class="width2-2" style="text-align: left">
                                    <?php echo CHtml::encode(CHtml::value($detail, 'product.size')); ?>
                                </td>
                                <td class="width2-3" style="text-align: left">
                                    <?php echo CHtml::encode(CHtml::value($detail, 'product.brand.name')); ?>
                                </td>
                                <td class="width2-4" style="text-align: right">
                                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'quantity'))); ?>
                                </td>
                                <td class="width2-5" style="text-align: left">
                                    <?php echo CHtml::encode(CHtml::value($detail, 'product.unit.name')); ?>
                                </td>
                            </tr>
                            <?php $totalQuantity += $detail->quantity; ?>
                        <?php endif; ?>
                    <?php endforeach; ?>                    
                    <tr>
                        <td colspan="3" style="text-align: right;font-weight: bold;">Total</td>
                        <td class="width2-5" style="text-align: right;border-top:1px solid;font-weight: bold;">
                            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $totalQuantity)); ?>
                        </td>
                        <td></td>
                    </tr>
                </table>
            </td>
        </tr>
    <?php endforeach; ?>
</table>