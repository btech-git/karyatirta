<?php
Yii::app()->clientScript->registerScript('memo', '
    $("#header").addClass("hide");
    $("#mainmenu").addClass("hide");
    $(".breadcrumbs").addClass("hide");
    $("#footer").addClass("hide");
');
Yii::app()->clientScript->registerCssFile(Yii::app()->request->baseUrl . '/css/transaction/memo.css');
Yii::app()->clientScript->registerCss('memo', '
     @page {
        size:auto;
        margin: 5px 0px 0px 0px;
    }

    .hcolumn1 { width: 40% }
    .hcolumn2 { width: 60% }

    .hcolumn1header { width: 35% }
    .hcolumn1value { width: 65% }
    .hcolumn2header { width: 35% }
    .hcolumn2value { width: 65% }

    .sig1 { width: 25% }
    .sig2 { width: 25% }
    .sig3 { width: 25% }
    .sig4 { width: 25% }
');
?>
<div id="memoheader">
    <br />
    <div>PT.KARYA TIRTA PERKASA</div>
    <div>SURAT JALAN</div>
</div>

<br />

<div class="memonote">
    <div class="divtable">
        <div class="divtablecell hcolumn1">
            <div class="divtable">
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header">&nbsp;</div>
                    <div class="divtablecell info hcolumn1value"></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">SJ NO</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode($saleOrder->getCodeNumber(SaleOrderHeader::CN_CONSTANT_DELIVERY)); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">PO #</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode(CHtml::value($saleOrder, 'reference')); ?></div>
                </div>
            </div>
        </div>
        <div class="divtablecell hcolumn2">
            <div class="divtable">
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn2header" style="font-weight: bold"></div>
                    <div class="divtablecell info hcolumn2value">Jakarta, <?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($saleOrder, 'date')))); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn2header">Kepada Yth : </div>
                    <div class="divtablecell info hcolumn2value"><?php echo CHtml::encode(CHtml::value($saleOrder, 'customer.company')); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn2header"></div>
                    <div class="divtablecell info hcolumn2value"><?php echo nl2br(CHtml::encode(CHtml::value($saleOrder, 'customer.address'))); ?></div>
                </div>
                <!--                <div class="divtablerow">
                                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Faktur Pajak #</div>
                                    <div class="divtablecell info hcolumn1value"><?php //echo CHtml::encode(CHtml::value($purchaseInvoice, 'tax_invoice_number'));        ?></div>
                                </div>-->
            </div>
        </div>
    </div>
</div>

<br />

<table class="memo" style="width: 90%">
    <tr id="theader">
        <th style="width: 5%">No</th>
        <th>Nama Barang</th>
        <th style="width: 15%">Size</th>
        <th style="width: 10%">Jumlah</th>
        <th style="width: 10%">Satuan</th>
    </tr>
    <?php $nomor = 1; ?>
    <?php foreach ($saleOrderDetails as $i => $detail): ?>
        <?php if ($detail->is_inactive == 0): ?>
            <tr class="titems">
                <td style="text-align: center"><?php echo $nomor; ?></td> 
                <td style="font-size: 11px">
                    <?php echo CHtml::encode(CHtml::value($detail, 'product_name')); ?>
                </td>
                <td style="text-align: center; font-size: 12px">
                    <?php echo CHtml::encode(CHtml::value($detail, 'product.size')); ?>
                </td>
                <td style="text-align: center; font-size: 12px">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $detail->quantity)); ?>
                </td>
                <td style="font-size: 9px">
                    <?php echo CHtml::encode(CHtml::value($detail, 'product.unit.name')); ?><br />
                </td>
            </tr>
            <?php $nomor++; ?>
        <?php endif; ?>
    <?php endforeach; ?>
    <?php for ($j = 12, $i = $i % $j + 1; $j > $i; $j--): ?>
        <tr class="titems">
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
        </tr>
    <?php endfor; ?>
<!--    <tr>
        <td style="border-left: 1px solid; border-top: 2px solid; text-align:right; font-weight: bold" colspan="3">Total</td>
        <td style="border-top: 2px solid; text-align: center; font-weight: bold"><?php //echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $saleOrder->quantityTotal)); ?></td>
        <td style="border-right: 1px solid; border-top: 2px solid"></td>
    </tr>-->
</table>

<div>
    Catatan: <?php echo nl2br(CHtml::encode(CHtml::value($saleOrder, 'note'))); ?>
</div>

<div class="memosig">
    <div style="font-weight:bold; font-style: italic;" class="divtable">
        <div  class="divtablecell sig2">
            <div>Mengetahui,</div>
            <div style="height: 50px;"></div>
            <div><?php //echo CHtml::encode(CHtml::value($purchase, 'employeeIdAuthorized.name'));         ?></div>
        </div>
        <div  class="divtablecell sig3">
            <div>Disetujui,</div>
            <div style="height: 50px;"></div>
            <div><?php //echo CHtml::encode(CHtml::value($purchase, 'employeeIdApproved.name'));         ?></div>
        </div>
        <div class="divtablecell sig4">
            <div >Customer,</div>
        </div>
    </div>
</div>
