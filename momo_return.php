<?php
require('admin/inc/db_config.php');
require('admin/inc/essentials.php');

session_start();

if(isset($_GET['resultCode']))
{
    $orderId = $_GET['orderId'];
    $resultCode = $_GET['resultCode'];
    $message = $_GET['message'];

    // Lấy booking theo order_id
    $slct = mysqli_query($con, "SELECT booking_id FROM booking_order WHERE order_id='$orderId'");
    $data = mysqli_fetch_assoc($slct);

    if($resultCode == 0){
        // SUCCESS
        mysqli_query($con,"UPDATE booking_order SET 
            booking_status='Đã Thanh Toán',
            trans_status='TXN_SUCCESS',
            trans_resp_msg='$message'
            WHERE order_id='$orderId'");
    } else {
        // FAIL
        mysqli_query($con,"UPDATE booking_order SET 
            booking_status='payment failed',
            trans_status='FAILED',
            trans_resp_msg='$message'
            WHERE order_id='$orderId'");
    }

    header("Location: pay_status.php?order=".$orderId);
}
?>