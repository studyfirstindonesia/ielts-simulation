<?php

namespace Database\Seeders;

use App\Models\Passage;
use App\Models\TestVersion;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReadingMiniTestSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            if (TestVersion::query()->where('title', 'Demo Mini Reading: The Community Garden')->exists()) {
                return;
            }

            $test = TestVersion::create([
                'title' => 'Demo Mini Reading: The Community Garden',
                'kind' => 'mini', 'access' => 'free', 'status' => 'draft',
            ]);
            $section = $test->sections()->create(['skill' => 'reading', 'order_no' => 1, 'duration_min' => 20]);
            $passage = Passage::create([
                'title' => 'The Community Garden',
                'content' => 'In 2019, residents of Brook Lane turned an unused car park into a community garden. '
                    .'The council supplied tools, while volunteers brought seeds. Every Saturday morning, '
                    .'neighbours meet to grow vegetables and share gardening skills. Rainwater collected in '
                    .'large tanks supplies most of the water. The garden also has a quiet corner for reading. '
                    .'Any resident can join, and membership is free.',
                'source' => 'Original demonstration text for this application.',
            ]);
            $group = $section->questionGroups()->create([
                'passage_id' => $passage->id,
                'instruction' => 'Read the passage and choose ONE correct answer for each question.',
                'order_no' => 1,
            ]);

            foreach ([
                ['What was the site used for before the garden?', ['A' => 'A library', 'B' => 'A car park', 'C' => 'A school'], 'B'],
                ['When do the neighbours meet?', ['A' => 'Saturday morning', 'B' => 'Friday evening', 'C' => 'Every day'], 'A'],
                ['Where does most of the water come from?', ['A' => 'A river', 'B' => 'A well', 'C' => 'Collected rainwater'], 'C'],
            ] as $index => [$body, $options, $answer]) {
                $group->questions()->create([
                    'type' => 'mcq', 'body' => $body,
                    'options' => collect($options)->map(fn (string $text, string $key): array => ['key' => $key, 'text' => $text])->values()->all(),
                    'answer_key' => ['answers' => [$answer]],
                    'explanation' => 'The answer is stated directly in the passage.',
                    'order_no' => $index + 1,
                ]);
            }

            $test->update(['status' => 'published']);
        });
    }
}
