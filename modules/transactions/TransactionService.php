<?php

namespace modules\transactions;

use modules\transactions\TransactionRepository;
use modules\transactions\TransactionMapper;

final class TransactionService
{
    public function __construct(private TransactionRepository $transactionRepo) {}
    public function insert(){

    }
    public function statementByClientId(){
        
    }
}
