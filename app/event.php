<?php
declare(strict_types=1);

/** Valores padrão do evento (podem ser alterados em Admin > Configurações). */
function event_defaults(): array
{
    return [
        'theme' => 'moderno',
        'event_name' => 'Plásticas+ & Dome',
        'tagline' => 'Convidam para um encontro especial',
        // Dados do evento ficam em branco até serem preenchidos no painel;
        // o convite esconde o que estiver vazio.
        'event_date' => '',
        'time_start' => '',
        'time_end' => '',
        'venue_name' => '',
        'address' => '',
        'map_url' => '',
        'dress_code' => '',
        'rsvp_deadline' => '',
        'allow_change' => '1',
        'ask_message' => '1',
        'photos_enabled' => '0',
        'photos_seconds' => '20',
        'review_label' => 'Clínica Plásticas+',
        'review_url' => '',
        'review_label_2' => 'Dome Núcleo Avançado',
        'review_url_2' => '',
        'photos_title' => 'As fotos do evento chegaram!',
        'photos_message' => 'Foi uma alegria ter {voce} com a gente. Antes de ver suas fotos, deixe sua avaliação no Google. Leva menos de um minuto e faz toda a diferença para nós.',
        'whatsapp_photos_message' => "Olá, {primeiro_nome}! ✨\n\nObrigado por estar com a Plásticas+ e o Dome no nosso evento. As fotos já estão disponíveis!\n\n📸 Acesse pelo seu link:\n{link}",
        'whatsapp_message' => "Olá, {primeiro_nome}! ✨\n\nA Clínica Plásticas+ e o Dome Núcleo Avançado têm o prazer de convidar {voce} para um encontro especial.\n\n📅 {data}\n🕐 {horario}\n\nAcesse seu convite e confirme sua presença:\n{link}",
    ];
}

const PT_MONTHS = [1 => 'janeiro', 'fevereiro', 'março', 'abril', 'maio', 'junho', 'julho', 'agosto', 'setembro', 'outubro', 'novembro', 'dezembro'];
const PT_WEEKDAYS = ['Domingo', 'Segunda-feira', 'Terça-feira', 'Quarta-feira', 'Quinta-feira', 'Sexta-feira', 'Sábado'];

function event_has_date(): bool
{
    return (bool)DateTimeImmutable::createFromFormat('!Y-m-d', (string)setting('event_date'));
}

function event_date_obj(): DateTimeImmutable
{
    $d = DateTimeImmutable::createFromFormat('!Y-m-d', (string)setting('event_date'));
    return $d ?: new DateTimeImmutable('today');
}

function event_date_long(): string
{
    if (!event_has_date()) {
        return 'data a confirmar';
    }
    $d = event_date_obj();
    return $d->format('d') . ' de ' . PT_MONTHS[(int)$d->format('n')] . ' de ' . $d->format('Y');
}

function fmt_hour(string $hhmm): string
{
    [$h, $m] = array_pad(explode(':', $hhmm), 2, '00');
    $h = (int)$h;
    return $m === '00' || $m === '' ? "{$h}h" : "{$h}h{$m}";
}

function event_time_range(): string
{
    $start = (string)setting('time_start');
    $end = (string)setting('time_end');
    if ($start === '') {
        return 'horário a confirmar';
    }
    return $end !== '' ? fmt_hour($start) . ' às ' . fmt_hour($end) : fmt_hour($start);
}

/** Ex.: "Sábado, 7 de novembro de 2026" */
function event_date_full(): string
{
    if (!event_has_date()) {
        return 'Data a confirmar';
    }
    $d = event_date_obj();
    return PT_WEEKDAYS[(int)$d->format('w')] . ', ' . (int)$d->format('j') . ' de ' . PT_MONTHS[(int)$d->format('n')] . ' de ' . $d->format('Y');
}

function rsvp_open(): bool
{
    $deadline = (string)setting('rsvp_deadline');
    if ($deadline === '') {
        return true;
    }
    return time() <= strtotime($deadline . ' 23:59:59');
}

function rsvp_deadline_text(): string
{
    $deadline = (string)setting('rsvp_deadline');
    if ($deadline === '' || !($ts = strtotime($deadline))) {
        return '';
    }
    return date('d', $ts) . ' de ' . PT_MONTHS[(int)date('n', $ts)];
}

/** Textos que variam conforme o tratamento do convidado (m, f, p). */
function headline_parts(string $treatment): array
{
    switch ($treatment) {
        case 'f':
            return ['Você é nossa', 'convidada', 'Você vem?'];
        case 'p':
            return ['Vocês são nossos', 'convidados', 'Vocês vêm?'];
        default:
            return ['Você é nosso', 'convidado', 'Você vem?'];
    }
}

function google_calendar_link(): string
{
    if (!event_has_date()) {
        return '';
    }
    $d = event_date_obj();
    $tz = new DateTimeZone((string)config('timezone', 'America/Sao_Paulo'));
    $utc = new DateTimeZone('UTC');
    $start = (new DateTime($d->format('Y-m-d') . ' ' . (setting('time_start') ?: '00:00'), $tz))->setTimezone($utc);
    $end = (new DateTime($d->format('Y-m-d') . ' ' . (setting('time_end') ?: setting('time_start') ?: '00:00'), $tz))->setTimezone($utc);
    return 'https://calendar.google.com/calendar/render?' . http_build_query([
        'action' => 'TEMPLATE',
        'text' => setting('event_name'),
        'dates' => $start->format('Ymd\THis\Z') . '/' . $end->format('Ymd\THis\Z'),
        'location' => setting('address'),
        'details' => setting('tagline'),
    ]);
}
