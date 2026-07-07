<table style="border: 1px solid">
    <tr style="background-color: skyblue">
        <th style="text-align: center">Nama Barang</th>
        <th style="text-align: center">Size</th>
        <th style="text-align: center">Merk</th>
        <th style="text-align: center">Quantity</th>
        <th style="text-align: center">Satuan</th>
        <th style="text-align: center">Harga Satuan</th>
        <th style="text-align: center">Diskon (%)</th>
        <th style="text-align: center">Total</th>
        <th style="text-align: center"></th>
    </tr>
    <?php foreach ($saleOrder->details as $i => $detail): ?>
        <tr style="background-color: azure">
            <td>
                <?php echo CHtml::activeHiddenField($detail, "[$i]product_id"); ?>
                <?php echo CHtml::activeTextField($detail, "[$i]product_name", array('size' => 50, 'maxLength' => 100)); ?>
            </td>

            <td style="text-align:center; width: 10%">
                <?php echo CHtml::encode(CHtml::value($detail, 'product.size')); ?>
            </td>

            <td style="text-align:center; width: 10%">
                <?php echo CHtml::encode(CHtml::value($detail, 'product.brand.name')); ?>
            </td>

            <td style="text-align:center; width: 10%">
                <?php echo CHtml::activeTextField($detail, "[$i]quantity", array('size' => 5, 'maxLength' => 20,
                    'onchange' => CHtml::ajax(array(
                        'type' => 'POST',
                        'dataType' => 'JSON',
                        'url' => CController::createUrl('ajaxJsonTotal', array('id' => $saleOrder->header->id, 'index' => $i)),
                        'success' => 'function(data) {
                            $("#total_' . $i . '").html(data.total);
                            $("#sub_total").html(data.subTotal);
                            $("#sub_total_qty").html(data.quantityTotal);
                            $("#tax").html(data.tax);
                            $("#grand_total").html(data.grandTotal);
                            $("#taxValue").html(data.taxValue);
                            $("#discountPercentage").html(data.discountPercentage);
                        }',
                    )),
                )); ?>
                <?php echo CHtml::error($detail, 'quantity'); ?>
            </td>
            <td style="text-align: center; width: 5%">
                <?php echo CHtml::encode(CHtml::value($detail, 'product.unit.name')); ?>
            </td>
            <td style="text-align:center; width: 10%">
                <?php
                echo CHtml::activeTextField($detail, "[$i]unit_price", array('size' => 15, 'maxLength' => 20,
                    'onchange' => CHtml::ajax(array(
                        'type' => 'POST',
                        'dataType' => 'JSON',
                        'url' => CController::createUrl('ajaxJsonTotal', array('id' => $saleOrder->header->id, 'index' => $i)),
                        'success' => 'function(data) {
                            $("#total_' . $i . '").html(data.total);
                            $("#sub_total").html(data.subTotal);
                            $("#tax").html(data.tax);
                            $("#grand_total").html(data.grandTotal);
                            $("#taxValue").html(data.taxValue);
                            $("#discountPercentage").html(data.discountPercentage);
                            $("#amount_'.$i.'").html(data.amount);
                        }',
                    )),
                )); ?>
                <div id="amount_<?php echo $i; ?>" style="text-align: left; font-size: smaller">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'unit_price'))); ?>
                </div>
                <?php echo CHtml::error($detail, 'unit_price'); ?>
            </td>
            <td style="text-align:center; width: 10%">
                <?php echo CHtml::activeTextField($detail, "[$i]discount", array('size' => 3, 'maxLength' => 5,
                    'onchange' => CHtml::ajax(array(
                        'type' => 'POST',
                        'dataType' => 'JSON',
                        'url' => CController::createUrl('ajaxJsonTotal', array('id' => $saleOrder->header->id, 'index' => $i)),
                        'success' => 'function(data) {
                            $("#total_' . $i . '").html(data.total);
                            $("#sub_total").html(data.subTotal);
                            $("#tax").html(data.tax);
                            $("#grand_total").html(data.grandTotal);
                            $("#taxValue").html(data.taxValue);
                            $("#discountPercentage").html(data.discountPercentage);
                        }',
                    )),
                )); ?>
                <?php echo CHtml::error($detail, 'discount'); ?>
            </td>
            <td style="text-align: right; width: 15%">
                <span id="total_<?php echo $i; ?>">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $detail->total)); ?>
                </span>
            </td>
            <td style="width: 5%">
                <?php if ($detail->isNewRecord): ?>
                    <?php echo CHtml::button('Delete', array(
                        'onclick' => CHtml::ajax(array(
                            'type' => 'POST',
                            'url' => CController::createUrl('ajaxHtmlRemoveProduct', array('id' => $saleOrder->header->id, 'index' => $i)),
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
        <td colspan="3" style="text-align: right">Total Qty</td>
        <td style="text-align: center">
            <span id="sub_total_qty">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $saleOrder->getQuantityTotal())); ?>
            </span>
        </td>
        <td colspan="3" style="text-align: right">Sub Total:</td>
        <td style="text-align: right">
            <span id="sub_total">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $saleOrder->getSubTotal())); ?>
            </span>
        </td>
        <td></td>
    </tr>
    
	<tr style="background-color: aquamarine">
        <td colspan="7" style="text-align:right">
            Uang Muka 
        </td>
        <td style="text-align: right">
			<?php echo CHtml::activeTextField($saleOrder->header, 'downpayment_value', array('size' => 10, 'maxLength' => 20,
                'onchange' => CHtml::ajax(array(
                    'type' => 'POST',
                    'dataType' => 'JSON',
                    'url' => CController::createUrl('ajaxJsonGrandTotal', array('id' => $saleOrder->header->id)),
                    'success' => 'function(data) {
                        $("#grand_total").html(data.grandTotal);
                        $("#taxValue").html(data.taxValue);
                    }',
                )),
            )); ?>
        </td>
		<td></td>
    </tr>
    <tr id="tax_tr" style="background-color: aquamarine">
        <td colspan="7" style="text-align:right">
            PPN 
            <span id="taxPercentage">
                <?php echo CHtml::encode(CHtml::value($saleOrder, 'taxPercentage')); ?>
            </span>
            %
        </td>
        <td style="text-align: right">
            <span id="taxValue">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $saleOrder->calculatedTax)); ?>
            </span>
        </td>
        <td></td>
    </tr>
    <tr style="background-color: aquamarine">
        <td colspan="7" style="text-align: right">Ongkos Kirim:</td>
        <td style="text-align: right">
            <?php echo CHtml::activeTextField($saleOrder->header, 'shipping_fee', array('size' => 10, 'maxLength' => 20,
                'onchange' => CHtml::ajax(array(
                    'type' => 'POST',
                    'dataType' => 'JSON',
                    'url' => CController::createUrl('ajaxJsonGrandTotal', array('id' => $saleOrder->header->id)),
                    'success' => 'function(data) {
                        $("#grand_total").html(data.grandTotal);
                        $("#taxValue").html(data.taxValue);
                    }',
                )),
            )); ?>
            <?php echo CHtml::error($saleOrder->header, 'shipping_fee'); ?>
        </td>
        <td></td>
    </tr>
    <tr style="background-color: aquamarine">
        <td colspan="7" style="font-weight: bold; text-align: right">Grand Total:</td>
        <td style="font-weight: bold; text-align: right">
            <span id="grand_total">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($saleOrder->header, 'memoGrandTotal'))); ?>
            </span>
        </td>
        <td></td>
    </tr>
</table>
