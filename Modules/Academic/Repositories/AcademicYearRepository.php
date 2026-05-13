<?php

namespace Modules\Academic\Repositories;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Modules\Academic\Models\TahunAjaran;


class AcademicYearRepository extends BaseRepository
{
    public function __construct(TahunAjaran $model)
    {
        parent::__construct($model);
    }

    /**
     * Get the active academic year
     */
    public function getActive(): ?TahunAjaran
    {
        return $this->model->active()->first();
    }

    /**
     * Get all academic years with filters
     */
    public function getAllWithFilters(array $filters = []): Collection
    {
        $query = $this->model->query();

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

    /**
     * Activate an academic year (atomic operation)
     */
    public function activate(int $id): bool
    {
        return DB::transaction(function () use ($id) {
            // Deactivate all other academic years
            $this->model->where('status', 'active')->update(['status' => 'draft']);

            // Activate the selected one
            $tahunAjaran = $this->find($id);
            if (!$tahunAjaran) {
                return false;
            }

            return $tahunAjaran->activate();
        });
    }

    /**
     * Check if academic year can be deleted
     */
    public function canDelete(int $id): bool
    {
        $tahunAjaran = $this->find($id);
        return $tahunAjaran ? $tahunAjaran->canBeDeleted() : false;
    }

    /**
     * Archive an academic year
     */
    public function archive(int $id): bool
    {
        $tahunAjaran = $this->find($id);
        return $tahunAjaran ? $tahunAjaran->archive() : false;
    }

    /**
     * Get academic year with relationships
     */
    public function getWithRelations(int $id): ?TahunAjaran
    {
        return $this->model
            ->with(['semesters', 'kelas', 'calendars'])
            ->find($id);
    }

    /**
     * Get statistics for an academic year
     */
    public function getStatistics(int $id): array
    {
        $tahunAjaran = $this->find($id);
        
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

    /**
     * Check if academic year name is unique
     */
    public function isNameUnique(string $nama, ?int $excludeId = null): bool
    {
        $query = $this->model->where('nama', $nama);
        
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return !$query->exists();
    }

    /**
     * Get academic years for dropdown
     */
    public function getForDropdown(): Collection
    {
        return $this->model
            ->orderBy('nama', 'desc')
            ->get(['id', 'nama', 'status']);
    }
}
