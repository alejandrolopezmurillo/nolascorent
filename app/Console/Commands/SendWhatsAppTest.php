<?php

namespace App\Console\Commands;

use App\Services\WhatsAppService;
use Illuminate\Console\Command;

class SendWhatsAppTest extends Command
{
    protected $signature = 'whatsapp:test
                            {phone : Número de destino, con código de país (ej. +15045559876)}
                            {--message=Mensaje de prueba de Nolascorent: la conexión con WhatsApp funciona. / Nolascorent test message: the WhatsApp connection works. : Texto a enviar}
                            {--template= : Nombre de una plantilla aprobada para enviarla en lugar del texto}
                            {--param=* : Valor de cada variable de la plantilla, en orden}';

    protected $description = 'Send a test WhatsApp message through Kapso to check the configuration';

    public function handle(WhatsAppService $whatsApp): int
    {
        if (! $whatsApp->isEnabled()) {
            $this->error('Kapso no está configurado: define KAPSO_API_KEY y KAPSO_PHONE_NUMBER_ID en el archivo .env.');

            return self::FAILURE;
        }

        $to = $whatsApp->normalizePhone($this->argument('phone'));

        if ($to === null) {
            $this->error('El número no es válido. Escríbelo con código de país, por ejemplo +15045559876.');

            return self::FAILURE;
        }

        $template = $this->option('template');
        $sent = filled($template)
            ? $whatsApp->sendTemplate($to, (string) $template, array_map('strval', (array) $this->option('param')))
            : $whatsApp->sendText($to, (string) $this->option('message'));

        if (! $sent) {
            $this->error("Kapso rechazó el mensaje para {$to}. Revisa storage/logs/laravel.log para ver el motivo.");
            $this->line('WhatsApp solo entrega texto libre si ese número te escribió en las últimas 24 horas; fuera de ese plazo se necesita una plantilla aprobada.');

            return self::FAILURE;
        }

        $this->info("Mensaje enviado a {$to}.");

        return self::SUCCESS;
    }
}
