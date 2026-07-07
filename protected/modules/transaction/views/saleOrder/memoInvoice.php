<?php
//Yii::app()->clientScript->registerScript('memo', '
//        $("#header").addClass("hide");
//        $("#mainmenu").addClass("hide");
//        $(".breadcrumbs").addClass("hide");
//        $("#footer").addClass("hide");
//');
//Yii::app()->clientScript->registerCssFile(Yii::app()->request->baseUrl . '/css/transaction/memo.css');
Yii::app()->clientScript->registerCss('memo', '
        @page {
            size:auto;
            margin: 0px 0px 0px 0px;
        }
        
        div#memoheader, div.memonote, div.memosig, table.memo
        {
            font-size: 10px;
            font-family: sans-serif, Arial, Helvetica, sans-serif;
        }

        div.memonote {
            width: 95%;
            margin: 0 auto;
            font-size: 10px;
        }
        
        table.memo {
            border-bottom: 0px solid;
            border-right: 0px solid;
        }
        
        .hcolumn1 { width: 45% }
        .hcolumn2 { width: 55% }
        
        .hcolumn1header { width: 55% }
        .hcolumn1value { width: 45% }
        .hcolumn2header { width: 25% }
        .hcolumn2value { width: 75% }
        
        .sig1 { width: 25% }
        .sig2 { width: 50% }
        .sig3 { width: 25% }
');
?>

<br />
<br />
<div class="memonote">
    <div class="divtable">
        <div class="divtablecell hcolumn1">
            <div class="divtable">
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn2header" style="font-weight: bold">KARYA TIRTA PERKASA</div>
                    <div class="divtablecell info hcolumn2value"></div>
                    <div class="clear"></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header"></div>
                    <div class="divtablecell info hcolumn1value"></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Faktur No</div>
                    <div class="divtablecell info hcolumn1value" style="font-weight: bold"><?php echo CHtml::encode($saleOrder->getCodeNumber(SaleOrderHeader::CN_CONSTANT)); ?></div>
                </div>
            </div>
        </div>
        <div class="divtablecell hcolumn2">
            <div class="divtable">
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn2header"></div>
                    <div class="divtablecell info hcolumn2value">Jakarta, <?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($saleOrder, 'date')))); ?></div>
                    <div class="clear"></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn2header">Kepada Yth : </div>
                    <div class="divtablecell info hcolumn2value"><?php echo CHtml::encode(CHtml::value($saleOrder, 'customer.company')); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn2header"></div>
                    <div class="divtablecell info hcolumn2value"><?php echo nl2br(CHtml::encode(CHtml::value($saleOrder, 'customer.address'))); ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<table class="memo" style="width: 90%">
    <tr id="theader">
        <th style="text-align: center; width: 5%">NO</th>
        <th style="text-align: center">NAMA BARANG</th>
        <th style="text-align: center; width: 10%">QTY</th>
        <th style="text-align: center; width: 15%">HARGA </th>
        <th style="text-align: center; width: 15%">TOTAL</th>
    </tr>
    <?php $nomor = 1; ?>
    <?php foreach ($saleOrderDetails as $i => $detail): ?>
        <?php if ($detail->is_inactive == 0): ?>
            <tr class="titems">
                <td style="text-align: center"><?php echo $nomor; ?></td>
                <td style="text-align: left; font-size: 9px">
                    <?php echo CHtml::encode(CHtml::value($detail, 'product_name')); ?> - 
                    <?php echo CHtml::encode(CHtml::value($detail, 'product.size')); ?>
                </td>
                <td style="text-align: center; font-size: 12px">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', (CHtml::value($detail, 'quantity')))); ?>
                </td>     
                <td style="text-align: right; font-size: 12px">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'memoUnitPrice'))); ?>
                </td>                
                <td style="text-align: right; font-size: 12px">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'memoTotal'))); ?>
                </td>                
            </tr>
            <?php $nomor++; ?>
        <?php endif; ?>
    <?php endforeach; ?>
            
    <?php for ($j = 15, $i = $i % $j + 1; $j > $i; $j--): ?>
        <tr class="titems">
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
        </tr>
    <?php endfor; ?>

    <tr>
        <td colspan="2"style="border-top: 2px solid; border-left: 1px solid; text-align: left">
            Pembayaran melalui giro dan cek atas nama PT. KARYA TIRTA PERKASA.
        </td>
        <td style="border-top: 2px solid; font-weight:bold; border-right: 1px solid; text-align: center; font-size: 14px;"> 
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', floor(CHtml::value($saleOrder, 'quantityTotal')))); ?>
        </td>
        <td style="border-top: 2px solid; border-left: 1px solid; text-align: left;">SUB TOTAL</td>
        <td style="border-top: 2px solid; text-align: right;border-right: 2px solid;padding-right: 25px; font-size: 14px;">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', floor(CHtml::value($saleOrder, 'memoSubTotal')))); ?>
        </td>
    </tr>

    <?php if ($saleOrder->downpayment_value > 0): ?>
        <tr>
            <td colspan ="3" style="border-left: 1px solid; border-right: 1px solid"></td>
            <td style="border-left: 1px solid; text-align: left;">UANG MUKA</td>
            <td style="text-align: right; border-right: 2px solid; padding-right: 25px; font-size: 14px;">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', floor(CHtml::value($saleOrder, 'downpayment_value')))); ?>
            </td>
        </tr>
    <?php endif; ?>

    <tr>
        <td colspan ="3" style="border-left: 1px solid;border-right: 1px solid;text-align: left">
            Terbilang: <?php echo CHtml::encode(NumberWord::numberName(floor(CHtml::value($saleOrder, 'memoGrandTotal')))); ?>
            rupiah
        </td>
        <td style="border-left: 1px solid; text-align: left;">PPN <?php echo CHtml::encode(CHtml::value($saleOrder, 'taxPercentage')); ?>%</td>
        <td style="text-align: right;border-right: 2px solid;padding-right: 25px; font-size: 14px;">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', floor(CHtml::value($saleOrder, 'memoCalculatedTax')))); ?>
        </td>
    </tr>
		
    <?php if ($saleOrder->shipping_fee > 0): ?>
        <tr>
            <td colspan ="3" style="border-left: 1px solid;;border-right: 1px solid;text-align: left"></td>
            <td style="border-left: 1px solid;font-weight:bold; text-align: left;">ONGKOS KIRIM </td>
            <td style="text-align: right;border-right: 2px solid;font-weight: bold;padding-right: 25px;">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', floor(CHtml::value($saleOrder, 'shipping_fee')))); ?>
            </td>
        </tr>
    <?php endif; ?>
    <tr>
        <td colspan ="3" style="border-left: 1px solid;border-right: 1px solid; border-bottom: 2px solid; text-align: left">
            PERHATIAN : Barang yang sudah dibeli tidak dapat ditukar atau dikembalikan
        </td>
        <td style="border-left: 1px solid; border-bottom: 2px solid; font-weight:bold; text-align: left;">GRAND TOTAL</td>
        <td style="text-align: right;border-right: 2px solid; border-bottom: 2px solid; padding-right: 25px; font-size: 14px; font-weight: bold">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', floor(CHtml::value($saleOrder, 'memoGrandTotal')))); ?>
        </td>
    </tr>
    <tr>
        <td colspan="4">
            Catatan: <?php echo CHtml::encode(CHtml::value($saleOrder, 'note')); ?>
        </td>
    </tr>
</table>

<div class="memosig">
    <div class="divtable">
        <div class="divtablecell sig1">
            <div>Penerima,</div>
        </div>
        <div class="divtablecell sig2">
            &nbsp;
        </div>
        <div class="divtablecell sig3">
            <div>Hormat Kami,</div>
        </div>
    </div>
</div>
