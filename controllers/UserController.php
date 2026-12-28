<?php
// Smart Cab Booking System - User Controller
// Location: controllers/UserController.php

class UserController {
    private $userModel;
    private $driverModel;
    private $vehicleModel;
    private $bookingModel;
    private $notificationModel;
    private $adminModel;

    public function __construct($userModel, $driverModel, $vehicleModel, $bookingModel, $notificationModel, $adminModel) {
        $this->userModel = $userModel;
        $this->driverModel = $driverModel;
        $this->vehicleModel = $vehicleModel;
        $this->bookingModel = $bookingModel;
        $this->notificationModel = $notificationModel;
        $this->adminModel = $adminModel;
    }

    private function render($view, $data = [], $title = "User Dashboard") {
        extract($data);
        include __DIR__ . '/../views/layout/header.php';
        include __DIR__ . '/../views/' . $view . '.php';
        include __DIR__ . '/../views/layout/footer.php';
    }

    public function dashboard() {
        check_auth('user');
        
        $user_id = $_SESSION['user_id'];
        $activeBooking = $this->bookingModel->getActiveForUser($user_id);
        
        // If there is an active booking, redirect to appropriate sub-pages:
        // - if ongoing or accepted: redirect to tracking page
        // - if pending: redirect to book page or show loading state
        
        $fareRates = $this->bookingModel->getFareRates();

        $this->render('user/dashboard', [
            'activeBooking' => $activeBooking,
            'fareRates' => $fareRates
        ], 'Book a Cab');
    }

    public function profile() {
        check_auth('user');
        $user = $this->userModel->findById($_SESSION['user_id']);
        $this->render('user/profile', ['user' => $user], 'My Profile');
    }

    public function postProfile() {
        check_auth('user');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('index.php?controller=user&action=profile');
        }

        verify_csrf($_POST['csrf_token'] ?? '');

        $name = trim($_POST['name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');

        if (empty($name) || empty($phone)) {
            $_SESSION['error'] = "Name and Phone fields are required.";
            redirect('index.php?controller=user&action=profile');
        }

        if ($this->userModel->updateProfile($_SESSION['user_id'], $name, $phone)) {
            $_SESSION['name'] = $name; // Update session name
            $_SESSION['success'] = "Profile updated successfully.";
        } else {
            $_SESSION['error'] = "Failed to update profile.";
        }
        redirect('index.php?controller=user&action=profile');
    }

    public function postPassword() {
        check_auth('user');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('index.php?controller=user&action=profile');
        }

        verify_csrf($_POST['csrf_token'] ?? '');

        $old_pass = $_POST['old_password'] ?? '';
        $new_pass = $_POST['new_password'] ?? '';
        $confirm_pass = $_POST['confirm_password'] ?? '';

        if (empty($old_pass) || empty($new_pass) || empty($confirm_pass)) {
            $_SESSION['error'] = "All password fields are required.";
            redirect('index.php?controller=user&action=profile');
        }

        if ($new_pass !== $confirm_pass) {
            $_SESSION['error'] = "New passwords do not match.";
            redirect('index.php?controller=user&action=profile');
        }

