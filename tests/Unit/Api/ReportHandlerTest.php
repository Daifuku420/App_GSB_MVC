<?php
namespace Tests\Unit\Api;

use App\Api\ReportHandler;
use InvalidArgumentException;
use PDO;
use PDOStatement;
use PHPUnit\Framework\MockObject\Stub;
use PHPUnit\Framework\TestCase;

class ReportHandlerTest extends TestCase
{
    private PDO&Stub $pdoStub;
    private PDOStatement&Stub $stmtStub;
    private ReportHandler $handler;

    protected function setUp(): void
    {
        parent::setUp();
        $this->pdoStub = $this->createStub(PDO::class);
        $this->stmtStub = $this->createStub(PDOStatement::class);
        $this->handler = new ReportHandler($this->pdoStub);
    }

    public function testGetReportsByMatriculeSuccess(): void
    {
        $matricule = 'a131';
        $expectedReports = [
            ['rap_num' => 1, 'rap_bilan' => 'Bilan 1'],
            ['rap_num' => 2, 'rap_bilan' => 'Bilan 2'],
        ];

        $this->stmtStub->method('fetchAll')
            ->willReturn($expectedReports);

        $this->pdoStub->method('prepare')
            ->willReturn($this->stmtStub);

        $reports = $this->handler->getReportsByMatricule($matricule);

        $this->assertEquals($expectedReports, $reports);
    }

    public function testGetReportsByMatriculeThrowsExceptionWhenMatriculeIsNull(): void
    {
        $this->expectExceptionObject(new InvalidArgumentException("Missing 'matricule' in POST body", 400));
        $this->handler->getReportsByMatricule(null);
    }

    public function testGetReportsByMatriculeThrowsExceptionWhenMatriculeIsEmpty(): void
    {
        $this->expectExceptionObject(new InvalidArgumentException("Missing 'matricule' in POST body", 400));
        $this->handler->getReportsByMatricule('');
    }
}