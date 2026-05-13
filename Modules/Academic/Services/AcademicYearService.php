<?php

namespace Modules\Academic\Services;

use Exception;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Modules\Academic\Models\TahunAjaran;
use Modules\Academic\Repositories\AcademicYearRepository;
use Modules\Academic\Repositories\BaseRepository;


class AcademicYearService extends BaseService
{

    public function __construct(AcademicYearRepository $repository)
    {
        parent::__construct($repository);
    }

    /**
     * Get active academic year (cached)
     */
    public function getActiveAcademicYear(): ?TahunAjaran
    {
        return Cache::remember('active_academic_year', 3600, function () {
            return $this->repository->getActive();
        });
    }

    /**
     * Get all academic years with filters
     */
    public function getAllWithFilters(array $filters = []): Collection
    {
        return $this->repository->getAllWithFilters($filters);
    }

    /**
     * Create a new academic year
     */
    public function create(array $data): TahunAjaran
    {
        // Validate unique name
        if (!$this->repository->isNameUnique($data['nama'])) {
            throw new Exception('Nama tahun ajaran sudah digunakan.');
        }

        // Validate format (e.g., 2025/2026)
        if (!$this->validateYearFormat($data['nama'])) {
            throw new Exception('Format tahun ajaran harus: YYYY/YYYY (contoh: 2025/2026)');
        }

        // Set default status if not provided
        if (!isset($data['status'])) {
            $data['status'] = 'draft';
        }

        $tahunAjaran = $this->repository->create($data);

        // Auto-create semesters if requested
        if (isset($data['auto_create_semesters']) && $data['auto_create_semesters']) {
            $this->autoCreateSemesters($tahunAjaran);
        }

        // Clear cache
        $this->clearCache();

        Log::info('Academic year created', ['id' => $tahunAjaran->id, 'nama' => $tahunAjaran->nama]);

        return $tahunAjaran;
    }

    /**
     * Update academic year
     */
    public function update(int $id, array $data): TahunAjaran
    {
        // Validate unique name
        if (isset($data['nama']) && !$this->repository->isNameUnique($data['nama'], $id)) {
            throw new Exception('Nama tahun ajaran sudah digunakan.');
        }

        // Validate format
        if (isset($data['nama']) && !$this->validateYearFormat($data['nama'])) {
            throw new Exception('Format tahun ajaran harus: YYYY/YYYY (contoh: 2025/2026)');
        }

        $tahunAjaran = $this->repository->update($id, $data);

        // Clear cache
        $this->clearCache();

        Log::info('Academic year updated', ['id' => $id]);

        return $tahunAjaran;
    }

    /**
     * Activate academic year
     */
    public function activate(int $id): bool
    {
        $result = $this->repository->activate($id);

        if ($result) {
            // Clear cache
            $this->clearCache();

            Log::info('Academic year activated', ['id' => $id]);
        }

        return $result;
    }

    /**
     * Archive academic year
     */
    public function archive(int $id): bool
    {
        $result = $this->repository->archive($id);

        if ($result) {
            // Clear cache
            $this->clearCache();

            Log::info('Academic year archived', ['id' => $id]);
        }

        return $result;
    }

    /**
     * Delete academic year
     */
    public function delete(int $id): bool
    {
        // Check if can be deleted
        if (!$this->repository->canDelete($id)) {
            throw new Exception('Tahun ajaran tidak dapat dihapus karena masih memiliki data terkait (kelas, semester, dll).');
        }

        $result = $this->repository->delete($id);

        if ($result) {
            // Clear cache
            $this->clearCache();

            Log::info('Academic year deleted', ['id' => $id]);
        }

        return $result;
    }

    /**
     * Get academic year with details
     */
    public function getWithDetails(int $id): ?TahunAjaran
    {
        return $this->repository->getWithRelations($id);
    }

    /**
     * Get statistics
     */
    public function getStatistics(int $id): array
    {
        return $this->repository->getStatistics($id);
    }

    /**
     * Get for dropdown
     */
    public function getForDropdown(): Collection
    {
        return $this->repository->getForDropdown();
    }

    /**
     * Validate year format (YYYY/YYYY)
     */
    protected function validateYearFormat(string $nama): bool
    {
        return preg_match('/^\d{4}\/\d{4}$/', $nama);
    }

    /**
     * Auto-create semesters for academic year
     */
    protected function autoCreateSemesters(TahunAjaran $tahunAjaran): void
    {
        // Create Semester Ganjil
        $tahunAjaran->semesters()->create([
            'nama' => 'Semester Ganjil',
            'status' => 'draft',
            'order' => 1,
        ]);

        // Create Semester Genap
        $tahunAjaran->semesters()->create([
            'nama' => 'Semester Genap',
            'status' => 'draft',
            'order' => 2,
        ]);
    }

    /**
     * Clear cache
     */
    protected function clearCache(): void
    {
        Cache::forget('active_academic_year');
        Cache::tags(['academic'])->flush();
    }
}
