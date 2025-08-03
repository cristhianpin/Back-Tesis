<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 *
 */
class InvalidateTokens extends Command
{
    /**
     * @var string
     */
    protected $signature = 'jwt:invalidate-all';
    /**
     * @var string
     */
    protected $description = 'Incrementa token_version para invalidar todos los JWT activos';

    /**
     * @return void
     */
    public function handle(): void
    {
        User::query()->update([
            'token_version' => DB::raw('token_version + 1'),
            'session_status' => false,
        ]);;
        $this->info('Todos los tokens han sido invalidados correctamente.');
    }
}


