<?php

/**
 * FlowBoardPaginator
 *
 * One page of Flow Board rows, cut from the full sorted set, with the total the
 * board's pager needs.
 *
 * @package   OpenEMR
 * @link      https://www.open-emr.org
 * @copyright Copyright (c) 2026 OpenCoreEMR Inc.
 * @license   https://github.com/openemr/openemr/blob/master/LICENSE GNU General Public License 3
 */

declare(strict_types=1);

namespace OpenEMR\Appointment\FlowBoard;

final readonly class FlowBoardPaginator
{
    /** Rows rendered per Flow Board page when the user has not chosen a size. */
    public const DEFAULT_PAGE_SIZE = 50;

    /** The sizes the Settings menu offers (the user's own choice is a user setting). */
    public const PAGE_SIZES = [25, 50, 100, 200];

    /**
     * The requested page of $appointments, clamped into range.
     *
     * The board fetches every appointment in range and expands repeats in PHP, so there is
     * no SQL LIMIT to lean on (fetchEvents' $nextX is a per-event expansion cap for the
     * calendar's "next X" lists, and passing it would drop the to-date bound). Slicing the
     * expanded set here still keeps the page's per-row tracker queries and the rendered
     * fragment to one page's worth. Callers count summaries from the full set before slicing.
     *
     * @param array<int, array<mixed>> $appointments
     * @return array{rows: array<int, array<mixed>>, total: int, page: int, pages: int}
     */
    public static function paginate(array $appointments, int $page, int $perPage = self::DEFAULT_PAGE_SIZE): array
    {
        $perPage = max(1, $perPage);
        $total = count($appointments);
        $pages = max(1, intdiv($total + $perPage - 1, $perPage));
        $page = min(max(1, $page), $pages);

        return [
            'rows' => array_slice($appointments, ($page - 1) * $perPage, $perPage),
            'total' => $total,
            'page' => $page,
            'pages' => $pages,
        ];
    }
}
