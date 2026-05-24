<?php

namespace App\Repositories;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Repository Dasar (BaseRepository)
 *
 * Menyediakan operasi CRUD dasar yang dapat digunakan ulang
 * oleh semua repository turunan. Pola Repository memisahkan
 * logika akses data dari logika bisnis.
 */
abstract class BaseRepository
{
    /**
     * Model yang dikelola repository ini.
     */
    protected Model $model;

    /**
     * Inisialisasi repository dengan model yang sesuai.
     */
    abstract protected function setModel(): void;

    /**
     * Constructor.
     */
    public function __construct()
    {
        $this->setModel();
    }

    /**
     * Ambil semua data.
     *
     * @param array $columns Kolom yang ingin diambil
     * @return Collection
     */
    public function all(array $columns = ['*']): Collection
    {
        return $this->model->all($columns);
    }

    /**
     * Ambil semua data dengan pagination.
     *
     * @param int $perPage Jumlah data per halaman
     * @return LengthAwarePaginator
     */
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return $this->model->paginate($perPage);
    }

    /**
     * Temukan data berdasarkan ID.
     *
     * @param int $id ID data
     * @param array $columns Kolom yang ingin diambil
     * @return Model|null
     */
    public function find(int $id, array $columns = ['*']): ?Model
    {
        return $this->model->find($id, $columns);
    }

    /**
     * Temukan data berdasarkan ID atau lempar exception.
     *
     * @param int $id ID data
     * @return Model
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     */
    public function findOrFail(int $id): Model
    {
        return $this->model->findOrFail($id);
    }

    /**
     * Temukan data berdasarkan field tertentu.
     *
     * @param string $field Nama kolom
     * @param mixed $value Nilai yang dicari
     * @return Model|null
     */
    public function findBy(string $field, mixed $value): ?Model
    {
        return $this->model->where($field, $value)->first();
    }

    /**
     * Buat data baru.
     *
     * @param array $data Data yang akan disimpan
     * @return Model
     */
    public function create(array $data): Model
    {
        return $this->model->create($data);
    }

    /**
     * Update data berdasarkan ID.
     *
     * @param int $id ID data
     * @param array $data Data yang akan diupdate
     * @return bool
     */
    public function update(int $id, array $data): bool
    {
        $record = $this->findOrFail($id);
        return $record->update($data);
    }

    /**
     * Hapus data berdasarkan ID (soft delete jika model mendukung).
     *
     * @param int $id ID data
     * @return bool
     */
    public function delete(int $id): bool
    {
        $record = $this->findOrFail($id);
        return $record->delete();
    }

    /**
     * Ambil data yang sudah dihapus (soft-deleted).
     *
     * @return Collection
     */
    public function trashed(): Collection
    {
        return $this->model->onlyTrashed()->get();
    }

    /**
     * Pulihkan data yang sudah dihapus.
     *
     * @param int $id ID data
     * @return bool
     */
    public function restore(int $id): bool
    {
        return $this->model->onlyTrashed()->findOrFail($id)->restore();
    }
}
