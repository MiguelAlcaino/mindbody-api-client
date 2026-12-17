<?php

declare(strict_types=1);

namespace MiguelAlcainoTest\MindbodyApiClient\Test\Unit\MindbodyREST\RESTEndpoint\Client\Response;

use JMS\Serializer\SerializerBuilder;
use JMS\Serializer\SerializerInterface;
use MiguelAlcaino\MindbodyApiClient\MindbodyREST\RESTEndpoint\Client\Response\GETClientServicesResponse;
use PHPUnit\Framework\TestCase;

/**
 * The Program of each pricing option says what it can pay for (its ScheduleType). The payloads are the shape
 * client/clientservices returns, ScheduleOffset null included.
 */
class GETClientServicesResponseDeserializationTest extends TestCase
{
    private SerializerInterface $serializer;

    protected function setUp(): void
    {
        parent::setUp();

        $this->serializer = SerializerBuilder::create()->build();
    }

    public function testAPricingOptionWithoutAProgramHasNone(): void
    {
        $clientService = $this->deserialize(null)->getClientServices()[0];

        $this->assertNull($clientService->getProgram());
    }

    public function testThePricingOptionsProgramIsRead(): void
    {
        $clientService = $this->deserialize([
            'Id'                   => 25,
            'Name'                 => 'Member Discounts',
            'ScheduleType'         => 'Arrival',
            'CancelOffset'         => 0,
            'ContentFormats'       => ['InPerson'],
            'ScheduleOffset'       => null,
            'ScheduleOffsetEnd'    => 0,
            'PricingRelationships' => ['PaysFor' => [], 'PaidBy' => []],
        ])->getClientServices()[0];

        $program = $clientService->getProgram();
        $this->assertNotNull($program);
        $this->assertSame(25, $program->getId());
        $this->assertSame('Member Discounts', $program->getName());
        $this->assertSame('Arrival', $program->getScheduleType());
        $this->assertSame(636781, $clientService->getId());
    }

    /**
     * @param array<string, mixed>|null $program
     */
    private function deserialize(?array $program): GETClientServicesResponse
    {
        $clientService = [
            'ActiveDate'     => '2025-08-27T00:00:00',
            'Count'          => 1,
            'Current'        => true,
            'ExpirationDate' => '2027-08-27T00:00:00',
            'Id'             => 636781,
            'ProductId'      => 101225,
            'Name'           => 'Loyalty Reward',
            'PaymentDate'    => '2025-08-27T00:00:00',
            'Remaining'      => 1,
            'SiteId'         => 564676,
        ];
        if (null !== $program) {
            $clientService['Program'] = $program;
        }

        /** @var GETClientServicesResponse $response */
        $response = $this->serializer->deserialize(
            (string)json_encode([
                'PaginationResponse' => ['RequestedLimit' => 100, 'RequestedOffset' => 0, 'PageSize' => 1, 'TotalResults' => 1],
                'ClientServices'     => [$clientService],
            ]),
            GETClientServicesResponse::class,
            'json',
        );

        return $response;
    }
}
