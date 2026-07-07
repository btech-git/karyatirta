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
        width: 100%;
        margin: 0 auto;
        font-size: 10px;
    }

    table.memo {
        border-bottom: 0px solid;
        border-right: 0px solid;
    }

    .hcolumn1 { width: 45% }
    .hcolumn2 { width: 55% }

    .hcolumn1header { width: 35% }
    .hcolumn1value { width: 65% }
    .hcolumn2header { width: 25% }
    .hcolumn2value { width: 75% }

    .sig1 { width: 25% }
    .sig2 { width: 50% }
    .sig3 { width: 25% }
');
?>

<div class="memonote">
    <div class="divtable">
        <div class="divtablecell hcolumn1">
            <div class="divtable">
                <div style="display: table-caption;">
                    <span style="font-weight: bold;">PT. KARYA TIRTA PERKASA</span>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Faktur No</div>
                    <div class="divtablecell info hcolumn1value" style="font-weight: bold"><?php echo CHtml::encode($saleDownpayment->getCodeNumber(SaleDownpayment::CN_CONSTANT)); ?></div>
                </div>


            </div>
        </div>
        <div class="divtablecell hcolumn2">
            <div class="divtable">
                <div style="display: table-caption;">
                    <div style="width: 20%; float:left">&nbsp;</div>
                    <div class="divtablecell info hcolumn2value">Jakarta, <?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($saleDownpayment, 'date')))); ?></div>
                    <div class="clear"></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn2header">Kepada Yth : </div>
                    <div class="divtablecell info hcolumn2value"><?php echo CHtml::encode(CHtml::value($saleDownpayment, 'customer.company')); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn2header"></div>
                    <div class="divtablecell info hcolumn2value"><?php echo nl2br(CHtml::encode(CHtml::value($saleDownpayment, 'customer.address'))); ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<table class="memo">
    <tr id="theader">
        <th style="text-align: center; width: 5%">NO</th>
        <th style="text-align: center">NAMA BARANG</th>
        <th style="text-align: center; width: 15%">JUMLAH</th>
    </tr>
    <tr class="titems">
        <td style="text-align: center"><?php echo '1'; ?></td>
        <td style="text-align: left; font-size: 10px">
            <?php echo 'Downpayment'; ?>
        </td>             
        <td style="text-align: right; font-size: 14px">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($saleDownpayment, 'amount'))); ?>
        </td>                
    </tr>
            
    <?php for ($j = 15, $i = 1; $j > $i; $j--): ?>
        <tr class="titems">
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
        </tr>
    <?php endfor; ?>

    <tr>
        <td colspan="3"style="border-top: 2px solid; border-left: 1px solid; text-align: left;border-right: 1px solid">
            Pembayaran melalui giro dan cek atas nama PT. KARYA TIRTA PERKASA.
        </td>
    </tr>

    <tr>
        <td colspan ="3" style="border-left: 1px solid;border-right: 1px solid;text-align: left">
            Terbilang: <?php echo CHtml::encode(NumberWord::numberName(floor(CHtml::value($saleDownpayment, 'amount')))); ?>
            rupiah
        </td>
    </tr>
		
    <tr>
        <td colspan ="3" style="border-left: 1px solid;border-right: 1px solid; border-bottom: 2px solid; text-align: left">
            PERHATIAN : Barang yang sudah dibeli tidak dapat ditukar atau dikembalikan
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
