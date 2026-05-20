<?php

namespace Modules\Academic\Services;

use Carbon\Carbon;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Cache\TaggableStore;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Modules\Academic\Models\Semester;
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
        $data = $this->normalizeAcademicYearData($data);

        if (!$this->isNameUnique($data['nama'])) {
            throw ValidationException::withMessages(['nama' => ['Nama tahun ajaran sudah digunakan.']]);
        }

        if (!$this->validateYearFormat($data['nama'])) {
            throw ValidationException::withMessages(['nama' => ['Format tahun ajaran harus: YYYY/YYYY dan berurutan (contoh: 2025/2026)']]);
        }

        if (!isset($data['status'])) {
            $data['status'] = 'draft';
        }

        $tahunAjaran = $this->model->create($data);

        $this->syncAutomaticSemesters($tahunAjaran);

        $this->clearCache();

        Log::info('Academic year created', ['id' => $tahunAjaran->id, 'nama' => $tahunAjaran->nama]);

        return $tahunAjaran;
    }

    public function update(int $id, array $data): TahunAjaran
    {
        $data = $this->normalizeAcademicYearData($data);

        if (isset($data['nama']) && !$this->isNameUnique($data['nama'], $id)) {
            throw ValidationException::withMessages(['nama' => ['Nama tahun ajaran sudah digunakan.']]);
        }

        if (isset($data['nama']) && !$this->validateYearFormat($data['nama'])) {
            throw ValidationException::withMessages(['nama' => ['Format tahun ajaran harus: YYYY/YYYY dan berurutan (contoh: 2025/2026)']]);
        }

        $tahunAjaran = $this->model->findOrFail($id);
        $tahunAjaran->update($data);

        $this->syncAutomaticSemesters($tahunAjaran->fresh());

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
            throw ValidationException::withMessages(['id' => ['Tahun ajaran tidak dapat dihapus karena masih memiliki data terkait (kelas, semester, dll).']]);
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
        if (!preg_match('/^(\d{4})\/(\d{4})$/', $nama, $matches)) {
            return false;
        }

        return ((int) $matches[2]) === ((int) $matches[1] + 1);
    }

    protected function normalizeAcademicYearData(array $data): array
    {
        if (!isset($data['nama']) || !$this->validateYearFormat((string) $data['nama'])) {
            return $data;
        }

        [$startYear, $endYear] = $this->extractAcademicYearBounds((string) $data['nama']);

        $data['tanggal_mulai'] = Carbon::create($startYear, 7, 1)->toDateString();
        $data['tanggal_selesai'] = Carbon::create($endYear, 6, 30)->toDateString();

        unset($data['auto_create_semesters']);

        return $data;
    }

    public function applyAutomaticSemesterPeriod(array $data, ?Semester $semester = null): array
    {
        $tahunAjaranId = $data['tahun_ajaran_id'] ?? $semester?->tahun_ajaran_id;
        $tahunAjaran = $tahunAjaranId ? $this->model->newQuery()->find($tahunAjaranId) : null;

        if (!$tahunAjaran || !$this->validateYearFormat($tahunAjaran->nama)) {
            return $data;
        }

        [$startYear, $endYear] = $this->extractAcademicYearBounds($tahunAjaran->nama);
        $isGenap = $this->isGenapSemester((string) ($data['nama'] ?? $semester?->nama ?? ''), isset($data['order']) ? (int) $data['order'] : $semester?->order);

        if ($isGenap) {
            $data['tanggal_mulai'] = Carbon::create($endYear, 1, 1)->toDateString();
            $data['tanggal_selesai'] = Carbon::create($endYear, 6, 30)->toDateString();
            $data['order'] = $data['order'] ?? 2;

            return $data;
        }

        $data['tanggal_mulai'] = Carbon::create($startYear, 7, 1)->toDateString();
        $data['tanggal_selesai'] = Carbon::create($startYear, 12, 31)->toDateString();
        $data['order'] = $data['order'] ?? 1;

        return $data;
    }

    protected function syncAutomaticSemesters(TahunAjaran $tahunAjaran): void
    {
        if (!$this->validateYearFormat($tahunAjaran->nama)) {
            return;
        }

        [$startYear, $endYear] = $this->extractAcademicYearBounds($tahunAjaran->nama);

        $tahunAjaran->semesters()->updateOrCreate(
            ['nama' => 'Semester Ganjil'],
            [
                'order' => 1,
                'tanggal_mulai' => Carbon::create($startYear, 7, 1)->toDateString(),
                'tanggal_selesai' => Carbon::create($startYear, 12, 31)->toDateString(),
            ]
        );

        $tahunAjaran->semesters()->updateOrCreate(
            ['nama' => 'Semester Genap'],
            [
                'order' => 2,
                'tanggal_mulai' => Carbon::create($endYear, 1, 1)->toDateString(),
                'tanggal_selesai' => Carbon::create($endYear, 6, 30)->toDateString(),
            ]
        );
    }

    protected function extractAcademicYearBounds(string $nama): array
    {
        preg_match('/^(\d{4})\/(\d{4})$/', $nama, $matches);

        return [(int) $matches[1], (int) $matches[2]];
    }

    protected function isGenapSemester(string $nama, ?int $order = null): bool
    {
        $normalizedName = Str::lower($nama);

        return $order === 2 || Str::contains($normalizedName, ['genap', 'semester 2', 'semester ii', '2']);
    }

    protected function isNameUnique(string $nama, ?int $ignoreId = null): bool
    {
        $query = $this->model->newQuery()->where('nama', $nama);

        if ($ignoreId) {
            $query->where('id', '!=', $ignoreId);
        }

        return !$query->exists();
    }

    protected function clearCache(): void
    {
        Cache::forget('active_academic_year');
        Cache::forget('active_academic_semester');

        if (Cache::getStore() instanceof TaggableStore) {
            Cache::tags(['academic'])->flush();
        }
    }
}
