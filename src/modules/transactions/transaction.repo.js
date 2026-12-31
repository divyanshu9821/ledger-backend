import { getClientById } from "../clients/client.repo.js";

const demoTransactionData = {
    id: 1,
    payee: 1,
    payer: 2,
    amount: 100,
    deductionPercentage: 3
}

function transactionDTO(rawTransactionRow){
    return {
        id: rawTransactionRow.id,
        payee: getClientById(rawTransactionRow.payeeId),
        payer: getClientById(rawTransactionRow.payerId),
        amount: rawTransactionRow.amount,
        deductionPercentage: rawTransactionRow.deductionPercentage
    }
}

function getDeduction(amount, deductionPercentage){
    const deductionAmount = amount * deductionPercentage / 100
    return {
        deductionAmount,
        netPayble : amount - deductionAmount
    }
}

export function updateClientsBalance(payerId, payeeId, amount){
    // if payerId update clients set balance = balance - @amount where id = @payerId and balance >= @amount
    // udpate clients set balance = balance + amount where id = @payeeId
}

export function insertTransaction(payerId = null, payeeId, amount, deductionPercentage){
    // insert into transactions(payerId, payeeId, amount, deductionPercentage) 
    // values(@payerId, @payeeId, @amount, @deductionPercentage)
    const deductionProcessedObj = getDeduction(amount, deductionPercentage)
    updateClientsBalance(payerId, payeeId, deductionProcessedObj.netPayble)
    return transactionDTO(demoTransactionData)
}