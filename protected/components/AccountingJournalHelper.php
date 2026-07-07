<?php

class AccountingJournalHelper extends CComponent
{
	const PURCHASE_INVOICE = 1;
	const PURCHASE_PAYMENT = 2;
	const PURCHASE_RETURN = 3;
	const SALE_ORDER = 4;
	const SALE_PAYMENT = 5;
	const SALE_RETURN = 6;
	const ADJUSTMENT_STOK = 7;
	const DEPOSIT = 8;
	const EXPENSE = 9;
	const JOURNAL_VOUCHER = 10;
	const SALE_DOWNPAYMENT = 11;

	public static function make($type, $transactionNumber, $transactionDate, $transactionType, $accountId, $total, $transactionSubject, $transactionNote, $transactionAdmin)
	{
		$accountingJournal = new AccountJournal();
		$accountingJournal->transaction_number = $transactionNumber;
		$accountingJournal->date = $transactionDate; 
		$accountingJournal->transaction_type = $transactionType;
		$accountingJournal->account_id = $accountId;
		$accountingJournal->transaction_subject = $transactionSubject;
		$accountingJournal->note = $transactionNote;
		$accountingJournal->admin_id = $transactionAdmin;

		$accountingJournal->$type = $total;
              
		return $accountingJournal;
	}
}