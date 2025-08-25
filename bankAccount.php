<?php

Class Account {
	private string $owner;
	protected int $balance;
	private int $accountNumber;
	
	public function __construct(string $owner, int $balance, int $accountNumber){
		$this->owner = $owner;
		$this->balance = $balance;
		$this->accountNumber = $accountNumber;
	}
	
	public function getAccountNumber(){
		return $this->accountNumber;
	}
	
	public function setOwner($newOwner){
		$this->owner = $newOwner;
	}
	
	public function deposit($amount){
		if ($amount > 0) {
			$this->balance += $amount;
		} else {
			return "Invalid amount";
		}
	}
	
	public function withdrawal($amount){
		if ($amount > 0 && $this->balance >= $amount) {
			$this->balance -= $amount;
		} else {
			return "Invalid amount";
		}
	}
	
	public function getInfo(){
		return "Owner: {$this->owner}" . "\n" . "Account Number: {$this->accountNumber}" . "\n" . "Balance: {$this->balance}" . "\n";
	}
}

Class SavingsAccount extends Account {
	private float $interestRate;
	
	public function __construct(string $owner, int $balance, int $accountNumber, float $interestRate) {
		parent::__construct($owner, $balance, $accountNumber);
		$this->interestRate = $interestRate;
	}
	
	public function addInterest(){
		$this->balance += $this->balance * $this->interestRate;
	}
}

Class Bank {
	private array $accounts;
	
	public function __construct(array $accounts = []){
		$this->accounts = $accounts;
	}
	
	public function addAccount(Account $account) {
		foreach($this->accounts as $acc) {
			if($account->getAccountNumber() === $acc->getAccountNumber()) {
				echo "This account number is already taken.\n";
				return false;
			} 
		}
		$this->accounts[] = $account;
		echo "Account successfully added: " . $account->getAccountNumber() . "\n";
		return true;
	}
	
	public function findAccount($accountNumber) {
    	foreach ($this->accounts as $acc) {
        if ($acc->getAccountNumber() === $accountNumber) {
            return $acc;
        	}
    	}
    	return null;
	}

	
	public function listAccounts(){
		foreach($this->accounts as $account) {
			echo $account->getInfo() . "\n";
		}
	}
	
	public function updateAccount($accountNumber, $updatedOwner) {
    	foreach ($this->accounts as $acc) {
        if ($acc->getAccountNumber() === $accountNumber) {
            $acc->setOwner($updatedOwner);
            echo "Account: $accountNumber updated with new owner: $updatedOwner.";
            return true;
        	}
    	}
    	return false;
	}

	public function deleteAccount($accountNumber){
		foreach($this->accounts as $key => $acc) {
			if ($acc->getAccountNumber() === $accountNumber){
				unset($this->accounts[$key]);
				$this->accounts = array_values($this->accounts);
				echo "Account $accountNumber deleted.\n";
				return true;
			}
		}
		echo "Account $accountNumber not found.\n";
		return false;
	}
}



$acc1 = new Account("John", 1000, 123456789);
$acc1->deposit(500);
$acc1->withdrawal(200);
echo $acc1->getInfo();

$Sacc = new SavingsAccount("Alice", 5000, 987654321, 0.001);
$Sacc->addInterest();
echo $Sacc->getInfo();

$aBank = new Bank();
$aBank->addAccount($acc1);
$aBank->addAccount($Sacc);
$found = $aBank->findAccount(123456789);
if ($found) {
    echo "Account found:\n" . $found->getInfo();
} else {
    echo "Account not found.\n";
}$aBank->listAccounts();