<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Setting;
use App\Models\ActivityLog;
use App\Models\Backup;
use App\Core\Auth;
use App\Core\Session;
use App\Core\Helper;

class SettingController extends Controller
{
    private $settingModel;
    private $activityLogModel;
    private $backupModel;

    public function __construct()
    {
        Auth::requireAdmin();

        $this->settingModel = new Setting();
        $this->activityLogModel = new ActivityLog();
        $this->backupModel = new Backup();
    }

    public function index(): void
    {
        $settings = $this->settingModel->getAll();
        $backups = $this->backupModel->all();
        $activities = $this->activityLogModel->getRecent(50);

        $data = [
            'settings' => $settings,
            'business_name' => $settings['business_name'] ?? '',
            'business_logo' => $settings['business_logo'] ?? '',
            'business_address' => $settings['business_address'] ?? '',
            'business_phone' => $settings['business_phone'] ?? '',
            'business_email' => $settings['business_email'] ?? '',
            'currency' => $settings['currency'] ?? 'UGX',
            'currency_symbol' => $settings['currency_symbol'] ?? '$',
            'tax_rate' => $settings['tax_rate'] ?? 0,
            'receipt_footer' => $settings['receipt_footer'] ?? '',
            'backups' => $backups,
            'activities' => $activities,
        ];

        $this->view('settings/index', $data);
    }

    public function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $input = $this->getInput();

            $validation = $this->validate($input, [
                'business_name' => 'required|min:2',
                'currency' => 'required',
            ]);

            if ($validation !== true) {
                Session::flash('error', implode(' ', $validation));
                $this->redirect('/settings');
                return;
            }

            $settingsToSave = [
                'business_name' => trim($input['business_name']),
                'business_address' => trim($input['business_address'] ?? ''),
                'business_phone' => trim($input['business_phone'] ?? ''),
                'business_email' => trim($input['business_email'] ?? ''),
                'currency' => trim($input['currency']),
                'currency_symbol' => trim($input['currency_symbol'] ?? '$'),
                'tax_rate' => (float)($input['tax_rate'] ?? 0),
                'receipt_footer' => trim($input['receipt_footer'] ?? ''),
            ];

            $success = true;
            foreach ($settingsToSave as $key => $value) {
                if (!$this->settingModel->set($key, $value)) {
                    $success = false;
                    break;
                }
            }

            if ($success) {
                Helper::logActivity('Updated system settings');
                Session::flash('success', 'Settings updated successfully.');
            } else {
                Session::flash('error', 'Failed to update settings.');
            }

