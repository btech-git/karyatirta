<table style="border: 1px solid">
    <tr style="background-color: skyblue">
        <th style="text-align: center; width: 15%">Invoice #</th>
        <th style="text-align: center; width: 15%">Tanggal</th>
        <th style="text-align: center; width: 15%">Akun</th>
        <th style="text-align: center; width: 15%">Total Faktur</th>
        <th style="text-align: center; width: 15%">Jumlah Bayar</th>
        <th style="text-align: center">Memo</th>
        <th style="width: 5%"></th>
    </tr>
    <?php foreach ($purchasePayment->details as $i => $detail): ?>
 
        <?php $purchaseInvoiceHeader = $detail->purchaseInvoiceHeader; ?>

        <tr style="background-color: azure">
            <td>
                <?php echo CHtml::activeHiddenField($detail, "[$i]purchase_invoice_header_id"); ?>
                <?php echo CHtml::encode($purchaseInvoiceHeader->getCodeNumber(PurchaseInvoiceHeader::CN_CONSTANT)); ?>
            </td>
            
            <td>
                <?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($purchaseInvoiceHeader, 'date')))); ?>
            </td>
            <td style="text-align: center; margin-left: 20%">
                <?php echo CHtml::activeDropDownList($detail, "[$i]account_id", CHtml::listData(Account::model()->findAll(array(
                    'condition' => 't.account_category_id IN (1, 2)',
                )), 'id', 'name'), array(
                    'empty' => '-- Pilih --'
                )); ?>
                <?php echo CHtml::error($detail, 'account_id'); ?>
            </td>
            <td style="text-align: right">
                <?php if ($purchasePayment->header->isNewRecord): ?>
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($purchaseInvoiceHeader, 'totalRemaining'))); ?>
                <?php else: ?>
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($purchaseInvoiceHeader, 'grandTotal'))); ?>
                <?php endif; ?>
            </td>
            
            <td style="text-align:center">
                <?php echo CHtml::activeTextField($detail, "[$i]amount", array('size' => 10, 'maxlength' => 60,
                    'onchange' => CHtml::ajax(array(
                        'type' => 'POST',
                        'dataType' => 'JSON',
                        'url' => CController::createUrl('ajaxJsonTotal', array('id' => $purchasePayment->header->id, 'index' => $i)),
                        'success' => 'function(data) {
							$("#amount_' . $i . '").html(data.amount);
							$("#totalPayment").html(data.totalPayment);
						}',
                    )),
                )); ?>
                <div id="amount_<?php echo $i; ?>" style="text-align: right; font-size: smaller; margin-left: 15px;">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'amount'))); ?>
                    <?php echo CHtml::error($detail, 'amount'); ?>
                </div>

            </td>
            
            <td style="text-align:center">
                <?php echo CHtml::activeTextField($detail, "[$i]memo", array('size' => 20, 'maxlength' => 100)); ?>
            </td>
            
            <td style="width: 5%">
                <?php if ($detail->isNewRecord): ?>
                    <?php
                    echo CHtml::button('Delete', array(
                        'onclick' => CHtml::ajax(array(
                            'type' => 'POST',
                            'url' => CController::createUrl('ajaxHtmlRemoveDetail', array('id' => $purchasePayment->header->id, 'index' => $i)),
                            'update' => '#detail_div',
                        )),
                    ));
                    ?>
                <?php else: ?>
                    <?php echo CHtml::activeDropDownList($detail, "[$i]is_inactive", array(ActiveRecord::ACTIVE => 'Active', ActiveRecord::INACTIVE => 'Inactive')); ?>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    <tr style="background-color: aquamarine">
        <td colspan="3" style="font-weight: bold; text-align: right">TOTAL</td>
        <td style="font-weight: bold; text-align: right">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchasePayment->totalInvoice)); ?>
        </td>
        <td style="font-weight: bold; text-align: right">
            <span id="totalPayment">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $purchasePayment->totalPayment)); ?>
            </span>
        </td>
        <td colspan="2"></td>
    </tr>
</table>
