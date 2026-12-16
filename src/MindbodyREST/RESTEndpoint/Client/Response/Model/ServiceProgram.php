<?php

declare(strict_types=1);

namespace MiguelAlcaino\MindbodyApiClient\MindbodyREST\RESTEndpoint\Client\Response\Model;

use JMS\Serializer\Annotation as Serializer;

/**
 * The service category (program) a client's pricing option belongs to, as client/clientservices returns it. Its
 * ScheduleType says what the pricing option can pay for: Class, Enrollment, Appointment, Resource, Media or Arrival.
 *
 * Every field is nullable: Mindbody leaves some of them null here (ScheduleOffset, for one), unlike site/programs.
 */
class ServiceProgram
{
    #[Serializer\SerializedName('Id')]
    private ?int $id = null;

    #[Serializer\SerializedName('Name')]
    private ?string $name = null;

    #[Serializer\SerializedName('ScheduleType')]
    private ?string $scheduleType = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function getScheduleType(): ?string
    {
        return $this->scheduleType;
    }
}
