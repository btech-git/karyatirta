<table style="border: 1px solid">
    <tr style="background-color: skyblue">
        <th style="text-align: center">Nama Barang</th>
        <th style="text-align: center; width: 5%">Ukuran</th>
        <th style="text-align: center; width: 5%">Stok</th>
        <th style="text-align: center; width: 5%">Jumlah</th>
        <th style="text-align: center; width: 5%">Satuan</th>
        <th style="text-align: center; width: 5%">Harga</th>
        <th style="text-align: center; width: 5%">Total</th>
        <th style="text-align: center; width: 5%"></th>
    </tr>
    <?php foreach ($transfer->details as $i => $detail): ?>
        <tr style="background-color: azure">
            <td>
                <?php echo CHtml::activeHiddenField($detail, "[$i]product_id"); ?>
                <?php echo CHtml::encode(CHtml::value($detail, 'product.name')); ?>
            </td>
            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($detail, 'product.size')); ?>
            </td>
            <td style="text-align: center">
                <?php echo CHtml::hiddenField("current_stock_{$i}", ($currentStock = $detail->getCurrentStock($transfer->header->warehouse_id_from))); ?>
                <span><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $currentStock)); ?></span>
            </td>
            <td style="text-align: center">
                <?php
                echo CHtml::activeTextField($detail, "[$i]quantity", array('size' => 7, 'maxLength' => 20,
                    'onchange' => 'if (parseInt($(this).val()) > parseInt($("#current_stock_' . $i . '").val())) $(this).val($("#current_stock_' . $i . '").val())
						$.ajax({
								type: "POST",
								dataType: "JSON",
								url: "' . CController::createUrl('ajaxJsonTotal', array('id' => $transfer->header->id, 'index' => $i)) . '",
								data: $("form").serialize(),
								success: function(data) {
									$("#total_' . $i . '").html(data.total);
									$("#sub_total").html(data.subTotal);
                                                                        $("#sub_total_qty").html(data.subTotalQuantity);
								},
							});	
					',
                ));
                ?>
                <?php echo CHtml::error($detail, 'quantity'); ?>
            </td>
            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($detail, 'product.unit.name')); ?>
            </td>
            <td style="text-align: center">
                <?php
                echo CHtml::activeTextField($detail, "[$i]unit_price", array('size' => 7, 'maxLength' => 20,
                    'onchange' => CHtml::ajax(array(
                        'type' => 'POST',
                        'dataType' => 'JSON',
                        'url' => CController::createUrl('ajaxJsonTotal', array('id' => $transfer->header->id, 'index' => $i)),
                        'success' => 'function(data) {
							$("#total_' . $i . '").html(data.total);
							$("#sub_total").html(data.subTotal);
						}',
                    )),));
                ?>
                <?php echo CHtml::error($detail, 'unit_price'); ?>
            </td>
            <td style="text-align: right">
                <span id="total_<?php echo $i; ?>">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'total'))); ?>
                </span>
            </td>
            <td>
                <?php
                echo CHtml::button('Delete', array(
                    'onclick' => CHtml::ajax(array(
                        'type' => 'POST',
                        'url' => CController::createUrl('AjaxHtmlRemoveProduct', array('id' => $transfer->header->id, 'index' => $i)),
                        'update' => '#detail_div',
                    )),
                ));
                ?>
            </td>
        </tr>
    <?php endforeach; ?>
    <tr style="background-color: aquamarine">
        <td style="text-align: right; font-weight: bold" colspan="3">Total:</td>
        <td style="text-align: right; font-weight: bold">
            <span id="sub_total_qty">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $transfer->subTotalQuantity)); ?>
            </span>
        </td>
        <td style="text-align: right; font-weight: bold" colspan="2">Sub Total:</td>
        <td style="text-align: right; font-weight: bold">
            <span id="sub_total">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $transfer->subTotal)); ?>
            </span>
        </td>
        <td></td>

    </tr>

</table>