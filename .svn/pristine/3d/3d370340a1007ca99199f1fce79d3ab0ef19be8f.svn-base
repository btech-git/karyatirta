<table style="border: 1px solid">
    <tr style="background-color: skyblue">
        <th style="text-align: center">Nama Barang</th>
        <th style="text-align: center; width: 5%">Ukuran</th>
        <th style="text-align: center; width: 10%">Qty Order</th>
        <th style="text-align: center; width: 10%">Belum Terima</th>
        <th style="text-align: center; width: 10%">Qty Terima</th>
        <th style="text-align: center; width: 5%">Satuan</th>
        <th style="text-align: center; width: 5%"></th>
    </tr>

    <?php foreach ($receive->details as $i => $detail): ?>
     
        <tr style="background-color: azure">
            <td>
                <?php echo CHtml::activeHiddenField($detail, "[$i]purchase_detail_id"); ?>
                 <?php echo CHtml::encode(CHtml::value($detail, 'purchaseDetail.product.name')); ?>
            </td>
            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($detail, 'purchaseDetail.product.size')); ?>
            </td>

            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($detail, 'purchaseDetail.quantity')); ?>
            </td>

            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($detail, 'purchaseQuantityRemaining')); ?>
                <?php echo CHtml::hiddenField("purchase_quantity_{$i}", CHtml::value($detail, 'purchaseQuantityRemaining')); ?>
            </td>

            <td>
                <?php if ($receive->header->isNewRecord): ?>
                    <?php echo CHtml::activeTextField($detail, "[$i]quantity", array('size' => 5, 'maxlength' => 10,
                        'onchange' => '
							if (parseInt($(this).val()) > parseInt($("#purchase_quantity_' . $i . '").val())) 
								$(this).val($("#purchase_quantity_' . $i . '").val()) 
                        ' . CHtml::ajax(array(
                            'type' => 'POST',
                            'dataType' => 'JSON',
                            'url' => CController::createUrl('ajaxJsonTotal', array('id' => $receive->header->id, 'index' => $i)),
                            'success' => 'function(data) {
                                $("#sub_total").html(data.subTotal);
                            }',
                        )),
                    )); ?>
                <?php else: //update doesn't have javascript validation'?>
                    <?php echo CHtml::activeTextField($detail, "[$i]quantity", array('size' => 5, 'maxlength' => 10)); ?>
                <?php endif; ?>

                <?php echo CHtml::error($detail, 'quantity'); ?>
            </td>

            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($detail, 'purchaseDetail.product.unit.name')); ?>
            </td>

            <td>
                <?php if ($detail->isNewRecord): ?>
                    <?php
                    echo CHtml::button('Delete', array(
                        'onclick' => CHtml::ajax(array(
                            'type' => 'POST',
                            'url' => CController::createUrl('ajaxHtmlRemoveDetail', array('id' => $receive->header->id, 'index' => $i)),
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
        <td style="text-align: right; font-weight: bold" colspan="4">Total:</td>
        <td style="text-align: center; font-weight: bold">
            <span id="sub_total">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $receive->subTotalQuantity)); ?>
            </span>
        </td>
        <td colspan="2"></td>
    </tr>
</table>