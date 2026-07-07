<?php

/**
 * @property integer $id
 * @property string $code_number
 */
class TaxNumberBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblkt_tax_number';
	}

	public function rules()
	{
		return array(
			array('code_number', 'required'),
			array('code_number', 'length', 'max'=>20),
			// The following rule is used by search().
			array('id, code_number', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'code_number' => 'Code Number',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.code_number', $this->code_number, true);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
