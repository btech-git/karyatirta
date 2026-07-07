<?php
//$delivery as DeliveryHeader model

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

    .hcolumn1 { width: 50% }
    .hcolumn2 { width: 50% }

    .hcolumn1header { width: 35% }
    .hcolumn1value { width: 65% }
    .hcolumn2header { width: 35% }
    .hcolumn2value { width: 65% }

    .sig1 { width: 25% }
    .sig2 { width: 50% }
    .sig3 { width: 25% }
    
    div#memoheader {
        font-weight: bold;
        text-align: left;
    }
    
 
      div.memonote {
        width: 100%;
        margin: 0 auto;
        font-size: 12px;
        margin-bottom:5px;
    }
    
    .hcolumn1header {
        width: 18%;
    }
    
    .hcolumn2header {
        width: 45%;
    }
    
    .div-50 {
    width: 50%;
    float: right;
}


');
?>

<div id="memoheader">
    <div style="font-size: 2.5em">Surat Jalan Konsinyasi</div>
</div>



<div class="memonote">
    <div class="divtable">

        <div class="divtablecell hcolumn2">
            <div class="divtable">
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold">Dikirim Ke</div>
                    <div class="divtablecell info hcolumn1value">
                        <?php echo CHtml::encode($transfer->warehouseIdTo->name); ?>
                    </div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold"></div>
                    <div class="divtablecell info hcolumn1value">
                        <?php //echo CHtml::encode($transfer->warehouseIdTo->address); ?>
                    </div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn1header" style="font-weight: bold"></div>
                    <div class="divtablecell info hcolumn1value">
                        <?php //echo CHtml::encode($transfer->warehouseIdTo->phone); ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="divtablecell hcolumn1">
            <div class="divtable">
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn2header" style="font-weight: bold">Nomor SJ Konsinyasi</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode($transfer->getCodeNumber(TransferHeader::CN_CONSTANT)); ?></div>
                </div>
                <div class="divtablerow">
                    <div class="divtablecell info hcolumn2header" style="font-weight: bold">Tanggal SJ</div>
                    <div class="divtablecell info hcolumn1value"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($transfer, 'date')))); ?></div>
                </div>


            </div>
        </div>
    </div>
</div>


<table class="memo">
    <tr id="theader">
        <th style="width: 3%">No.</th>
        <th style="width: 7%">Kode</th>
        <th style="text-align: center">Nama</th>
        <th style="width: 5%; text-align: center">Qty</th>
        <th style="width: 5%; text-align: center">Unit</th>
        <th style="width: 10%; text-align: center">Harga / unit (Rp)</th>
        <th style="width: 10%; text-align: center;border-bottom:0px solid;">Jumlah</th>
    </tr>

    <?php $lastId = '';
    $nomor = 1; ?>
    <?php $grandTotal = 0.00; ?>
    <?php foreach ($transfer->transferDetails as $i => $detail): ?>

        <tr class="titems">
            <td style="text-align: center;border-bottom: 1px solid;"><?php echo $nomor; ?></td>
            <td style="text-align: center;border-bottom: 1px solid;"><?php echo CHtml::encode(CHtml::value($detail, 'productColorSize.productColor.product.productCategory.productType.code')); ?><?php echo CHtml::encode(CHtml::value($detail, 'productColorSize.productColor.product.productCategory.code')); ?><?php echo CHtml::encode(CHtml::value($detail, 'productColorSize.productColor.product.code')); ?></td>
            <td style="border-bottom: 1px solid;">
                <?php echo CHtml::encode(CHtml::value($detail, 'product.name')); ?><br />
            </td>
            <td style="text-align: right;border-bottom: 1px solid;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $detail->quantity)); ?></td>
            <td style="text-align: center;border-bottom: 1px solid;"><?php echo CHtml::encode(CHtml::value($detail, 'product.unit.name')); ?></td>
            <td style="text-align: right;border-bottom: 1px solid;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'unit_price'))); ?></td>
            <td style="text-align: right;border-bottom: 1px solid;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $detail->total)); ?></td>
        </tr>
        <?php $grandTotal += $detail->total;?>
    <?php endforeach; ?>

    <tr class="titems">
        <td colspan="3" style="border-top: 2px solid #555; text-align: right; font-weight: bold;">Total: </td>
        <td style="border-top: 2px solid #555; text-align: right; ; font-weight: bold;"><?php echo $transfer->getQuantityTotal(); ?></td>
        <td colspan="2" style="border-top: 2px solid #555;"></td>
        <td style="border-top: 2px solid #555; text-align: right; ; font-weight: bold;"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $grandTotal)); ?></td>
    </tr>  
</table>

<div>
    Catatan: <?php echo CHtml::encode(CHtml::value($transfer, 'note')); ?>
</div>

<div class="memosig">
    <div style="font-weight:bold; font-style: italic;" class="divtable">
        <div  class="divtablecell">
            <div>Diterima oleh,</div>
            <br/><br/><br/>
            <div>
                (	
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                )
            </div>


        </div>
        <div  class="divtablecell">
            <div>Dikirim oleh,</div>
            <br/><br/><br/>
            <div><?php //echo CHtml::encode(CHtml::value($delivery, 'employeeIdDelivery.name'));     ?></div>
        </div>
        <div  class="divtablecell">
            <div>Dikeluarkan oleh,</div>
            <br/><br/><br/>
            <div><?php //echo CHtml::encode(CHtml::value($delivery,'employeeIdWarehouse.name'));     ?></div>
        </div>
        <div  class="divtablecell">
            <div>Hormat kami,</div>
            <br/><br/><br/>
            <div><?php //echo CHtml::encode(CHtml::value($delivery,'employeeIdApproval.name'));      ?></div>
        </div>
    </div>
</div>