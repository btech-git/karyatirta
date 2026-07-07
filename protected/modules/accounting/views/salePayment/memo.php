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
            margin: 0px 0px 0px 0px;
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
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">PENERIMAAN NO</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode($salePayment->getCodeNumber(SalePaymentHeader::CN_CONSTANT)); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Jenis Pembayaran</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode(CHtml::value($salePayment, 'paymentType.name')); ?></div>
                </div>
            </div>
        </div>
        <div class="divtablecell hcolumn2">
            <div class="divtable">
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold"></div>
                    <div class="divtablecell info hcolumn1value">Jakarta, <?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($salePayment, 'date')))); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Kepada Yth : </div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode(CHtml::value($salePayment, 'customer.company')); ?></div>
                </div>

                <!--                <div class="divtablerow">
                                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Faktur Pajak #</div>
                                    <div class="divtablecell info hcolumn1value"><?php //echo CHtml::encode(CHtml::value($purchaseInvoice, 'tax_invoice_number'));            ?></div>
                                </div>-->
            </div>
        </div>
    </div>
</div>
<div>
    <div style="width: 17.3%; float: left; font-weight: bold;margin-left: 2px;">Catatan</div>
    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode(CHtml::value($salePayment, 'note')); ?></div>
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
    <?php foreach ($salePayment->salePaymentDetails as $i => $detail): ?>
        <?php if ($detail->is_inactive == 0): ?>
            <?php $count++; ?>
            <?php $details[] = $detail; ?>
        <?php endif; ?>
    <?php endforeach; ?>

    <?php $left = ($count > 11) ? 11 : $count ?>

    <?php $totalPayment1 = 0;
    $totalPayment2 = 0; ?>
    <?php for ($i = 0; $i < $left; $i++) : ?>
        <tr class="titems">

            <td style="text-align: center"><?php echo $i + 1; ?></td> 
            <td style="text-align: left"><?php echo CHtml::encode(sprintf('%04d', $details[$i]->saleOrderHeader->cn_ordinal)); ?></td>
            <td style="text-align: center;">
                <?php echo CHtml::encode(Yii::app()->dateFormatter->format("dd/MM/yy", CHtml::encode(CHtml::value($details[$i], "saleOrderHeader.date")))); ?>
            </td>

            <td style="text-align: right; font-size:12px;  padding-right: 15px;">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($details[$i], "saleOrderHeader.grandTotalAfterDownpayment"))); ?>
            </td>
            <td style="text-align: right; font-size:12px; padding-right: 15px;">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($details[$i], "amount"))); ?>
            </td>
            <?php $totalPayment1 += $details[$i]->amount; ?>

            <?php if ($count > 11 && $i + 11 < $count): ?>

                <td style="text-align: center"><?php echo $i + 12; ?></td> 
                <td style="text-align: left"><?php echo CHtml::encode(sprintf('%04d', $details[$i + 11]->saleOrderHeader->cn_ordinal)); ?></td>
                <td style="text-align: center;">
                    <?php echo CHtml::encode(Yii::app()->dateFormatter->format("dd/MM/yy", CHtml::encode(CHtml::value($details[$i + 11], "saleOrderHeader.date")))); ?>
                </td>
                <td style="text-align: right; font-size:12px; padding-right: 15px;">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($details[$i + 11], "saleOrderHeader.grandTotalAfterDownpayment"))); ?>
                </td>
                <td style="text-align: right; font-size:12px; padding-right: 15px;">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($details[$i + 11], "amount"))); ?>
                </td>
                <?php $totalPayment2 += $details[$i + 11]->amount; ?>
            <?php else : ?>                
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
            <?php endif; ?>
        </tr>


    <?php endfor; ?>
    <?php for ($j = 1, $remain = 11 - $left + 1; $j < $remain; $j++): ?>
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
    <?php /*<tr>
        <td colspan ="4" style="border-top: 2px solid;font-weight:bold; text-align: right;border-left: 1px solid;"> Total</td>
        <td style="border-top: 2px solid; text-align: right; padding-right: 15px;border-right: 1px solid"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $totalPayment1)); ?></td>
        <td colspan ="4" style="border-top: 2px solid;font-weight:bold; text-align: right;border-left: 1px solid;"> Total</td>
        <td style="border-top: 2px solid; text-align: right; padding-right: 15px;border-right: 1px solid"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $totalPayment2)); ?></td>
    </tr> */ ?>
    <?php if ($count < 22): ?>
        <tr>
            <td colspan ="9" style="border-top: 2px solid;font-weight:bold; text-align: right;border-left: 1px solid;"> Grand Total</td>
            <td style="border-top: 2px solid; text-align: right; padding-right: 15px;border-right: 1px solid"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $salePayment->totalPayment)); ?></td>
        </tr>
    <?php endif; ?>
