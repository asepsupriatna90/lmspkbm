<?php

namespace Modules\Academic\Services;

use Exception;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Modules\Academic\Models\TahunAjaran;

class AcademicYearService
{
    protected TahunAjaran $model;

    public function __construct(TahunAjaran $model)
    {
        $this->model = $model;
    }

    public function getActiveAcademicYear(): ?TahunAjaran
    {
        return Cache::remember('active_academic_year', 3600, function () {
            return $this->model->active()->first();
        });
    }

    public function getAllWithFilters(array $filters = []): Collection
    {
        $query = $this->model->newQuery();

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['search'])) {
            $query->where('nama', 'like', '%' . $filters['search'] . '%');
        }

        if (isset($filters['year'])) {
            $query->whereYear('tanggal_mulai', $filters['year']);
        }

        return $query->latest('id')->get();
    }

    public function create(array $data): TahunAjaran
    {
        if (!$this->isNameUnique($data['nama'])) {
            throw new Exception('Nama tahun ajaran sudah digunakan.');
        }

        if (!$this->validateYearFormat($data['nama'])) {
            throw new Exception('Format tahun ajaran harus: YYYY/YYYY (contoh: 2025/2026)');
        }

        if (!isset($data['status'])) {
            $data['status'] = 'draft';
        }

        $tahunAjaran = $this->model->create($data);

        if (isset($data['auto_create_semesters']) && $data['auto_create_semesters']) {
            $this->autoCreateSemesters($tahunAjaran);
        }

        $this->clearCache();

        Log::info('Academic year created', ['id' => $tahunAjaran->id, 'nama' => $tahunAjaran->nama]);

        return $tahunAjaran;
    }

    public function update(int $id, array $data): TahunAjaran
    {
        if (isset($data['nama']) && !$this->isNameUnique($data['nama'], $id)) {
            throw new Exception('Nama tahun ajaran sudah digunakan.');
        }

        if (isset($data['nama']) && !$this->validateYearFormat($data['nama'])) {
            throw new Exception('Format tahun ajaran harus: YYYY/YYYY (contoh: 2025/2026)');
        }

        $tahunAjaran = $this->model->findOrFail($id);
        $tahunAjaran->update($data);

        $this->clearCache();

        Log::info('Academic year updated', ['id' => $id]);

        return $tahunAjaran;
    }

    public function activate(int $id): bool
    {
        $result = 
            \Illuminate\Support\Facades\DB::transaction(function () use ($id) {
                $this->model->where('status', 'active')->update(['status' => 'draft']);

                $tahunAjaran = $this->model->find($id);
                if (!$tahunAjaran) {
                    return false;
                }

                return $tahunAjaran->activate();
            });

        if ($result) {
            $this->clearCache();
            Log::info('Academic year activated', ['id' => $id]);
        }

        return (bool) $result;
    }

    public function archive(int $id): bool
    {
        $tahunAjaran = $this->model->find($id);
        if (!$tahunAjaran) {
            return false;
        }

        $result = $tahunAjaran->archive();

        if ($result) {
            $this->clearCache();
            Log::info('Academic year archived', ['id' => $id]);
        }

        return $result;
    }

    public function delete(int $id): bool
    {
        $tahunAjaran = $this->model->find($id);
        if (!$tahunAjaran) {
            return false;
        }

        if (!$tahunAjaran->canBeDeleted()) {
            throw new Exception('Tahun ajaran tidak dapat dihapus karena masih memiliki data terkait (kelas, semester, dll).');
        }

        $result = $tahunAjaran->delete();

        if ($result) {
            $this->clearCache();
            Log::info('Academic year deleted', ['id' => $id]);
        }

        return (bool) $result;
    }

    public function getWithDetails(int $id): ?TahunAjaran
    {
        return $this->model->with(['semesters', 'kelas', 'calendars'])->find($id);
    }

    public function getStatistics(int $id): array
    {
        $tahunAjaran = $this->model->find($id);

        if (!$tahunAjaran) {
            return [];
        }

        return [
            'total_semesters' => $tahunAjaran->semesters()->count(),
            'total_kelas' => $tahunAjaran->kelas()->count(),
            'total_calendars' => $tahunAjaran->calendars()->count(),
            'active_semesters' => $tahunAjaran->semesters()->where('status', 'active')->count(),
        ];
    }

    public function getForDropdown(): Collection
    {
        return $this->model->orderBy('nama', 'desc')->get(['id', 'nama', 'status']);
    }

    protected function validateYearFormat(string $nama): bool
    {
        return preg_match('/^\d{4}\/\d{4}$/', $nama);
    }

    protected function autoCreateSemesters(TahunAjaran $tahunAjaran): void
    {
        $tahunAjaran->semesters()->create([
            'nama' => 'Semester Ganjil',
            'status' => 'draft',
            'order' => 1,
        ]);

        $tahunAjaran->semesters()->create([
            'nama' => 'Semester Genap',
            'status' => 'draft',
            'order' => 2,
        ]);
    }

    protected function clearCache(): void
    {
        Cache::forget('active_academic_year');
        Cache::tags(['academic'])->flush();
    }
}
