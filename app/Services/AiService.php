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
            'q' => 'geothermal tour operator reno steam vent fumarole nevada',
            'a' => 'Fumarift runs steam briefs, vent-match desks, field stacks, kit routing, transfer logistics, and trip-week support for Reno geothermal travelers.',
        ],
        [
            'q' => 'steam brief fields dates companions',
            'a' => 'Fumarift stores vent windows and the first field hold with the brief.',
        ],
        [
            'q' => 'vent match desk arrival hazard notes',
            'a' => 'Match jobs publish arrival times and hazard notes.',
        ],
        [
            'q' => 'field stack viewing access backup',
            'a' => 'Field jobs store viewing notes and access backups.',
        ],
        [
            'q' => 'reno sparks carson city incline village service area',
            'a' => 'We serve Reno, Northern Nevada, and U.S. geothermal tour corridors.',
        ],
        [
            'q' => 'cost price geothermal estimate',
            'a' => 'Fees depend on days and vent depth. Fumarift quotes after the brief.',
        ],
        [
            'q' => 'whatsapp geothermal status',
            'a' => 'Message Fumarift on WhatsApp or call (775) 555-3501 for tour status.',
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
            'blog' => "Write a concise blog post outline and intro for a geothermal tour operator about: {$prompt}",
            'description' => "Write a compelling service description for a geothermal tour operator: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a geothermal tour operator ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this geothermal tour operator operations issue with clear steps: {$prompt}",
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

        return 'Thanks for reaching Fumarift Geothermal Circuits. We run Reno geothermal circuits and vent matches. Ask about planning - or call (775) 555-3501.';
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
                        'content' => 'You are the Fumarift Geothermal Circuits assistant for a Reno, NV geothermal tour operator. Be concise about vents, field days, and kit. Never invent access guarantees, heat forecasts, or unsafe geothermal advice.',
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
                            ['text' => "You are the Fumarift Geothermal Circuits assistant for a Reno, NV geothermal tour operator. Be concise about vents, field days, and kit. Never invent access guarantees, heat forecasts, or unsafe geothermal advice.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
