<?php

namespace App\Models;

use App\Core\Model;
use App\Core\Database;

class Backup extends Model
{
    protected string $table = 'backups';

    public function create(array $data): string
    {
        if (isset($data['file_path']) && file_exists($data['file_path']) && !isset($data['file_size'])) {
            $data['file_size'] = filesize($data['file_path']);
        }

        $data['created_at'] = $data['created_at'] ?? date('Y-m-d H:i:s');
        return $this->db->insert($this->table, $data);
    }

    public function createBackup(string $filename, string $filePath, float $size, int $userId): string
    {
        $dumpCommand = sprintf(
            'mysqldump --host=%s --user=%s --password=%s %s > "%s" 2>&1',
            escapeshellarg(DB_HOST),
            escapeshellarg(DB_USER),
            escapeshellarg(DB_PASS),
            escapeshellarg(DB_NAME),
            $filePath
        );

        exec($dumpCommand, $output, $returnCode);

        if ($returnCode !== 0) {
            throw new \RuntimeException(
                'Backup failed: ' . implode("\n", $output)
            );
        }

        $actualSize = file_exists($filePath) ? filesize($filePath) : $size;

        return $this->db->insert($this->table, [
            'filename' => $filename,
            'file_path' => $filePath,
            'file_size' => $actualSize,
            'created_by' => $userId,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function getAll(): array
    {
        return $this->db->fetchAll(
            "SELECT b.*, u.full_name as created_by_name
             FROM {$this->table} b
             LEFT JOIN users u ON b.created_by = u.id
             ORDER BY b.created_at DESC"
        );
    }

    public function all(): array
    {
        return $this->getAll();
    }

    public function getLatest(): ?array
    {
        return $this->db->fetch(
            "SELECT b.*, u.full_name as created_by_name
             FROM {$this->table} b
             LEFT JOIN users u ON b.created_by = u.id
             ORDER BY b.created_at DESC
             LIMIT 1"
        );
    }

    public function delete($id): int
    {
        $backup = $this->db->fetch(
            "SELECT file_path FROM {$this->table} WHERE id = ?",
            [$id]
        );

        if ($backup && !empty($backup['file_path']) && file_exists($backup['file_path'])) {
            unlink($backup['file_path']);
        }

        return $this->db->delete($this->table, 'id = ?', [$id]);
    }
}
