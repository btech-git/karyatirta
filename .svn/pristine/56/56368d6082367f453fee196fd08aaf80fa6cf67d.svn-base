<table style="border: 1px solid">
    <tr style="background-color: skyblue">
        <th style="text-align: center; width: 15%">Nomor Faktur</th>
        <th style="text-align: center; width: 15%">Tanggal</th>
        <th style="text-align: center; width: 15%">Total Faktur</th>
        <th style="text-align: center; width: 15%">Jumlah Bayar</th>
        <th style="text-align: center">Memo</th>
        <th style="width: 5%"></th>
    </tr>
    <?php foreach ($salePayment->details as $i => $detail): ?> 
        <?php $saleOrderHeader = $detail->saleOrderHeader; ?>

        <tr style="background-color: azure">
            <td>
                <?php echo CHtml::activeHiddenField($detail, "[$i]sale_order_header_id"); ?>
                <?php echo CHtml::encode($saleOrderHeader->getCodeNumber(SaleOrderHeader::CN_CONSTANT)); ?>
            </td>
            <td>
                <?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($saleOrderHeader, 'date')))); ?>
            </td>
            <td style="text-align: right">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($saleOrderHeader, 'grand_total'))); ?>
            </td>
            <td style="text-align:center">
                <?php
                echo CHtml::activeTextField($detail, "[$i]amount", array('size' => 10, 'maxlength' => 18,
                    'onchange' => CHtml::ajax(array(
                        'type' => 'POST',
                        'dataType' => 'JSON',
                        'url' => CController::createUrl('ajaxJsonTotal', array('id' => $salePayment->header->id, 'index' => $i)),
                        'success' => 'function(data) {
							$("#amount_' . $i . '").html(data.amount);
							$("#totalPayment").html(data.totalPayment);
						}',
                    )),
                ));
                ?>
                <div id="amount_<?php echo $i; ?>" style="text-align: right; font-size: smaller; margin-left: 15px;">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'amount'))); ?>
                </div>
                <?php echo CHtml::error($detail, 'amount'); ?>
            </td>
            
            <td style="text-align:center">
                <?php echo CHtml::activeTextField($detail, "[$i]memo", array('size' => 35, 'maxlength' => 100)); ?>
            </td>
            
            <td style="width: 5%">
                <?php if ($detail->isNewRecord): ?>
                    <?php echo CHtml::button('Delete', array(
                        'onclick' => CHtml::ajax(array(
                            'type' => 'POST',
                            'url' => CController::createUrl('ajaxHtmlRemoveDetail', array('id' => $salePayment->header->id, 'index' => $i)),
                            'update' => '#detail_div',
                        )),
                    )); ?>
                <?php else: ?>
                    <?php echo CHtml::activeDropDownList($detail, "[$i]is_inactive", array(ActiveRecord::ACTIVE => 'Active', ActiveRecord::INACTIVE => 'Inactive')); ?>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    <tr style="background-color: aquamarine">
        <td colspan="2" style="font-weight: bold; text-align: right">TOTAL</td>
        <td style="font-weight: bold; text-align: right">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $salePayment->totalInvoice)); ?>
        </td>
        <td style="font-weight: bold; text-align: right">
            <span id="totalPayment">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $salePayment->totalPayment)); ?>
            </span>
        </td>
        <td colspan="2"></td>
    </tr>
</table>
