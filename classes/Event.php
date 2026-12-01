<?php

declare(strict_types=1);

class Event{
    public ?int $id;
    public string $title;
    public string $event_date;
    public string $location;
    public string $description;

    public function __construct(
        string $title,
        string $event_date,
        string $location,
        string $description,
        ?int $id
    )
    {
       $this->id = $id;
       $this->title = $title;
       $this->event_date = $event_date;
       $this->location = $location;
       $this->description = $description;
    }

    public static function fromRow(array $row): Event{
        return new Event(
            $row['title'],
            $row['event_date'],
            $row['location'],
            $row['description'],
            (int) $row['id'],
        );
    }
}