</table>


<?php if ($count > 22): ?>
    <!--    <div style="height:800px">&nbsp;</div>-->
    <div style="page-break-after: always"></div>
    <br/>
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


        <?php $left = ($count > 33) ? 33 : $count ?>

        <?php $totalPayment1 = 0;
        $totalPayment2 = 0; ?>
        <?php for ($i = 22; $i < $left; $i++) : ?>
            <tr class="titems">

                <td style="text-align: center"><?php echo $i + 1; ?></td> 
                <td style="text-align: left"><?php echo CHtml::encode(sprintf('%04d', $details[$i]->saleOrderHeader->cn_ordinal)); ?></td>
                <td style="text-align: center;">
                    <?php echo CHtml::encode(Yii::app()->dateFormatter->format("dd/MM/yy", CHtml::encode(CHtml::value($details[$i], "saleOrderHeader.date")))); ?>
                </td>
                <td style="text-align: right; font-size:12px;  padding-right: 15px;">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($details[$i], "saleOrderHeader.grandTotalAfterDownpayment"))); ?>
                </td>
                <td style="text-align: right; font-size:12px; padding-right: 15px;">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($details[$i], "amount"))); ?>
                </td>
                <?php $totalPayment1 += $details[$i]->amount; ?>

                <?php if ($count > 33 && $i + 11 < $count): ?>

                    <td style="text-align: center"><?php echo $i + 12; ?></td> 
                    <td style="text-align: left"><?php echo CHtml::encode(sprintf('%04d', $details[$i + 11]->saleOrderHeader->cn_ordinal)); ?></td>
                    <td style="text-align: center;">
                        <?php echo CHtml::encode(Yii::app()->dateFormatter->format("dd/MM/yy", CHtml::encode(CHtml::value($details[$i + 11], "saleOrderHeader.date")))); ?>
                    </td>

                    <td style="text-align: right; font-size:12px; padding-right: 15px;">
                        <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($details[$i + 11], "saleOrderHeader.grandTotalAfterDownpayment"))); ?>
                    </td>
                    <td style="text-align: right; font-size:12px; padding-right: 15px;">
                        <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($details[$i + 11], "amount"))); ?>
                    </td>
                    <?php $totalPayment2 += $details[$i + 11]->amount; ?>
                <?php else : ?>                
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                <?php endif; ?>
            </tr>


        <?php endfor; ?>
        <?php for ($j = 1, $remain = 11 - $left + 1; $j < $remain; $j++): ?>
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
        <?php /* <tr>
            <td colspan ="4" style="border-top: 2px solid;font-weight:bold; text-align: right;border-left: 1px solid;"> Total</td>
            <td style="border-top: 2px solid; text-align: right; padding-right: 15px;border-right: 1px solid"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $totalPayment1)); ?></td>
            <td colspan ="4" style="border-top: 2px solid;font-weight:bold; text-align: right;border-left: 1px solid;"> Total</td>
            <td style="border-top: 2px solid; text-align: right; padding-right: 15px;border-right: 1px solid"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $totalPayment2)); ?></td>
        </tr> */?>
        <tr>
            <td colspan ="9" style="border-top: 2px solid;font-weight:bold; text-align: right;border-left: 1px solid;"> Grand Total</td>
            <td style="border-top: 2px solid; text-align: right; padding-right: 15px;border-right: 1px solid"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $salePayment->totalPayment)); ?></td>
        </tr>
    </table>




<?php endif; ?>

<br />

<div style="text-transform: capitalize">
    Terbilang:
    <?php echo CHtml::encode(NumberWord::numberName(floor(CHtml::value($salePayment, 'totalPayment')))); ?>
    rupiah
</div>

<br />

<div class="memosig">
    <div class="divtable">
        <div class="divtablecell sig1">
            <div>Dibuat,</div>
        </div>
        <div class="divtablecell sig2">
            &nbsp;
        </div>
        <div class="divtablecell sig3">
            <div>Disetujui,</div>
        </div>
    </div>
</div>
