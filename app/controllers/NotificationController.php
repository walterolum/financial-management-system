<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Notification;
use App\Core\Session;
use App\Core\Helper;

class NotificationController extends Controller
{
    private $notificationModel;

    public function __construct()
    {
        $this->notificationModel = new Notification();
    }

    public function index(): void
    {
        $userId = $_SESSION['user_id'] ?? 0;

        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 20;
        $offset = ($page - 1) * $perPage;

        $notifications = $this->notificationModel->getByUser($userId, $perPage, $offset);
        $totalNotifications = $this->notificationModel->countByUser($userId);
        $totalPages = max(1, ceil($totalNotifications / $perPage));
        $unreadCount = $this->notificationModel->countUnread($userId);

        $data = [
            'notifications' => $notifications,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalNotifications' => $totalNotifications,
            'unreadCount' => $unreadCount,
        ];

        $this->view('notifications/index', $data);
    }

    public function markRead(int $id): void
    {
        $userId = $_SESSION['user_id'] ?? 0;

        $notification = $this->notificationModel->find($id);
        if (!$notification) {
            Session::flash('error', 'Notification not found.');
            $this->redirect('/notifications');
            return;
        }

        if ((int)$notification['user_id'] !== $userId) {
            Session::flash('error', 'Unauthorized access.');
            $this->redirect('/notifications');
            return;
        }

        $result = $this->notificationModel->update($id, [
            'is_read' => 1,
        ]);

        if ($result) {
            if (!empty($notification['link'])) {
                $this->redirect($notification['link']);
            } else {
                Session::flash('success', 'Notification marked as read.');
                $this->redirect('/notifications');
            }
        } else {
            Session::flash('error', 'Failed to mark notification as read.');
            $this->redirect('/notifications');
        }
    }

    public function markAllRead(): void
    {
        $userId = $_SESSION['user_id'] ?? 0;

        $result = $this->notificationModel->markAllAsRead($userId);

        if ($result !== false) {
            Helper::logActivity('Marked all notifications as read');
            Session::flash('success', 'All notifications marked as read.');
        } else {
            Session::flash('error', 'Failed to mark notifications as read.');
        }

        $this->redirect('/notifications');
    }

    public function unreadCount(): void
    {
        $userId = $_SESSION['user_id'] ?? 0;
        $count = $this->notificationModel->countUnread($userId);

        $this->json(['count' => $count], 200);
    }
}
