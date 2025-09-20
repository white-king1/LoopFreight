<?php
namespace App\Mail;

use Illuminate\Mail\Mailable;

class WalletDebitedMail extends Mailable
{
    public $user;
    public $amount;
    public $transaction;

    public function __construct($user, $amount, $transaction)
    {
        $this->user = $user;
        $this->amount = $amount;
        $this->transaction = $transaction;
    }

    public function build()
    {
        return $this->subject('Your Wallet has been Debited')
            ->view('emails.wallet_debited');
    }
}