            $this->redirect('/settings');
        }
    }

    public function uploadLogo(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
                $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                $fileType = $_FILES['logo']['type'];

                if (!in_array($fileType, $allowedTypes)) {
                    Session::flash('error', 'Invalid file type. Allowed: JPG, PNG, GIF, WEBP');
                    $this->redirect('/settings');
                    return;
                }

                $maxSize = 5 * 1024 * 1024;
                if ($_FILES['logo']['size'] > $maxSize) {
                    Session::flash('error', 'File size must be less than 5MB.');
                    $this->redirect('/settings');
                    return;
                }

                $uploadDir = 'uploads/logos/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }

                $oldLogo = $this->settingModel->get('business_logo');
                if ($oldLogo && file_exists($oldLogo)) {
                    unlink($oldLogo);
                }

                $ext = pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION);
                $filename = 'logo_' . time() . '.' . $ext;
                $filepath = $uploadDir . $filename;

                if (move_uploaded_file($_FILES['logo']['tmp_name'], $filepath)) {
                    $this->settingModel->set('business_logo', $filepath);
                    Helper::logActivity('Updated business logo');
                    Session::flash('success', 'Logo uploaded successfully.');
                } else {
                    Session::flash('error', 'Failed to upload logo.');
                }
            } else {
                Session::flash('error', 'Please select a file to upload.');
            }

            $this->redirect('/settings');
        }
    }

    public function backup(): void
    {
        $backupDir = PROJECT_ROOT . '/backups/';
        if (!is_dir($backupDir)) {
            mkdir($backupDir, 0755, true);
        }

        $filename = 'backup_' . date('Y-m-d_H-i-s') . '.sql';
        $filepath = $backupDir . $filename;

        $command = "mysqldump -h " . escapeshellarg(DB_HOST) . " -u " . escapeshellarg(DB_USER);
        if (defined('DB_PASS') && DB_PASS !== '') {
            $command .= " -p" . escapeshellarg(DB_PASS);
        }
        $command .= " " . escapeshellarg(DB_NAME) . " > " . escapeshellarg($filepath);

        exec($command, $output, $returnCode);

        if ($returnCode === 0 && file_exists($filepath)) {
            $this->backupModel->create([
                'filename' => $filename,
                'file_path' => $filepath,
                'file_size' => filesize($filepath),
                'created_by' => Session::get('user_id'),
            ]);

            Helper::logActivity('Created database backup: ' . $filename);
            Session::flash('success', 'Database backup created successfully: ' . $filename);
        } else {
            Session::flash('error', 'Failed to create database backup. Please check server configuration.');
        }

        $this->redirect('/settings');
    }

    public function restore(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $input = $this->getInput();
            $backupId = (int)($input['backup_id'] ?? 0);

            if (!$backupId) {
                Session::flash('error', 'Please select a backup to restore.');
                $this->redirect('/settings');
                return;
            }

            $backup = $this->backupModel->find($backupId);
            if (!$backup) {
                Session::flash('error', 'Backup not found.');
                $this->redirect('/settings');
                return;
            }

            if (!file_exists($backup['file_path'])) {
                Session::flash('error', 'Backup file not found on server.');
                $this->redirect('/settings');
                return;
            }

            $command = "mysql -h " . escapeshellarg(DB_HOST) . " -u " . escapeshellarg(DB_USER);
            if (defined('DB_PASS') && DB_PASS !== '') {
                $command .= " -p" . escapeshellarg(DB_PASS);
            }
            $command .= " " . escapeshellarg(DB_NAME) . " < " . escapeshellarg($backup['file_path']);

            exec($command, $output, $returnCode);

            if ($returnCode === 0) {
                Helper::logActivity('Restored database from backup: ' . $backup['filename']);
                Session::flash('success', 'Database restored successfully from: ' . $backup['filename']);
            } else {
                Session::flash('error', 'Failed to restore database. Please check the backup file.');
            }

            $this->redirect('/settings');
        }
    }

    public function backups(): void
    {
        $backups = $this->backupModel->all();

        foreach ($backups as &$backup) {
            $backup['size_formatted'] = $this->formatBytes((int)($backup['file_size'] ?? 0));
        }

        $data = [
            'backups' => $backups,
        ];

        $this->view('settings/backups', $data);
    }

    public function deleteBackup(int $id): void
    {
        $backup = $this->backupModel->find($id);
        if (!$backup) {
            Session::flash('error', 'Backup not found.');
            $this->redirect('/settings');
            return;
        }

        if (!empty($backup['file_path']) && file_exists($backup['file_path'])) {
            unlink($backup['file_path']);
        }

        $result = $this->backupModel->delete($id);

        if ($result) {
            Helper::logActivity('Deleted backup: ' . $backup['filename']);
            Session::flash('success', 'Backup deleted successfully.');
        } else {
            Session::flash('error', 'Failed to delete backup.');
        }

        $this->redirect('/settings');
    }

    public function activityLog(): void
    {
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 30;
        $search = trim($_GET['search'] ?? '');

        $result = $this->activityLogModel->getPaginated($page, $perPage, $search);
        $settings = $this->settingModel->getAll();

        $data = [
            'activities' => $result['data'],
            'currentPage' => $result['page'],
            'totalPages' => $result['totalPages'],
            'totalActivities' => $result['total'],
            'search' => $search,
            'settings' => $settings,
            'activeTab' => 'activity',
        ];

        $this->view('settings/index', $data);
    }

    private function formatBytes(int $bytes, int $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= pow(1024, $pow);

        return round($bytes, $precision) . ' ' . $units[$pow];
    }
}
