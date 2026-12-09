<?php
declare(strict_types=1);

final class PerpustakaanViewModel
{
    private string $templateDirectory;

    public function __construct(private PerpustakaanModel $model)
    {
        $this->templateDirectory = dirname(__DIR__) . '/Views/';
    }

    public static function escape(mixed $value): string
    {
        return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public function handle(string $entity, array $request): ?string
    {
        $definition = $this->definition($entity);
        $action = (string)($request['action'] ?? '');
        if ($action === 'delete') {
            $this->model->delete($entity, $this->positiveId($request['id'] ?? null));
            return 'Data berhasil dihapus.';
        }
        if ($action === 'save') {
            $values = [];
            foreach ($definition['fields'] as $field => $rules) {
                $value = trim((string)($request[$field] ?? ''));
                if ($rules['required'] && $value === '') {
                    throw new InvalidArgumentException('Kolom ' . $rules['label'] . ' wajib diisi.');
                }
                if ($rules['type'] === 'number' && $value !== '' && !is_numeric($value)) {
                    throw new InvalidArgumentException($rules['label'] . ' harus berupa angka.');
                }
                if ($rules['type'] === 'select_static' && !in_array($value, $rules['options'], true)) {
                    throw new InvalidArgumentException('Pilihan ' . $rules['label'] . ' tidak valid.');
                }
                if ($rules['type'] === 'select') {
                    $validIds = array_column($this->model->choices($rules['source']), $rules['source_key']);
                    if (!in_array((int)$value, array_map('intval', $validIds), true)) {
                        throw new InvalidArgumentException('Pilihan ' . $rules['label'] . ' tidak valid.');
                    }
                }
                if (isset($rules['min']) && (float)$value < $rules['min']) {
                    throw new InvalidArgumentException($rules['label'] . ' minimal ' . $rules['min'] . '.');
                }
                if (isset($rules['max']) && (float)$value > $rules['max']) {
                    throw new InvalidArgumentException($rules['label'] . ' maksimal ' . $rules['max'] . '.');
                }
                $values[$field] = $value;
            }
            $id = filter_var($request['id'] ?? null, FILTER_VALIDATE_INT);
            if ($id !== false && $id !== null && $id > 0) {
                $this->model->update($entity, $id, $values);
                return 'Perubahan berhasil disimpan.';
            }
            $this->model->insert($entity, $values);
            return 'Data baru berhasil ditambahkan.';
        }
        return null;
    }

    public function render(string $entity, array $query = [], ?string $notice = null, ?string $error = null): string
    {
        $definition = $this->definition($entity);
        $rows = $this->model->all($entity);
        $lookupMaps = [];
        foreach ($definition['fields'] as $field => $rules) {
            if ($rules['type'] === 'select') {
                $lookupMaps[$field] = [];
                foreach ($this->model->choices($rules['source']) as $choice) {
                    $lookupMaps[$field][(string)$choice[$rules['source_key']]] = $choice[$rules['source_label']];
                }
            }
        }

        $rowHtml = '';
        foreach ($rows as $row) {
            $cells = '';
            foreach ($definition['columns'] as $field => $label) {
                $value = $row[$field] ?? '';
                if (isset($lookupMaps[$field])) {
                    $value = $lookupMaps[$field][(string)$value] ?? 'Data tidak tersedia';
                }
                $cells .= '<td>' . self::escape($value) . '</td>';
            }
            $id = (int)$row[$definition['pk']];
            $cells .= '<td class="actions"><a class="button button-small button-quiet" href="?entity=' . self::escape($entity) . '&action=edit&id=' . $id . '">Edit</a>';
            $cells .= '<form method="post" class="inline-form" onsubmit="return confirm(\'Hapus data ini?\')"><input type="hidden" name="entity" value="' . self::escape($entity) . '"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="' . $id . '"><button class="button button-small button-danger" type="submit">Hapus</button></form></td>';
            $rowHtml .= '<tr>' . $cells . '</tr>';
        }
        if ($rowHtml === '') {
            $rowHtml = '<tr><td class="empty-state" colspan="' . (count($definition['columns']) + 1) . '">Belum ada data. Tambahkan entri pertama melalui formulir.</td></tr>';
        }

        $editingId = filter_var($query['id'] ?? null, FILTER_VALIDATE_INT);
        $editing = (($query['action'] ?? '') === 'edit' && $editingId && $editingId > 0) ? $this->model->find($entity, $editingId) : null;
        if (($query['action'] ?? '') === 'edit' && !$editing) {
            $error = $error ?: 'Data yang akan diedit tidak ditemukan.';
        }
        $fieldsHtml = '';
        foreach ($definition['fields'] as $field => $rules) {
            $current = $editing[$field] ?? '';
            $required = !empty($rules['required']) ? ' required' : '';
            $fieldsHtml .= '<label class="field"><span>' . self::escape($rules['label']) . '</span>';
            if ($rules['type'] === 'select' || $rules['type'] === 'select_static') {
                $fieldsHtml .= '<select name="' . self::escape($field) . '"' . $required . '><option value="">Pilih ' . self::escape(strtolower($rules['label'])) . '</option>';
                if ($rules['type'] === 'select') {
                    foreach ($this->model->choices($rules['source']) as $choice) {
                        $value = $choice[$rules['source_key']];
                        $label = $choice[$rules['source_label']];
                        if ($rules['source'] === 'peminjaman') {
                            $label = '#' . $value . ' · ' . $label;
                        }
                        $selected = (string)$value === (string)$current ? ' selected' : '';
                        $fieldsHtml .= '<option value="' . self::escape($value) . '"' . $selected . '>' . self::escape($label) . '</option>';
                    }
                } else {
                    foreach ($rules['options'] as $option) {
                        $selected = $option === $current ? ' selected' : '';
                        $fieldsHtml .= '<option value="' . self::escape($option) . '"' . $selected . '>' . self::escape($option) . '</option>';
                    }
                }
                $fieldsHtml .= '</select>';
            } else {
                $attributes = '';
                foreach (['min', 'max'] as $bound) {
                    if (isset($rules[$bound])) $attributes .= ' ' . $bound . '="' . self::escape($rules[$bound]) . '"';
                }
                $fieldsHtml .= '<input type="' . self::escape($rules['type']) . '" name="' . self::escape($field) . '" value="' . self::escape($current) . '"' . $required . $attributes . '>';
            }
            $fieldsHtml .= '</label>';
        }

        $headers = '';
        foreach ($definition['columns'] as $label) $headers .= '<th>' . self::escape($label) . '</th>';
        $headers .= '<th>Aksi</th>';
        $template = file_get_contents($this->templateDirectory . $entity . '.html');
        if ($template === false) throw new RuntimeException('Template halaman tidak dapat dibaca.');
        $bindings = [
            '{{title}}' => self::escape($definition['label']),
            '{{entity}}' => self::escape($entity),
            '{{description}}' => self::escape($this->description($entity)),
            '{{headers}}' => $headers,
            '{{rows}}' => $rowHtml,
            '{{fields}}' => $fieldsHtml,
            '{{form_title}}' => $editing ? 'Ubah ' . self::escape(strtolower($definition['label'])) : 'Tambah ' . self::escape(strtolower($definition['label'])),
            '{{form_action}}' => 'save',
            '{{record_id}}' => $editing ? (string)(int)$editing[$definition['pk']] : '',
            '{{submit_label}}' => $editing ? 'Simpan perubahan' : 'Simpan data',
            '{{cancel_link}}' => '?entity=' . self::escape($entity),
            '{{notice}}' => $notice ? '<div class="alert alert-success">' . self::escape($notice) . '</div>' : '',
            '{{error}}' => $error ? '<div class="alert alert-error">' . self::escape($error) . '</div>' : '',
            '{{count}}' => (string)count($rows),
            '{{nav_anggota}}' => $entity === 'anggota' ? 'active' : '',
            '{{nav_buku}}' => $entity === 'buku' ? 'active' : '',
            '{{nav_peminjaman}}' => $entity === 'peminjaman' ? 'active' : '',
            '{{nav_detail_peminjaman}}' => $entity === 'detail_peminjaman' ? 'active' : '',
        ];
        return str_replace(array_keys($bindings), array_values($bindings), $template);
    }

    private function definition(string $entity): array
    {
        if (!isset(PerpustakaanModel::TABLES[$entity])) throw new InvalidArgumentException('Bagian yang dipilih tidak tersedia.');
        return PerpustakaanModel::TABLES[$entity];
    }

    private function positiveId(mixed $id): int
    {
        $valid = filter_var($id, FILTER_VALIDATE_INT);
        if (!$valid || $valid < 1) throw new InvalidArgumentException('ID data tidak valid.');
        return $valid;
    }

    private function description(string $entity): string
    {
        return match ($entity) {
            'anggota' => 'Kelola profil pembaca dan kontak anggota perpustakaan.',
            'buku' => 'Atur katalog, kategori, dan ketersediaan koleksi.',
            'peminjaman' => 'Catat transaksi peminjaman dan tanggal pengembalian.',
            default => 'Lihat buku yang tercatat pada setiap transaksi peminjaman.',
        };
    }
}
