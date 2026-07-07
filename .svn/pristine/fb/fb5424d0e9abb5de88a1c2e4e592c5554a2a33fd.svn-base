<div class="form">

<?php $form = $this->beginWidget('CActiveForm', array(
	'id'=>'product-form',
	'enableAjaxValidation'=>false,
)); ?>

	<p class="note">Fields with <span class="required">*</span> are required.</p>

	<?php echo $form->errorSummary($model); ?>

	<div class="row">
		<?php echo $form->labelEx($model, 'product_category_id'); ?>
		<?php echo  $form->dropDownList($model,'product_category_id', CHtml::listData(ProductCategory::model()->findAll(), 'id', 'name')); ?>
		<?php echo $form->error($model, 'product_category_id'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'code'); ?>
		<?php echo $form->textField($model, 'code', array('size'=>60, 'maxlength'=>60)); ?>
		<?php echo $form->error($model, 'code'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'name'); ?>
		<?php echo $form->textField($model, 'name', array('size'=>60, 'maxlength'=>200)); ?>
		<?php echo $form->error($model, 'name'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'size'); ?>
		<?php echo $form->textArea($model, 'size', array('rows'=>6, 'cols'=>50)); ?>
		<?php echo $form->error($model, 'size'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'brand_id'); ?>
		<?php echo  $form->dropDownList($model,'brand_id', CHtml::listData(Brand::model()->findAll(), 'id', 'name'), array('empty' => '-- no brand --')); ?>
		<?php echo $form->error($model, 'brand_id'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'selling_price'); ?>
		<?php echo $form->textField($model, 'selling_price'); ?>
		<?php echo $form->error($model, 'selling_price'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'minimum_stock'); ?>
		<?php echo $form->textField($model, 'minimum_stock'); ?>
		<?php echo $form->error($model, 'minimum_stock'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'unit_id'); ?>
		<?php echo  $form->dropDownList($model,'unit_id', CHtml::listData(Unit::model()->findAll(), 'id', 'name')); ?>
		<?php echo $form->error($model, 'unit_id'); ?>
	</div>

	<?php if (!$model->isNewRecord): ?>
        <div class="row">
            <?php echo $form->labelEx($model, 'Status'); ?>
            <?php
            echo $form->dropDownList($model, 'is_inactive', array(
                ActiveRecord::ACTIVE => ActiveRecord::ACTIVE_LITERAL,
                ActiveRecord::INACTIVE => ActiveRecord::INACTIVE_LITERAL
            ));
            ?>
            <?php echo $form->error($model, 'is_inactive'); ?>
        </div>
        <?php endif; ?>

	<div class="row buttons">
		<?php echo CHtml::submitButton($model->isNewRecord ? 'Create' : 'Save'); ?>
	</div>

<?php $this->endWidget(); ?>

</div><!-- form -->