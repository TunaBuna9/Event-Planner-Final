<?php

declare(strict_types=1);

class User
{
    public int $id;
    public string $name;
    public string $email;

    public function __construct(
        int $id,
        string $name,
        string $email,
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;

    }

    public static function fromRow(array $row): User
    {
        return new User(

            (int) $row['id'],
            $row['name'],
            $row['email'],
        );
    }
}
