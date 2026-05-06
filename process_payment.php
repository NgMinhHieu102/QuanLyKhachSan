<?php

require('admin/inc/db_config.php');
require('admin/inc/essentials.php');
require('inc/email_functions.php');

date_default_timezone_set('Asia/Ho_Chi_Minh');

session_start();

if (!(isset($_SESSION['login']) && $_SESSION['login'] == true)) {
  redirect('index.php');
}

if (isset($_POST['payment_method'])) {
  $payment_method = filteration($_POST)['payment_method'];
  
  // Lấy thông tin từ session
  $booking_data = $_SESSION['booking_data'];
  $ORDER_ID = 'ORD_' . $_SESSION['uId'] . random_int(11111, 9999999);
  $CUST_ID = $_SESSION['uId'];
  $TXN_AMOUNT = $_SESSION['payment_amount']; // 50% số tiền
  $TOTAL_AMOUNT = $_SESSION['total_amount']; // Tổng số tiền

  // Chuyển đổi tên phương thức thanh toán
  $payment_method_name = '';
  switch($payment_method) {
    case 'bank':
      $payment_method_name = 'Chuyển khoản ngân hàng';
      break;
    case 'card':
      $payment_method_name = 'Thẻ tín dụng/ghi nợ';
      break;
    case 'ewallet':
      $payment_method_name = 'Ví điện tử';
      break;
    default:
      $payment_method_name = 'Khác';
  }

  // Insert booking order với trạng thái "Đã Thanh Toán 50%" (tự động cho demo)
  $query1 = "INSERT INTO `booking_order`(`user_id`, `room_id`, `check_in`, `check_out`, `order_id`, `trans_amt`, `booking_status`, `trans_status`) 
             VALUES (?,?,?,?,?,?,'Đã Thanh Toán 50%','Đã nhận 50%')";
  insert($query1, [
    $CUST_ID, 
    $_SESSION['room']['id'], 
    $booking_data['checkin'],
    $booking_data['checkout'], 
    $ORDER_ID,
    $TXN_AMOUNT
  ], 'issssi');

  $booking_id = mysqli_insert_id($con);

  // Insert booking details
  $query2 = "INSERT INTO `booking_details`(`booking_id`, `room_name`, `price`, `total_pay`, `user_name`, `phonenum`, `address`) 
             VALUES (?,?,?,?,?,?,?)";
  insert($query2, [
    $booking_id, 
    $_SESSION['room']['name'], 
    $_SESSION['room']['price'],
    $TOTAL_AMOUNT, 
    $booking_data['name'], 
    $booking_data['phonenum'], 
    $booking_data['address']
  ], 'issssss');

  // Cập nhật số lượng phòng
  $room_id = $_SESSION['room']['id'];
  $num_rooms = $booking_data['num_rooms'];
  
  $query = "SELECT quantity FROM rooms WHERE id = ?";
  $result = select($query, [$room_id], 'i');

  if ($result && mysqli_num_rows($result) > 0) {
    $room = mysqli_fetch_assoc($result);
    $quantity = $room['quantity'];
    $new_quantity = $quantity - $num_rooms;

    if ($new_quantity >= 0) {
      $query = "UPDATE rooms SET quantity = ? WHERE id = ?";
      update($query, [$new_quantity, $room_id], 'ii');
    } else {
      $_SESSION['booking_error'] = "Không đủ phòng trống để đặt!";
      redirect("rooms.php");
      exit;
    }
  }

  // Lưu thông báo thành công vào session
  $_SESSION['booking_success'] = "Đặt phòng thành công! Mã đơn hàng: $ORDER_ID. Đã thanh toán 50%: " . number_format($TXN_AMOUNT, 0, ',', '.') . " vnđ. Vui lòng thanh toán 50% còn lại tại quầy lễ tân khi nhận phòng.";

  // Gửi email xác nhận đã thanh toán 50%
  $user_query = "SELECT email, name FROM user_cred WHERE id = ?";
  $user_result = select($user_query, [$CUST_ID], 'i');
  $user_data = mysqli_fetch_assoc($user_result);

  $email_data = [
    'order_id' => $ORDER_ID,
    'room_name' => $_SESSION['room']['name'],
    'checkin' => date('d/m/Y', strtotime($booking_data['checkin'])),
    'checkout' => date('d/m/Y', strtotime($booking_data['checkout'])),
    'paid_amount' => $TXN_AMOUNT,
    'remaining_amount' => $TXN_AMOUNT
  ];

  send_booking_email($user_data['email'], $user_data['name'], $email_data, 'payment_50_confirmed');

  // Xóa dữ liệu booking khỏi session
  unset($_SESSION['booking_data']);
  unset($_SESSION['payment_amount']);
  unset($_SESSION['total_amount']);
  unset($_SESSION['remaining_amount']);

  redirect("bookings.php");
}

?>
