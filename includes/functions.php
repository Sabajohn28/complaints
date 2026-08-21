<?php

/* =========================================================
   GET CURRENT USER
========================================================= */
if (!function_exists('getCurrentUser')) {

    function getCurrentUser($pdo)
    {
        if (!isset($_SESSION['user_id'])) {
            return null;
        }

        $stmt = $pdo->prepare("
            SELECT *
            FROM users
            WHERE id = ?
        ");

        $stmt->execute([$_SESSION['user_id']]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

/* =========================================================
   UNREAD NOTIFICATION COUNT
========================================================= */
if (!function_exists('getUnreadNotificationCount')) {

    function getUnreadNotificationCount($pdo, $user_id)
    {
        $stmt = $pdo->prepare("
            SELECT COUNT(*)
            FROM notifications
            WHERE user_id = ?
            AND is_read = 0
        ");

        $stmt->execute([$user_id]);

        return $stmt->fetchColumn();
    }
}

/* =========================================================
   SEND NOTIFICATION
========================================================= */
if (!function_exists('sendNotification')) {

    function sendNotification(
        $pdo,
        $userId,
        $title,
        $message,
        $complaintId = null
    ) {

        if (!$userId) {
            return;
        }

        $stmt = $pdo->prepare("
            INSERT INTO notifications
            (
                user_id,
                title,
                message,
                complaint_id,
                created_at
            )
            VALUES
            (?, ?, ?, ?, NOW())
        ");

        $stmt->execute([
            $userId,
            $title,
            $message,
            $complaintId
        ]);
    }
}

/* =========================================================
   STATUS COLOR
========================================================= */
if (!function_exists('getStatusColor')) {

    function getStatusColor($status)
    {
        switch ($status) {

            case 'pending':
                return 'warning';

            case 'in_review':
                return 'info';

            case 'resolved':
                return 'success';

            default:
                return 'secondary';
        }
    }
}

/* =========================================================
   GENERATE TRACKING ID
========================================================= */
if (!function_exists('generateTrackingId')) {

    function generateTrackingId()
    {
        return strtoupper(uniqid("MUST-"));
    }
}

/* =========================================================
   FORMAT DATE & TIME
========================================================= */
if (!function_exists('formatDateTime')) {

    function formatDateTime($date)
    {
        if (empty($date)) {
            return 'N/A';
        }

        return date('d M Y, h:i A', strtotime($date));
    }
}

/* =========================================================
   GENERATE COMPLAINT CODE
========================================================= */
if (!function_exists('generateComplaintCode')) {

    function generateComplaintCode()
    {
        return 'MUST-C' . strtoupper(substr(md5(uniqid()), 0, 8));
    }
}

/* =========================================================
   CLEAN INPUT
========================================================= */
if (!function_exists('cleanInput')) {

    function cleanInput($data)
    {
        return htmlspecialchars(
            trim($data),
            ENT_QUOTES,
            'UTF-8'
        );
    }
}

/* =========================================================
   REDIRECT
========================================================= */
if (!function_exists('redirect')) {

    function redirect($path)
    {
        header("Location: $path");
        exit();
    }
}

/* =========================================================
   FLASH MESSAGE
========================================================= */
if (!function_exists('setFlashMessage')) {

    function setFlashMessage($type, $message)
    {
        $_SESSION['flash_message'] = [
            'type' => $type,
            'message' => $message
        ];
    }
}

/* =========================================================
   DISPLAY FLASH MESSAGE
========================================================= */
if (!function_exists('displayFlashMessage')) {

    function displayFlashMessage()
    {
        if (isset($_SESSION['flash_message'])) {

            $type = $_SESSION['flash_message']['type'];

            $message = $_SESSION['flash_message']['message'];

            echo '
                <div class="alert alert-' . $type . ' alert-dismissible fade show">
                    ' . $message . '
                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert">
                    </button>
                </div>
            ';

            unset($_SESSION['flash_message']);
        }
    }
}

/* =========================================================
   VALIDATE IMAGE
========================================================= */
if (!function_exists('isValidImage')) {

    function isValidImage($file)
    {
        $allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/jpg',
            'image/gif',
            'image/webp'
        ];

        return in_array($file['type'], $allowedTypes);
    }
}

/* =========================================================
   UPLOAD PROFILE IMAGE
========================================================= */
if (!function_exists('uploadProfileImage')) {

    function uploadProfileImage($file, $userId)
    {
        if (empty($file['name'])) {
            return null;
        }

        if (!isValidImage($file)) {
            return false;
        }

        $extension = pathinfo(
            $file['name'],
            PATHINFO_EXTENSION
        );

        $newName = 'user_' . $userId . '.' . $extension;

        $uploadDir = __DIR__ . '/../assets/uploads/';

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $destination = $uploadDir . $newName;

        if (move_uploaded_file(
            $file['tmp_name'],
            $destination
        )) {

            return $newName;
        }

        return false;
    }
}

/* =========================================================
   GET PROFILE IMAGE
========================================================= */
if (!function_exists('getProfileImage')) {

    function getProfileImage($user)
    {
        if (
            !empty($user['profile_picture']) &&
            file_exists(
                __DIR__ . '/../assets/uploads/' .
                $user['profile_picture']
            )
        ) {

            return '../assets/uploads/' .
                   $user['profile_picture'];
        }

        return '../assets/images/profile.png';
    }
}

/* =========================================================
   LIMIT TEXT
========================================================= */
if (!function_exists('limitText')) {

    function limitText($text, $limit = 100)
    {
        if (strlen($text) <= $limit) {
            return $text;
        }

        return substr($text, 0, $limit) . '...';
    }
}