<?php

namespace App\Services;

use App\Models\Question;
use App\Models\TestVersion;

class TestPublishValidator
{
    /**
     * @return string[]
     */
    public function problems(TestVersion $test): array
    {
        $sections = $test->exists
            ? $test->sections()->with('questionGroups.passage', 'questionGroups.questions')->get()
            : collect();

        if ($sections->isEmpty()) {
            return ['Tes belum punya section.'];
        }

        $problems = [];

        foreach ($sections as $section) {
            $sectionLabel = "Section urutan {$section->order_no} ({$section->skill})";

            if ((int) $section->duration_min < 1) {
                $problems[] = "$sectionLabel: durasi belum diisi.";
            }

            if ($section->questionGroups->isEmpty()) {
                $problems[] = "$sectionLabel: belum punya grup soal.";

                continue;
            }

            foreach ($section->questionGroups as $group) {
                $groupLabel = "$sectionLabel, grup {$group->order_no}";

                if (! $group->passage || blank($group->passage->content)) {
                    $problems[] = "$groupLabel: passage belum diisi.";
                }

                if ($group->questions->isEmpty()) {
                    $problems[] = "$groupLabel: belum punya soal.";

                    continue;
                }

                foreach ($group->questions as $question) {
                    $problems = array_merge(
                        $problems,
                        $this->questionProblems($question, "$groupLabel, soal {$question->order_no}")
                    );
                }
            }
        }

        return $problems;
    }

    private function questionProblems(Question $question, string $label): array
    {
        if (! in_array($question->type, ['mcq', 'fill'], true)) {
            return ["$label: tipe soal '{$question->type}' belum didukung saat ini."];
        }

        $problems = [];

        if (blank($question->body)) {
            $problems[] = "$label: teks soal kosong.";
        }

        return match ($question->type) {
            'mcq' => array_merge($problems, $this->mcqProblems($question, $label)),
            'fill' => array_merge($problems, $this->fillProblems($question, $label)),
        };
    }

    /**
     * @return string[]
     */
    private function mcqProblems(Question $question, string $label): array
    {
        $problems = [];
        $options = $question->options;

        if (! is_array($options) || count($options) < 2) {
            $problems[] = "$label: minimal 2 pilihan jawaban.";

            return $problems;
        }

        $keys = [];
        foreach ($options as $option) {
            $key = trim((string) data_get($option, 'key', ''));
            $text = trim((string) data_get($option, 'text', ''));

            if ($key === '' || $text === '') {
                $problems[] = "$label: ada pilihan yang huruf atau teksnya kosong.";
            }

            $keys[] = $key;
        }

        if (count($keys) !== count(array_unique(array_map('strtolower', $keys)))) {
            $problems[] = "$label: ada huruf pilihan yang kembar.";
        }

        $answers = data_get($question->answer_key, 'answers');

        if (! is_array($answers) || count($answers) !== 1) {
            $problems[] = "$label: kunci jawaban harus tepat satu.";
        } elseif (! in_array($answers[0], $keys, true)) {
            $problems[] = "$label: kunci jawaban tidak ada di antara pilihan.";
        }

        return $problems;
    }

    /**
     * @return string[]
     */
    private function fillProblems(Question $question, string $label): array
    {
        $answers = data_get($question->answer_key, 'answers');

        if (! is_array($answers) || $answers === []) {
            return ["$label: minimal satu kunci jawaban teks harus diisi."];
        }

        foreach ($answers as $answer) {
            if (! is_scalar($answer) || trim((string) $answer) === '') {
                return ["$label: kunci jawaban teks tidak boleh kosong."];
            }
        }

        return [];
    }
}
