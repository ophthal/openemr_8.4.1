<?php

/**
 * Isolated Flow Board pagination test.
 *
 * FlowBoardPaginator::paginate() cuts one page (100 rows by
 * default) from the board's full sorted set, with the total the pager needs.
 *
 * @package   OpenEMR
 * @link      https://www.open-emr.org
 * @author    David Eschelbacher <psoas@tampabay.rr.com>
 * @copyright Copyright (c) 2026 OpenCoreEMR Inc.
 * @license   https://github.com/openemr/openemr/blob/master/LICENSE GNU General Public License 3
 */

declare(strict_types=1);

namespace OpenEMR\Tests\Isolated\Appointment\FlowBoard;

use OpenEMR\Appointment\FlowBoard\FlowBoardPaginator;
use PHPUnit\Framework\TestCase;

class FlowBoardPaginationTest extends TestCase
{
    /**
     * @return array<int, array{id: int}>
     */
    private static function rows(int $count): array
    {
        $rows = [];
        for ($i = 1; $i <= $count; $i++) {
            $rows[] = ['id' => $i];
        }
        return $rows;
    }

    public function testEmptyBoardIsOneEmptyPage(): void
    {
        $page = FlowBoardPaginator::paginate([], 1);

        $this->assertSame([], $page['rows']);
        $this->assertSame(0, $page['total']);
        $this->assertSame(1, $page['page']);
        $this->assertSame(1, $page['pages']);
    }

    public function testExactlyOnePageIsNotCut(): void
    {
        $page = FlowBoardPaginator::paginate(self::rows(100), 1);

        $this->assertCount(100, $page['rows']);
        $this->assertSame(100, $page['total']);
        $this->assertSame(1, $page['pages']);
    }

    public function testSecondPageHoldsTheOverflow(): void
    {
        $page = FlowBoardPaginator::paginate(self::rows(101), 2);

        $this->assertSame([['id' => 101]], $page['rows']);
        $this->assertSame(101, $page['total']);
        $this->assertSame(2, $page['page']);
        $this->assertSame(2, $page['pages']);
    }

    public function testPageBeyondTheEndClampsToTheLastPage(): void
    {
        $page = FlowBoardPaginator::paginate(self::rows(250), 99);

        $this->assertSame(3, $page['page']);
        $this->assertSame(3, $page['pages']);
        $this->assertCount(50, $page['rows']);
        $this->assertSame(201, $page['rows'][0]['id']);
    }

    public function testPageBelowOneClampsToTheFirstPage(): void
    {
        $page = FlowBoardPaginator::paginate(self::rows(250), 0);

        $this->assertSame(1, $page['page']);
        $this->assertSame(1, $page['rows'][0]['id']);
    }

    public function testCustomPageSizeReindexesRows(): void
    {
        $page = FlowBoardPaginator::paginate(self::rows(5), 2, 2);

        $this->assertSame([['id' => 3], ['id' => 4]], $page['rows']);
        $this->assertSame(3, $page['pages']);
    }
}
