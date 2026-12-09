<?php
declare(strict_types=1);

final class PerpustakaanModel
{
    public const TABLES = [
        'anggota' => [
            'label' => 'Anggota', 'table' => 'anggota', 'pk' => 'id_anggota',
            'fields' => [
                'nama' => ['label' => 'Nama lengkap', 'type' => 'text', 'required' => true],
                'email' => ['label' => 'Email', 'type' => 'email', 'required' => true],
                'telepon' => ['label' => 'Nomor telepon', 'type' => 'text', 'required' => true],
                'tanggal_daftar' => ['label' => 'Tanggal daftar', 'type' => 'date', 'required' => true],
            ],
            'columns' => ['nama' => 'Nama', 'email' => 'Email', 'telepon' => 'Telepon', 'tanggal_daftar' => 'Tanggal daftar'],
        ],
        'buku' => [
            'label' => 'Buku', 'table' => 'buku', 'pk' => 'id_buku',
            'fields' => [
                'judul' => ['label' => 'Judul buku', 'type' => 'text', 'required' => true],
                'penulis' => ['label' => 'Penulis', 'type' => 'text', 'required' => true],
                'kategori' => ['label' => 'Kategori', 'type' => 'text', 'required' => true],
                'tahun_terbit' => ['label' => 'Tahun terbit', 'type' => 'number', 'required' => true, 'min' => 1000, 'max' => 2100],
                'stok' => ['label' => 'Stok', 'type' => 'number', 'required' => true, 'min' => 0],
            ],
            'columns' => ['judul' => 'Judul', 'penulis' => 'Penulis', 'kategori' => 'Kategori', 'tahun_terbit' => 'Tahun', 'stok' => 'Stok'],
        ],
        'peminjaman' => [
            'label' => 'Peminjaman', 'table' => 'peminjaman', 'pk' => 'id_peminjaman',
            'fields' => [
                'id_anggota' => ['label' => 'Anggota', 'type' => 'select', 'required' => true, 'source' => 'anggota', 'source_key' => 'id_anggota', 'source_label' => 'nama'],
                'tanggal_pinjam' => ['label' => 'Tanggal pinjam', 'type' => 'date', 'required' => true],
                'tanggal_jatuh_tempo' => ['label' => 'Jatuh tempo', 'type' => 'date', 'required' => true],
                'status' => ['label' => 'Status', 'type' => 'select_static', 'required' => true, 'options' => ['Dipinjam', 'Dikembalikan', 'Terlambat']],
            ],
            'columns' => ['id_anggota' => 'Anggota', 'tanggal_pinjam' => 'Tanggal pinjam', 'tanggal_jatuh_tempo' => 'Jatuh tempo', 'status' => 'Status'],
        ],
        'detail_peminjaman' => [
            'label' => 'Detail peminjaman', 'table' => 'detail_peminjaman', 'pk' => 'id_detail',
            'fields' => [
                'id_peminjaman' => ['label' => 'Transaksi', 'type' => 'select', 'required' => true, 'source' => 'peminjaman', 'source_key' => 'id_peminjaman', 'source_label' => 'id_peminjaman'],
                'id_buku' => ['label' => 'Buku', 'type' => 'select', 'required' => true, 'source' => 'buku', 'source_key' => 'id_buku', 'source_label' => 'judul'],
                'jumlah' => ['label' => 'Jumlah', 'type' => 'number', 'required' => true, 'min' => 1],
                'denda' => ['label' => 'Denda (Rp)', 'type' => 'number', 'required' => true, 'min' => 0],
            ],
            'columns' => ['id_peminjaman' => 'ID transaksi', 'id_buku' => 'Buku', 'jumlah' => 'Jumlah', 'denda' => 'Denda (Rp)'],
        ],
    ];

    public function __construct(private PDO $pdo) {}

    public function all(string $entity): array
    {
        $this->assertEntity($entity);
        $definition = self::TABLES[$entity];
        $statement = $this->pdo->query('SELECT * FROM `' . $definition['table'] . '` ORDER BY `' . $definition['pk'] . '` DESC');
        return $statement->fetchAll();
    }

    public function find(string $entity, int $id): ?array
    {
        $definition = $this->definition($entity);
        $statement = $this->pdo->prepare('SELECT * FROM `' . $definition['table'] . '` WHERE `' . $definition['pk'] . '` = :id');
        $statement->execute(['id' => $id]);
        $row = $statement->fetch();
        return $row ?: null;
    }

    public function choices(string $entity): array
    {
        $definition = $this->definition($entity);
        return $this->pdo->query('SELECT * FROM `' . $definition['table'] . '` ORDER BY `' . $definition['pk'] . '` DESC')->fetchAll();
    }

    public function insert(string $entity, array $values): void
    {
        $definition = $this->definition($entity);
        $fields = array_keys($definition['fields']);
        $names = implode(', ', array_map(static fn(string $field): string => '`' . $field . '`', $fields));
        $marks = implode(', ', array_map(static fn(string $field): string => ':' . $field, $fields));
        $statement = $this->pdo->prepare('INSERT INTO `' . $definition['table'] . '` (' . $names . ') VALUES (' . $marks . ')');
        $statement->execute(array_intersect_key($values, array_flip($fields)));
    }

    public function update(string $entity, int $id, array $values): void
    {
        $definition = $this->definition($entity);
        $fields = array_keys($definition['fields']);
        $set = implode(', ', array_map(static fn(string $field): string => '`' . $field . '` = :' . $field, $fields));
        $statement = $this->pdo->prepare('UPDATE `' . $definition['table'] . '` SET ' . $set . ' WHERE `' . $definition['pk'] . '` = :record_id');
        $values = array_intersect_key($values, array_flip($fields));
        $values['record_id'] = $id;
        $statement->execute($values);
    }

    public function delete(string $entity, int $id): void
    {
        $definition = $this->definition($entity);
        $statement = $this->pdo->prepare('DELETE FROM `' . $definition['table'] . '` WHERE `' . $definition['pk'] . '` = :id');
        $statement->execute(['id' => $id]);
    }

    private function definition(string $entity): array
    {
        $this->assertEntity($entity);
        return self::TABLES[$entity];
    }

    private function assertEntity(string $entity): void
    {
        if (!isset(self::TABLES[$entity])) {
            throw new InvalidArgumentException('Data yang dipilih tidak tersedia.');
        }
    }
}
