<?php

/**
 * @property integer $id
 * @property integer $cn_ordinal
 * @property integer $cn_month
 * @property integer $cn_year
 * @property string $date
 * @property string $note
 * @property integer $warehouse_id_from
 * @property integer $warehouse_id_to
 * @property integer $admin_id
 * @property integer $is_inactive
 *
 * @property TransferDetail[] $transferDetails
 * @property Warehouse $warehouseIdFrom
 * @property Warehouse $warehouseIdTo
 * @property Admin $admin
 */
class TransferHeaderBase extends MonthlyTransactionActiveRecord
{
	public function tableName()
	{
		return 'tblkt_transfer_header';
	}

	public function rules()
	{
		return array(
			array('cn_ordinal, cn_month, cn_year, date, warehouse_id_from, warehouse_id_to, admin_id', 'required'),
			array('cn_ordinal, cn_month, cn_year, warehouse_id_from, warehouse_id_to, admin_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('note', 'safe'),
			// The following rule is used by search().
			array('id, cn_ordinal, cn_month, cn_year, date, note, warehouse_id_from, warehouse_id_to, admin_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'transferDetails' => array(self::HAS_MANY, 'TransferDetail', 'transfer_header_id'),
			'warehouseIdFrom' => array(self::BELONGS_TO, 'Warehouse', 'warehouse_id_from'),
			'warehouseIdTo' => array(self::BELONGS_TO, 'Warehouse', 'warehouse_id_to'),
			'admin' => array(self::BELONGS_TO, 'Admin', 'admin_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'cn_ordinal' => 'Cn Ordinal',
			'cn_month' => 'Cn Month',
			'cn_year' => 'Cn Year',
			'date' => 'Date',
			'note' => 'Note',
			'warehouse_id_from' => 'Warehouse Id From',
			'warehouse_id_to' => 'Warehouse Id To',
			'admin_id' => 'Admin',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.cn_ordinal', $this->cn_ordinal);
		$criteria->compare('t.cn_month', $this->cn_month);
		$criteria->compare('t.cn_year', $this->cn_year);
		$criteria->compare('t.date', $this->date, true);
		$criteria->compare('t.note', $this->note, true);
		$criteria->compare('t.warehouse_id_from', $this->warehouse_id_from);
		$criteria->compare('t.warehouse_id_to', $this->warehouse_id_to);
		$criteria->compare('t.admin_id', $this->admin_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
