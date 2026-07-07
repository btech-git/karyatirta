<?php

class Expense extends CComponent {

    public $header;
    public $details;

    public function __construct($header, array $details) {
        $this->header = $header;
        $this->details = $details;
    }

    public function generateCodeNumber($currentMonth, $currentYear) {
        $expenseHeader = ExpenseHeader::model()->find(array(
            'order' => ' cn_ordinal DESC',
            'condition' => 'cn_year = :cn_year AND cn_month = :cn_month',
            'params' => array(':cn_year' => $currentYear, ':cn_month' => $currentMonth),
                ));

        if ($expenseHeader !== null)
            $this->header->setCodeNumber($expenseHeader->cn_ordinal, $expenseHeader->cn_month, $expenseHeader->cn_year);

        $this->header->setCodeNumberByNext($currentMonth, $currentYear);
    }

    public function addDetail($accountId) {
        $account = Account::model()->findByPk($accountId);
        
        if ($account != NULL) {
            $exist = FALSE;
            foreach ($this->details as $detail) {
                if ($detail->account_id === $account->id) {
                    $exist = TRUE;
                    break;
                }
            }

            if (!$exist) {
                $detail = new ExpenseDetail();
                $detail->account_id = $account->id;
                $this->details[] = $detail;
            }
        }
    }

    public function removeDetailAt($index) {
        array_splice($this->details, $index, 1);
    }

    public function save($dbConnection) {
        $dbTransaction = $dbConnection->beginTransaction();
        try {
            $valid = $this->validate();
            if ($valid) {
                $valid = $this->flush();
                if ($valid)
                    $dbTransaction->commit();
                else {
                    $dbTransaction->rollback();
                    $this->header->addError('error', 'Flush Error');
                }
            } else {
                $dbTransaction->rollback();
                $this->header->addError('error', 'Validate Error');
            }
        } catch (Exception $e) {
            $dbTransaction->rollback();
            $valid = false;
            $this->header->addError('error', 'Exception Error');
        }

        return $valid;
    }

    public function validate() {
        $this->header->cn_month = date('n', strtotime($this->header->date));
        $this->header->cn_year = date('y', strtotime($this->header->date));
        $valid = $this->header->validate();
        if (!$valid)
            $this->header->addError('error', 'Header Error');

        $valid = $valid && $this->validateDetailsCount();
        if (!$valid)
            $this->header->addError('error', 'Details Count Error');

        if (count($this->details) > 0) {
            foreach ($this->details as $detail) {
                $fields = array('amount', 'account_id');
                $valid = $valid && $detail->validate($fields);
                if (!$valid)
                    $this->header->addError('error', 'Details Error');
            }
        } else
            $valid = false;

        return $valid;
    }

    public function validateDetailsCount() {
        $valid = true;
        if (count($this->details) === 0) {
            $valid = false;
            $this->header->addError('error', 'Form tidak ada data untuk insert database. Minimal satu data detail untuk melakukan penyimpanan.');
        }

        return $valid;
    }

    public function flush() {
        $valid = $this->header->save(false);

        AccountJournal::model()->deleteAllByAttributes(array(
            'transaction_number' => $this->header->getCodeNumber(ExpenseHeader::CN_CONSTANT),
            'transaction_type' => AccountingJournalHelper::EXPENSE,
        ));

        $accountingJournalCredit = AccountingJournalHelper::make(
            'credit', 
            $this->header->getCodeNumber(ExpenseHeader::CN_CONSTANT), 
            $this->header->date,
            AccountingJournalHelper::EXPENSE, 
            $this->header->account_id, 
            $this->total, 
            'EXPENSE', 
            $this->header->note,
            $this->header->admin_id
        );

        $valid = $accountingJournalCredit->save(false) && $valid;

        foreach ($this->details as $detail) {
            if ($detail->amount <= 0)
                continue;
            if ($detail->isNewRecord) {
                $detail->expense_header_id = $this->header->id;
                $valid = $valid && $detail->save(false);
            } else {
                if ($detail->is_inactive == 1) {
                    $detail->delete();
                    continue;
                } else
                    $valid = $valid && $detail->save(false);
            }

            if ((int) $detail->is_inactive === 0) {

                $accountingJournalDebit = AccountingJournalHelper::make(
                    'debit', 
                    $this->header->getCodeNumber(ExpenseHeader::CN_CONSTANT), 
                    $this->header->date, 
                    AccountingJournalHelper::EXPENSE, 
                    $detail->account_id, 
                    $detail->amount, 
                    $detail->description, 
                    $detail->memo,
                    $this->header->admin_id
                );

                $valid = $accountingJournalDebit->save(false) && $valid;
            }
        }

        return $valid;
    }

    public function getTotal() {
        $total = 0.00;
        foreach ($this->details as $detail)
            if ($detail->is_inactive == 0)
                $total += $detail->amount;

        return $total;
    }

}
