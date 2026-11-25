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
            'q' => 'fiberglass blister osmosis gelcoat repair',
            'a' => 'Keelwright moisture-maps and opens wet core before quoting gelcoat work. Call (410) 555-0174 for a yard estimate.',
        ],
        [
            'q' => 'haul out bottom paint travel lift cost',
            'a' => 'Haul slots and bottom packages are quoted after LOA and condition review. We sequence wash, barrier, and antifoul in the ERP.',
        ],
        [
            'q' => 'engine overheat mechanical cooling impeller',
            'a' => 'Overheating is often intake, impeller, or exchanger related. We diagnose before major teardown.',
        ],
        [
            'q' => 'through hull seacock rebed leak',
            'a' => 'Weeping fittings need haul-out, inspection, and proper rebedding — not just a tighter hose clamp.',
        ],
        [
            'q' => 'winterization annapolis chesapeake storage',
            'a' => 'Our winterization package treats fuel, freshwater, and raw-water circuits and tags the boat for spring.',
        ],
        [
            'q' => 'annapolis baltimore eastport service area',
            'a' => 'Keelwright serves Annapolis, Eastport, Baltimore, Edgewater, and nearby Chesapeake docks.',
        ],
        [
            'q' => 'survey prep pre purchase insurance',
            'a' => 'We stage access and complete punch-list fixes so surveyors see an honest, ready boat.',
        ],
        [
            'q' => 'schedule appointment book yard',
            'a' => 'Use the contact form or call (410) 555-0174 with LOA, symptoms, and preferred haul window.',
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
            'blog' => "Write a concise SEO blog post outline and intro for a water damage restoration company about: {$prompt}",
            'description' => "Write a compelling service description for water damage restoration: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a water damage restoration SME ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this water restoration operations issue with clear steps: {$prompt}",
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

        return 'Thanks for reaching Keelwright Marine Repair. We handle hull, fiberglass, and mechanical boat repair across Annapolis and the Chesapeake. Ask about haul-outs or call (410) 555-0174.';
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
                        'content' => 'You are the Keelwright Marine Repair assistant for an Annapolis, MD boat repair yard. Be concise about fiberglass, mechanical, haul-outs, and winterization. Never invent unsafe marine advice.',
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
                            ['text' => "You are the Keelwright Marine Repair assistant for an Annapolis, MD boat repair yard. Be concise about fiberglass, mechanical, haul-outs, and winterization. Never invent unsafe marine advice.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}