<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
// 1. ADICIONE ESTES 'USE' NO TOPO
use Illuminate\Support\Facades\Event;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification; // O listener LENTO
use App\Listeners\EnviarEmailDeVerificacaoEmFila; // O nosso listener RÁPIDO

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // 2. ADICIONE ESTAS DUAS LINHAS AQUI DENTRO
        
        // Remove o listener padrão (lento) do evento Registered
        Event::forget(Registered::class, [SendEmailVerificationNotification::class]);
        
        // Adiciona o nosso listener (rápido e em fila) para o mesmo evento
        Event::listen(Registered::class, EnviarEmailDeVerificacaoEmFila::class);
    }
}