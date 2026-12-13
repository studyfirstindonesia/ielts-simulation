<?php

use App\Models\Attempt;
use App\Models\Question;
use App\Models\TestVersion;
use App\Models\User;
use App\Services\Exam\AttemptService;
use App\Services\Exam\ScoringService;
use Illuminate\Contracts\Console\Kernel;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

require dirname(__DIR__, 2).'/vendor/autoload.php';
$app = require dirname(__DIR__, 2).'/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

if (config('app.env') !== 'testing'
    || config('database.default') !== 'pgsql'
    || config('database.connections.pgsql.database') !== 'ielts-simulation-testing'
    || ! in_array(config('database.connections.pgsql.host'), ['127.0.0.1', 'localhost', '::1'], true)) {
    throw new RuntimeException('Concurrency worker requires the local testing database.');
}

[$script, $operation, $recordId, $extraId, $answer, $gate] = $argv;
$record = match ($operation) {
    'start', 'unpublish' => TestVersion::findOrFail($recordId),
    default => Attempt::findOrFail($recordId),
};
fwrite(STDOUT, "ready\n");
$deadline = microtime(true) + 15;
while (! is_file($gate)) {
    if (microtime(true) > $deadline) {
        throw new RuntimeException('Concurrency test barrier timed out.');
    }
    usleep(10000);
}

try {
    $result = match ($operation) {
        'start' => app(AttemptService::class)->startOrResume(User::findOrFail($extraId), $record),
        'answer' => app(AttemptService::class)->storeAnswer($record, Question::findOrFail($extraId), $answer),
        'submit' => app(ScoringService::class)->grade($record),
        'unpublish' => $record->update(['status' => 'draft']),
    };
    fwrite(STDOUT, json_encode(['status' => 200, 'id' => is_bool($result) ? null : $result->id], JSON_THROW_ON_ERROR)."\n");
} catch (HttpExceptionInterface $exception) {
    fwrite(STDOUT, json_encode(['status' => $exception->getStatusCode()], JSON_THROW_ON_ERROR)."\n");
} catch (DomainException $exception) {
    fwrite(STDOUT, json_encode(['status' => 409], JSON_THROW_ON_ERROR)."\n");
}
