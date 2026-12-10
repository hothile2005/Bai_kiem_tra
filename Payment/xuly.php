<?php
    Abstract class Payment{
        abstract public function pay($amount):void;

    }
    class VisaPayment extends Payment{
        public function pay($amount):void{
            echo "Thanh toán bằng Visa: $amount VND";
        }
    }
    class MomoPayment extends Payment{
        public function pay($amount):void{
            echo "Thanh toán bằng Momo: $amount VND";
        }
    }
    class PaypalPayment extends Payment{
        public function pay($amount):void{
            echo "Thanh toán bằng PaypalPayment";
        }
    }

?>
