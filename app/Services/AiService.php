<?php

namespace App\Services;

use App\Models\ChatLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiService
{
    /** @var array<int, array{q: string, a: string}> */
    protected array $faq = [
        [
            'q' => 'space tourism broker houston suborbital orbital provider flight',
            'a' => 'Zenithwake runs zenith briefs, provider-match desks, flight stacks, kit routing, transfer logistics, and flight-week support for Houston space clients.',
        ],
        [
            'q' => 'zenith brief mission class dates companions',
            'a' => 'Zenithwake stores provider windows and the first training hold with the brief.',
        ],
        [
            'q' => 'provider match desk medical deposit notes',
            'a' => 'Match jobs publish deposit times and medical notes.',
        ],
        [
            'q' => 'flight stack schedule quieter backup',
            'a' => 'Flight jobs store schedule notes and quieter backups.',
        ],
        [
            'q' => 'houston sugar land the woodlands katy service area',
            'a' => 'We serve Houston, Greater Houston, and U.S. space tourism corridors.',
        ],
        [
            'q' => 'cost price space tourism estimate',
            'a' => 'Fees depend on program days and provider depth. Zenithwake quotes after the brief.',
        ],
        [
            'q' => 'whatsapp space tourism status',
            'a' => 'Message Zenithwake on WhatsApp or call (713) 555-3204 for flight status.',
        ],
    ];

    public function chat(string $message, ?string $sessionId = null): array
    {
        $reply = null;
        $source = 'demo';

        if ($key = config('services.openai.key')) {
            try {
                $reply = $this->callOpenAi($message, $key);
                $source = 'openai';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply && ($gemini = config('services.gemini.key'))) {
            try {
                $reply = $this->callGemini($message, $gemini);
                $source = 'gemini';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply) {
            $reply = $this->demoReply($message);
            $source = 'demo';
        }

        ChatLog::query()->create([
            'session_id' => $sessionId,
            'message' => $message,
            'reply' => $reply,
            'source' => $source,
        ]);

        return ['reply' => $reply, 'source' => $source];
    }

    public function generate(string $type, string $prompt): string
    {
        $message = match ($type) {
            'blog' => "Write a concise blog post outline and intro for a space tourism broker about: {$prompt}",
            'description' => "Write a compelling service description for a space tourism broker: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a space tourism broker ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this space tourism broker operations issue with clear steps: {$prompt}",
            default => $prompt,
        };

        $result = $this->chat($message);

        return $result['reply'];
    }

    protected function demoReply(string $message): string
    {
        $hay = Str::lower($message);
        $best = null;
        $bestScore = 0;

        foreach ($this->faq as $item) {
            $score = 0;
            foreach (explode(' ', $item['q']) as $word) {
                if ($word !== '' && str_contains($hay, $word)) {
                    $score++;
                }
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $item['a'];
            }
        }

        if ($best && $bestScore > 0) {
            return $best;
        }

        return 'Thanks for reaching Zenithwake Space Broker. We run Houston space tourism briefs and provider matches. Ask about planning - or call (713) 555-3204.';
    }

    protected function callOpenAi(string $message, string $key): string
    {
        $response = Http::withToken($key)
            ->timeout(30)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => config('services.openai.model', 'gpt-4o-mini'),
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are the Zenithwake Space Broker assistant for a Houston, TX space tourism broker. Be concise about providers, training, and flights. Never invent launch availability, medical clearances, or unsafe flight advice.',
                    ],
                    ['role' => 'user', 'content' => $message],
                ],
                'temperature' => 0.4,
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'choices.0.message.content', 'Unable to generate a response.');
    }

    protected function callGemini(string $message, string $key): string
    {
        $model = config('services.gemini.model', 'gemini-1.5-flash');
        $response = Http::timeout(30)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => "You are the Zenithwake Space Broker assistant for a Houston, TX space tourism broker. Be concise about providers, training, and flights. Never invent launch availability, medical clearances, or unsafe flight advice.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
