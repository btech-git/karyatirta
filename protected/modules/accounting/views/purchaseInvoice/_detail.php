<table style="border: 1px solid">
    <tr style="background-color: skyblue">
        <th style="text-align: center">Kode</th>
        <th style="text-align: center">Nama Barang</th>
        <th style="text-align: center">Size</th>
        <th style="text-align: center">Merk</th>
        <th style="text-align: center">Jumlah</th>
        <th style="text-align: center">Satuan</th>
        <th style="text-align: center">Harga Satuan</th>
        <th style="text-align: center">Diskon</th>
        <th style="text-align: center">Total</th>
    </tr>
    <?php foreach ($purchaseInvoice->details as $i => $detail): ?>
        <tr style="background-color: azure">
            <td style="text-align: center">
                <?php echo CHtml::errorSummary($detail); ?>
                <?php echo CHtml::encode(CHtml::value($detail, 'receiveDetail.purchaseDetail.product.code')); ?>
            </td>
            <td>
                <?php echo CHtml::activeHiddenField($detail, "[$i]receive_detail_id"); ?>
                <?php echo CHtml::encode(CHtml::value($detail, 'receiveDetail.purchaseDetail.product.name')); ?>
            </td>

            <td style="text-align:center; width: 10%">
                <?php echo CHtml::encode(CHtml::value($detail, 'receiveDetail.purchaseDetail.product.size')); ?>
            </td>

            <td style="text-align:center; width: 10%">
                <?php echo CHtml::encode(CHtml::value($detail, 'receiveDetail.purchaseDetail.product.brand.name')); ?>
            </td>

            <td style="text-align:center; width: 10%">
                <?php echo CHtml::activeTextField($detail, "[$i]quantity", array('maxLength' => 10, 'size' => 5)); ?>
                <?php echo CHtml::error($detail, 'quantity'); ?>
            </td>
            
            <td style="text-align: center; width: 5%">
                <?php echo CHtml::encode(CHtml::value($detail, 'receiveDetail.purchaseDetail.product.unit.name')); ?>
            </td>
            
            <td style="text-align:right; width: 10%">
                <?php echo CHtml::activeTextField($detail, "[$i]unit_price", array('maxLength' => 18, 'size' => 10)); ?>
                <?php echo CHtml::error($detail, 'unit_price'); ?>
            </td>
            
            <td style="text-align:center; width: 10%">
                <?php echo CHtml::activeTextField($detail, "[$i]discount", array('maxLength' => 10, 'size' => 5)); ?>
                <?php echo CHtml::error($detail, 'discount'); ?>
            </td>
            
            <td style="text-align: right; width: 15%">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $detail->total)); ?>
            </td>

        </tr>
    <?php endforeach; ?>
    <tr style="background-color: aquamarine">
        <td colspan="4" style="text-align: right">Total:</td>
        <td style="text-align: center">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $purchaseInvoice->header->receiveHeader->getSubTotalQuantity())); ?>

        </td>
        <td colspan="3" style="text-align: right">Sub Total:</td>
        <td style="text-align: right">
            <span id="sub_total">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $purchaseInvoice->getSubTotal())); ?>
            </span>
        </td>
    </tr>
    <tr id="tax_tr" style="background-color: aquamarine">
        <td colspan="8" style="text-align:right">
            Discount 
            <span id="taxPercentage">
                <?php echo CHtml::encode(CHtml::value($purchaseInvoice->header, 'receiveHeader.purchaseHeader.discount_percentage')); ?>
            </span>
            %
        </td>
        <td style="text-align: right">
            <span id="taxValue">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $purchaseInvoice->header->receiveHeader->purchaseHeader->discount_value)); ?>
            </span>
        </td>

    </tr>
    <tr id="tax_tr" style="background-color: aquamarine">
        <td colspan="8" style="text-align:right">
            PPN 
            <span id="taxPercentage">
                <?php echo CHtml::encode(CHtml::value($purchaseInvoice, 'taxPercentage')); ?>
            </span>
            %
        </td>
        <td style="text-align: right">
            <span id="taxValue">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $purchaseInvoice->calculatedTax)); ?>
            </span>
        </td>

    </tr>
    <tr style="background-color: aquamarine">
        <td colspan="8" style="font-weight: bold; text-align: right">Grand Total:</td>
        <td style="font-weight: bold; text-align: right">
            <span id="grand_total">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $purchaseInvoice->getGrandTotal())); ?>
            </span>
        </td>
    </tr>
    <tr style="background-color: aquamarine">
        <td colspan="8" style="text-align:right">
            Uang Muka 
            <span id="downPaymentPercentage">
                <?php
                echo CHtml::activeTextField($purchaseInvoice->header, "downpayment_percentage", array('size' => 1, 'maxLength' => 20,
                    'onchange' => CHtml::ajax(array(
                        'type' => 'POST',
                        'dataType' => 'JSON',
                        'url' => CController::createUrl('ajaxJsonDownPaymentValue', array('id' => $purchaseInvoice->header->id)),
                        'success' => 'function(data) {
								$("#downPaymentValue").html(data.downPaymentValue);
							}',
                    )),
                ));
                ?>
            </span>
            %
        </td>
        <td style="text-align: right">
            <span id="downPaymentValue">
                <?php
                echo CHtml::activeTextField($purchaseInvoice->header, "downpayment_value", array('size' => 10, 'maxLength' => 20,
                    'onchange' => CHtml::ajax(array(
                        'type' => 'POST',
                        'dataType' => 'JSON',
                        'url' => CController::createUrl('ajaxJsonDownPaymentPercentage', array('id' => $purchaseInvoice->header->id)),
                        'success' => 'function(data) {
								$("#downPaymentPercentage").html(data.downPaymentPercentage);
							}',
                    )),
                ));
                ?>
            </span>
        </td>

    </tr>

</table>

<script>
    //hide total and ppn when page starts. Since the default value is non-tax, it will always hide the total and ppn.
    window.onload = hideShowTotalAndPpn();

    function hideShowTotalAndPpn()
    {
    var isTax = document.getElementById('PurchaseInvoiceHeader_is_tax').value;

    if (isTax == 0){
    //document.getElementById('total_tr').style.display = 'none';
    document.getElementById('tax_tr').style.display = 'none';
    }
    else{
    //document.getElementById('total_tr').style.display = '';
    document.getElementById('tax_tr').style.display = '';
    }
    }
</script>

