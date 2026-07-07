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
        
        div.memonote {
            width: 100%;
            margin: 0 auto;
            font-size: 12px;
        } 

        .hcolumn1 { width: 50% }
        .hcolumn2 { width: 50% }
        
        .hcolumn1header { width: 35% }
        .hcolumn1value { width: 65% }
        .hcolumn2header { width: 45% }
        .hcolumn2value { width: 55% }
        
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
                    <span style="font-size: 24px;font-weight: bold;">PT. KARYA TIRTA PERKASA</span>

                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">&nbsp;</div>
                    <div class="divtablecell info hcolumn1value"></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">PEMBAYARAN NO</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode($purchasePayment->getCodeNumber(PurchasePaymentHeader::CN_CONSTANT)); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Jenis Pembayaran</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode(CHtml::value($purchasePayment, 'paymentType.name')); ?></div>
                </div>


            </div>
        </div>
        <div class="divtablecell hcolumn1">
            <div class="divtable">
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold"></div>
                    <div class="divtablecell info hcolumn1value">Jakarta, <?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($purchasePayment, 'date')))); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Kepada Yth : </div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode(CHtml::value($purchasePayment, 'supplier.company')); ?></div>
                </div>
            </div>
        </div>
    </div>
</div>
<div>
    <div style="width: 17.3%; float: left; font-weight: bold;margin-left: 2px;">Catatan</div>
    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode(CHtml::value($purchasePayment, 'note')); ?></div>
</div>
<br />

<table class="memo">
    <tr id="theader">
        <th  style="font-size:12px" width="3%">No</th>
        <th  style="font-size:12px" width="6%">Faktur #</th>
        <th  style="font-size:12px" width="7%">Tanggal</th>
        <th  style="font-size:12px" width="12%">Total Faktur</th>
        <th  style="font-size:12px" width="12%">Jumlah Bayar</th>
        <th  style="font-size:12px" width="3%">No</th>
        <th  style="font-size:12px" width="6%">Faktur #</th>
        <th  style="font-size:12px" width="7%">Tanggal</th>
        <th  style="font-size:12px" width="12%">Total Faktur</th>
        <th  style="font-size:12px" width="12%">Jumlah Bayar</th>
    </tr>

    <?php $count = 0; ?>
    <?php $details = array(); ?>
    <?php foreach ($purchasePayment->purchasePaymentDetails as $i => $detail): ?>
        <?php if ($detail->is_inactive == 0): ?>
            <?php $count++; ?>
            <?php $details[] = $detail; ?>
        <?php endif; ?>
    <?php endforeach; ?>

    <?php $left = ($count > 10) ? 10 : $count ?>

    <?php $totalPayment1 = 0;
    $totalPayment2 = 0; ?>


    <?php for ($i = 0; $i < $left; $i++) : ?>

        <tr class="titems">
            <td style="text-align: center"><?php echo $i + 1; ?></td> 
            <td style="text-align: left"><?php echo CHtml::encode($details[$i]->purchaseInvoiceHeader->getCodeNumber(PurchaseInvoiceHeader::CN_CONSTANT)); ?></td>
            <td style="text-align: center;"><?php echo CHtml::encode(Yii::app()->dateFormatter->format("dd/MM/yy", CHtml::encode(CHtml::value($details[$i], "purchaseInvoiceHeader.date")))); ?></td>
            <td style="text-align: right; font-size:12px; padding-right: 15px;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($details[$i], "purchaseInvoiceHeader.grandTotal"))); ?></td>
            <td style="text-align: right; font-size:12px; padding-right: 15px;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($details[$i], "amount"))); ?></td>
            <?php $totalPayment1 += $details[$i]->amount; ?>
            <?php if ($count > 10 && $i + 10 < $count): ?>
                <td style="text-align: center"><?php echo $i + 11; ?></td> 
                <td style="text-align: left"><?php echo CHtml::encode($details[$i+10]->purchaseInvoiceHeader->getCodeNumber(PurchaseInvoiceHeader::CN_CONSTANT)); ?></td>
                <td style="text-align: center;"><?php echo CHtml::encode(Yii::app()->dateFormatter->format("dd/MM/yy", CHtml::encode(CHtml::value($details[$i + 10], "purchaseInvoiceHeader.date")))); ?></td>
                <td style="text-align: right; font-size:12px; padding-right: 15px;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($details[$i + 10], "purchaseInvoiceHeader.grandTotal"))); ?></td>
                <td style="text-align: right; font-size:12px; padding-right: 15px;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($details[$i + 10], "amount"))); ?></td>

                <?php $totalPayment2 += $details[$i + 10]->amount; ?>
            <?php else : ?>                
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
            <?php endif; ?>

        </tr>


    <?php endfor; ?>
    <?php for ($j = 1, $remain = 10 - $left + 1; $j < $remain; $j++): ?>
        <tr class="titems">
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
        </tr>
    <?php endfor; ?>
		<?php /*
    <tr>
        <td colspan ="4" style="border-top: 2px solid;font-weight:bold; text-align: right;border-left: 1px solid;"> Total</td>
        <td style="border-top: 2px solid; text-align: right; padding-right: 15px;border-right: 1px solid"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $totalPayment1)); ?></td>
        <td colspan ="4" style="border-top: 2px solid;font-weight:bold; text-align: right;border-left: 1px solid;"> Total</td>
        <td style="border-top: 2px solid; text-align: right; padding-right: 15px;border-right: 1px solid"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $totalPayment2)); ?></td>
    </tr> */ ?>
    <?php if ($count < 20): ?>
        <tr>
            <td colspan ="9" style="border-top: 2px solid;font-weight:bold; text-align: right;border-left: 1px solid;"> Grand Total</td>
            <td style="border-top: 2px solid; text-align: right; padding-right: 15px;border-right: 1px solid"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $purchasePayment->totalPayment)); ?></td>
        </tr>
    <?php endif; ?>
