<?php
namespace App\Services;

use Illuminate\Support\Collection;

/**
 * RouteAliasService
 *
 * Provides a simple runtime map of legacy route names to canonical names.
 * This is a non-destructive compatibility layer used during migration.
 */
class RouteAliasService
{
    /**
     * Cached map to avoid repeated file reads
     *
     * @var array|null
     */
    protected static $cachedMap = null;

    /**
     * Return the mapping as an associative array [legacy => canonical]
     * In production this can be loaded from CSV or DB; keep small and memory-friendly.
     *
     * @return array
     */
    public static function getMap(): array
    {
        // Return cached map if already loaded
        if (is_array(static::$cachedMap)) {
            return static::$cachedMap;
        }

        $map = [];

        // Prefer CSV mapping if configured
        try {
            $csvPath = config('route_alias.mapping_csv', base_path('ARCHIVE/mapping/old_new_route_map.csv'));
            if ($csvPath && file_exists($csvPath) && is_readable($csvPath)) {
                if (($handle = fopen($csvPath, 'r')) !== false) {
                    while (($row = fgetcsv($handle)) !== false) {
                        // Expect at least two columns: legacy,canonical
                        if (count($row) < 2) {
                            continue;
                        }
                        $legacy = trim($row[0]);
                        $canonical = trim($row[1]);
                        // Skip header-like rows where first cell contains 'legacy' or 'old'
                        $lc = strtolower($legacy);
                        if ($lc === '' || str_contains($lc, 'legacy') || str_contains($lc, 'old')) {
                            continue;
                        }
                        if ($legacy !== '' && $canonical !== '') {
                            $map[$legacy] = $canonical;
                        }
                    }
                    fclose($handle);
                }
            }
        } catch (\Throwable $e) {
            // Don't break runtime if CSV fails; fall back to inline map below.
        }

        // Fallback defaults for legacy admin route names
        $defaults = [
            'admin.website.index' => 'admin.cms.index',
            'admin.website.articles.index' => 'admin.cms.posts.index',
            'admin.website.articles.create' => 'admin.cms.posts.create',
            'admin.website.articles.edit' => 'admin.cms.posts.edit',
            'admin.website.articles.store' => 'admin.cms.posts.store',
            'admin.website.articles.update' => 'admin.cms.posts.update',
            'admin.website.articles.destroy' => 'admin.cms.posts.destroy',
            'admin.website.announcements.index' => 'admin.cms.announcements.index',
            'admin.website.announcements.create' => 'admin.cms.announcements.create',
            'admin.website.announcements.edit' => 'admin.cms.announcements.edit',
            'admin.website.announcements.store' => 'admin.cms.announcements.store',
            'admin.website.announcements.update' => 'admin.cms.announcements.update',
            'admin.website.announcements.destroy' => 'admin.cms.announcements.destroy',
            'admin.website.categories.index' => 'admin.cms.categories.index',
            'admin.website.categories.create' => 'admin.cms.categories.create',
            'admin.website.categories.edit' => 'admin.cms.categories.edit',
            'admin.website.categories.store' => 'admin.cms.categories.store',
            'admin.website.categories.update' => 'admin.cms.categories.update',
            'admin.website.categories.destroy' => 'admin.cms.categories.destroy',
            'admin.website.pages.index' => 'admin.cms.pages.index',
            'admin.website.pages.create' => 'admin.cms.pages.create',
            'admin.website.pages.edit' => 'admin.cms.pages.edit',
            'admin.website.pages.store' => 'admin.cms.pages.store',
            'admin.website.pages.update' => 'admin.cms.pages.update',
            'admin.website.pages.destroy' => 'admin.cms.pages.destroy',
            'admin.website.banners.index' => 'admin.cms.banners.index',
            'admin.website.banners.create' => 'admin.cms.banners.create',
            'admin.website.banners.edit' => 'admin.cms.banners.edit',
            'admin.website.banners.store' => 'admin.cms.banners.store',
            'admin.website.banners.update' => 'admin.cms.banners.update',
            'admin.website.banners.destroy' => 'admin.cms.banners.destroy',
            'admin.website.gallery.index' => 'admin.cms.gallery.index',
            'admin.website.gallery.create' => 'admin.cms.gallery.create',
            'admin.website.gallery.edit' => 'admin.cms.gallery.edit',
            'admin.website.gallery.store' => 'admin.cms.gallery.store',
            'admin.website.gallery.update' => 'admin.cms.gallery.update',
            'admin.website.gallery.destroy' => 'admin.cms.gallery.destroy',
            'admin.website.settings' => 'admin.settings.website',
            'student.dashboard' => 'siswa.dashboard',
            'academic.years.index' => 'admin.academic.tahun-ajaran.index',
        ];

        // Merge defaults for any missing entries
        $map = $map + $defaults;

        static::$cachedMap = $map;
        return $map;
    }

    /**
     * Resolve legacy route name to canonical name if available
     *
     * @param string $name
     * @return string|null
     */
    public static function resolve(string $name): ?string
    {
        $map = static::getMap();
        return $map[$name] ?? null;
    }
}
