<table style="border: 1px solid">
    <tr style="background-color: skyblue">
        <th style="text-align: center; width: 10%">Code</th>
        <th style="text-align: center">Nama Barang</th>
        <th style="text-align: center; width: 15%">Size</th>
        <th style="text-align: center; width: 15%">Merk</th>
        <th style="text-align: center; width: 10%">Quantity</th>
        <th style="text-align: center; width: 5%"></th>
    </tr>

    <?php foreach ($saleIndent->details as $i => $detail): ?>
        <tr style="background-color: azure">
<!--code            -->
            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($detail, 'product.code')); ?>
            </td>
<!--nama barang            -->
            <td>
                <?php echo CHtml::activeHiddenField($detail, "[$i]product_id"); ?>
                <?php echo CHtml::encode(CHtml::value($detail, 'product.name')); ?>
            </td>
<!--size-->
            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($detail, 'product.size')); ?>
            </td>
<!--Brand-->
            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($detail, 'product.brand.name')); ?>
            </td>
<!--                Quantity-->
            <td style="text-align: center;">
                <?php echo CHtml::activeTextField($detail, "[$i]quantity", array('size' => 5, 'maxLength' => 20,
                    'onchange' => CHtml::ajax(array(
                        'type' => 'POST',
                        'dataType' => 'JSON',
                        'url' => CController::createUrl('ajaxJsonTotal', array('id' => $saleIndent->header->id, 'index' => $i)),
                        'success' => 'function(data) {
                            $("#total_quantity").html(data.totalQuantity);
                        }',
                    )),
                )); ?>
                <?php echo CHtml::error($detail, 'quantity'); ?>
            </td>
<!--            DEleted-->
            <td>
                <?php if ($detail->isNewRecord): ?>
                    <?php echo CHtml::button('Delete', array(
                        'onclick' => CHtml::ajax(array(
                            'type' => 'POST',
                            'url' => CController::createUrl('ajaxHtmlRemoveProduct', array('id' => $saleIndent->header->id, 'index' => $i)),
                            'update' => '#detail_div',
                        )),
                    )); ?>
                <?php else: ?>
                    <?php echo CHtml::activeDropDownList($detail, "[$i]is_inactive", array(
                        ActiveRecord::ACTIVE => 'Active', 
                        ActiveRecord::INACTIVE => 'Inactive'
                    )); ?>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
<!--     //Line bawah    -->
    <tr style="background-color: aquamarine">
        <td style="text-align: right; font-weight: bold" colspan="4">Total:</td>
        <td style="text-align: center; font-weight: bold">
            <span id="total_quantity">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $saleIndent->header->totalQuantity)); ?>
            </span>
        </td>
        <td></td>
    </tr>
<!--Line Bawah 2-->
</table>
