<?php

namespace Tests\Support;

trait UsesChatDatabase
{
    protected function setUpUsesChatDatabase(): void
    {
        // Run only the two migrations needed for chat on an isolated database.
        config([
            'database.default' => 'chat_test',
            'database.connections.chat_test' => [
                'driver' => 'sqlite',
                'database' => ':memory:',
                'foreign_key_constraints' => true,
            ],
        ]);
        (require database_path('migrations/0001_01_01_000000_create_users_table.php'))->up();
        (require database_path('migrations/2026_12_12_223858_create_chat_tables.php'))->up();
    }
}