</table>

<?php if ($count > 20): ?>

    <div style="page-break-after: always"></div>
    <table class="memo">
        <tr id="theader">
            <th  style="font-size:12px" width="3%">No</th>
            <th  style="font-size:12px" width="6%">Faktur #</th>
            <th  style="font-size:12px" width="7%">Tanggal</th>
            <th  style="font-size:12px" width="12%">Total Faktur</th>
            <th  style="font-size:12px" width="12%">Jumlah Bayar</th>
            <th  style="font-size:12px" width="3%">No</th>
            <th  style="font-size:12px" width="6%">Faktur #</th>
            <th  style="font-size:12px" width="7%">Tanggal</th>
            <th  style="font-size:12px" width="12%">Total Faktur</th>
            <th  style="font-size:12px" width="12%">Jumlah Bayar</th>
        </tr>



        <?php $left = ($count > 30) ? 30 : $count ?>

        <?php $totalPayment1 = 0;
        $totalPayment2 = 0; ?>


        <?php for ($i = 20; $i < $left; $i++) : ?>

            <tr class="titems">
                <td style="text-align: center"><?php echo $i + 1; ?></td> 
                <td style="text-align: left"><?php echo CHtml::encode($details[$i]->purchaseInvoiceHeader->getCodeNumber(PurchaseInvoiceHeader::CN_CONSTANT)); ?></td>
                <td style="text-align: center;"><?php echo CHtml::encode(Yii::app()->dateFormatter->format("dd/MM/yy", CHtml::encode(CHtml::value($details[$i], "purchaseInvoiceHeader.date")))); ?></td>
                <td style="text-align: right; font-size:12px; padding-right: 15px;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($details[$i], "purchaseInvoiceHeader.grandTotal"))); ?></td>
                <td style="text-align: right; font-size:12px; padding-right: 15px;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($details[$i], "amount"))); ?></td>
                <?php $totalPayment1 += $details[$i]->amount; ?>
                <?php if ($count > 30 && $i + 10 < $count): ?>
                    <td style="text-align: center"><?php echo $i + 11; ?></td> 
                    <td style="text-align: left"><?php echo CHtml::encode($details[$i+10]->purchaseInvoiceHeader->getCodeNumber(PurchaseInvoiceHeader::CN_CONSTANT)); ?></td>
                    <td style="text-align: center;"><?php echo CHtml::encode(Yii::app()->dateFormatter->format("dd/MM/yy", CHtml::encode(CHtml::value($details[$i + 10], "purchaseInvoiceHeader.date")))); ?></td>
                    <td style="text-align: right; font-size:12px; padding-right: 15px;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($details[$i + 10], "purchaseInvoiceHeader.grandTotal"))); ?></td>
                    <td style="text-align: right; font-size:12px; padding-right: 15px;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($details[$i + 10], "amount"))); ?></td>

                    <?php $totalPayment2 += $details[$i + 10]->amount; ?>
                <?php else : ?>                
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                <?php endif; ?>

            </tr>


        <?php endfor; ?>
        <?php for ($j = 1, $remain = 10 - $left + 1; $j < $remain; $j++): ?>
            <tr class="titems">
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
            </tr>
        <?php endfor; ?>
        <tr>
            <td colspan ="4" style="border-top: 2px solid;font-weight:bold; text-align: right;border-left: 1px solid;"> Total</td>
            <td style="border-top: 2px solid; text-align: right; padding-right: 15px;border-right: 1px solid"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $totalPayment1)); ?></td>
            <td colspan ="4" style="border-top: 2px solid;font-weight:bold; text-align: right;border-left: 1px solid;"> Total</td>
            <td style="border-top: 2px solid; text-align: right; padding-right: 15px;border-right: 1px solid"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $totalPayment2)); ?></td>
        </tr> */ ?>
        <tr>
            <td colspan ="9" style="border-top: 2px solid;font-weight:bold; text-align: right;border-left: 1px solid;"> Grand Total</td>
            <td style="border-top: 2px solid; text-align: right; padding-right: 15px;border-right: 1px solid"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $purchasePayment->totalPayment)); ?></td>
        </tr>
    </table>
<?php endif; ?>

<br />

<div style="text-transform: capitalize">
    Terbilang:
    <?php echo CHtml::encode(NumberWord::numberName(floor(CHtml::value($purchasePayment, 'totalPayment')))); ?>
    rupiah
</div>

<br />

<div class="memosig">
    <div class="divtable">
        <div class="divtablecell sig1">
            <div>Dibuat,</div>
        </div>
        <div class="divtablecell sig2">
            <div>Disetujui,</div>
        </div>
        <div class="divtablecell sig3">
            <div>Diterima,</div>
        </div>
    </div>
</div>