        $user = $this->userModel->findById($_SESSION['user_id']);
        if (password_verify($old_pass, $user['password'])) {
            if ($this->userModel->updatePassword($_SESSION['user_id'], $new_pass)) {
                $_SESSION['success'] = "Password changed successfully.";
            } else {
                $_SESSION['error'] = "Failed to update password.";
            }
        } else {
            $_SESSION['error'] = "Incorrect old password.";
        }
        redirect('index.php?controller=user&action=profile');
    }

    public function history() {
        check_auth('user');
        $user_id = $_SESSION['user_id'];
        $filters = [
            'purpose' => trim($_GET['purpose'] ?? ''),
            'from_date' => trim($_GET['from_date'] ?? ''),
            'to_date' => trim($_GET['to_date'] ?? ''),
            'status' => trim($_GET['status'] ?? '')
        ];

        $history = $this->bookingModel->getHistoryForUser($user_id, $filters);
        $purposes = $this->bookingModel->getPurposesForUser($user_id);

        $summary = [
            'total_rides' => count($history),
            'completed_rides' => 0,
            'total_distance' => 0.0,
            'total_amount' => 0.0
        ];
        foreach ($history as $ride) {
            if ($ride['status'] !== 'cancelled') {
                $summary['total_distance'] += floatval($ride['distance']);
                $summary['total_amount'] += floatval($ride['actual_fare'] ?? $ride['estimated_fare']);
            }
            if ($ride['status'] === 'completed') {
                $summary['completed_rides']++;
            }
        }

        $this->render('user/history', [
            'history' => $history,
            'purposes' => $purposes,
            'filters' => $filters,
            'summary' => $summary
        ], 'Booking History');
    }

    // Download Bill History as CSV (All or Filtered by Purpose / Date / Status)
    public function downloadBillCsv() {
        check_auth('user');
        $user_id = $_SESSION['user_id'];
        $filters = [
            'purpose' => trim($_GET['purpose'] ?? ''),
            'from_date' => trim($_GET['from_date'] ?? ''),
            'to_date' => trim($_GET['to_date'] ?? ''),
            'status' => trim($_GET['status'] ?? '')
        ];

        $rides = $this->bookingModel->getHistoryForUser($user_id, $filters);

        $label = $filters['purpose'] !== '' ? preg_replace('/[^a-zA-Z0-9_-]+/', '_', strtolower($filters['purpose'])) : 'all';
        $filename = 'cab_bill_' . $label . '_' . date('Ymd_His') . '.csv';

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        $out = fopen('php://output', 'w');
        // UTF-8 BOM so Excel opens Hindi/₹ symbols properly
        fwrite($out, "\xEF\xBB\xBF");

        fputcsv($out, [
            'Booking ID',
            'Date',
            'Time',
            'Ride Purpose',
            'Pickup',
            'Stops',
            'Drop-off',
            'Vehicle Type',
            'Driver',
            'Distance (km)',
            'Fare (INR)',
            'Payment Method',
            'Payment Status',
            'Trip Status'
        ]);

        $totalDistance = 0.0;
        $totalAmount = 0.0;
        foreach ($rides as $ride) {
            $stopsText = '';
            if (!empty($ride['stops'])) {
                $parts = [];
                foreach ($ride['stops'] as $st) {
                    $p = '#' . $st['stop_order'] . ' ' . $st['stop_location'] . ' (' . Booking::getStopPurposeLabel($st['stop_purpose']) . ')';
                    if ($st['stop_purpose'] === 'friend_pickup' && !empty($st['friend_name'])) {
                        $p .= ' - ' . $st['friend_name'];
                    }
                    $parts[] = $p;
                }
                $stopsText = implode(' | ', $parts);
            }

            $fare = floatval($ride['actual_fare'] ?? $ride['estimated_fare']);
            if ($ride['status'] !== 'cancelled') {
                $totalDistance += floatval($ride['distance']);
                $totalAmount += $fare;
            }

            fputcsv($out, [
                '#' . $ride['id'],
                date('d-m-Y', strtotime($ride['created_at'])),
                date('h:i A', strtotime($ride['created_at'])),
                $ride['ride_purpose'] ?: 'Not specified',
                $ride['pickup_location'],
                $stopsText ?: '-',
                $ride['drop_location'],
                ucfirst($ride['vehicle_type']),
                $ride['driver_name'] ?: '-',
                number_format(floatval($ride['distance']), 2, '.', ''),
                number_format($fare, 2, '.', ''),
                strtoupper($ride['payment_method'] ?? 'cash'),
                ucfirst($ride['payment_status']),
                ucfirst($ride['status'])
            ]);
        }

        fputcsv($out, []);
        fputcsv($out, ['', '', '', '', '', '', '', '', 'TOTAL (excl. cancelled)', number_format($totalDistance, 2, '.', ''), number_format($totalAmount, 2, '.', ''), '', '', '']);
        fclose($out);
        exit;
    }

    // Printable / Save-as-PDF Bill Report (All, Filtered by Purpose/Date, or Single Booking)
    public function billReport() {
        check_auth('user');
        $user_id = $_SESSION['user_id'];
        $user = $this->userModel->findById($user_id);

        $booking_id = intval($_GET['booking_id'] ?? 0);
        if ($booking_id > 0) {
            $booking = $this->bookingModel->findById($booking_id);
            if (!$booking || intval($booking['user_id']) !== intval($user_id)) {
                $_SESSION['error'] = "Invalid booking ID.";
                redirect('index.php?controller=user&action=history');
            }
            $booking['driver_name'] = $booking['driver_id'] ? ($this->driverModel->findById($booking['driver_id'])['name'] ?? null) : null;
            $booking['stops'] = $this->bookingModel->getStopsByBookingId($booking_id);
            $rides = [$booking];
            $filters = [
                'purpose' => $booking['ride_purpose'] ?? '',
                'from_date' => '',
                'to_date' => '',
                'status' => ''
            ];
            $isSingle = true;
        } else {
            $filters = [
                'purpose' => trim($_GET['purpose'] ?? ''),
                'from_date' => trim($_GET['from_date'] ?? ''),
                'to_date' => trim($_GET['to_date'] ?? ''),
                'status' => trim($_GET['status'] ?? '')
            ];
            $rides = $this->bookingModel->getHistoryForUser($user_id, $filters);
            $isSingle = false;
        }

        $totalDistance = 0.0;
        $totalAmount = 0.0;
        $billableCount = 0;
        foreach ($rides as $ride) {
            if ($ride['status'] !== 'cancelled') {
                $totalDistance += floatval($ride['distance']);
                $totalAmount += floatval($ride['actual_fare'] ?? $ride['estimated_fare']);
                $billableCount++;
            }
        }

        include __DIR__ . '/../views/user/bill_report.php';
        exit;
    }

    public function notifications() {
        check_auth('user');
        $notifications = $this->notificationModel->getForUser($_SESSION['user_id']);
        
        // Mark all as read
        $this->notificationModel->markAllAsRead('user', $_SESSION['user_id']);

        $this->render('user/notifications', ['notifications' => $notifications], 'My Notifications');
    }

    // AJAX Endpoint: Check notifications
    public function getNotifications() {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
            json_response('error', 'Unauthorized');
        }

        $user_id = $_SESSION['user_id'];
        $unreadCount = $this->notificationModel->getUnreadCount('user', $user_id);
        $list = $this->notificationModel->getForUser($user_id);

        json_response('success', 'Fetched successfully', [
            'unread_count' => $unreadCount,
            'notifications' => array_slice($list, 0, 5) // return top 5
        ]);
    }

    // AJAX Endpoint: Mark notification as read
    public function markNotificationRead() {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
            json_response('error', 'Unauthorized');
        }

        verify_csrf($_POST['csrf_token'] ?? '');
        
        $notification_id = intval($_POST['notification_id'] ?? 0);
        if ($notification_id > 0) {
            $this->notificationModel->markAsRead($notification_id);
            json_response('success', 'Notification marked as read');
        } else {
            json_response('error', 'Invalid notification ID');
        }
    }
}
