<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Ai\Console;

use Illuminate\Console\Command;

/** Lists the HiTechCloud AI Hub — AI Gateway endpoints covered by the SDK. */
final class EndpointsCommand extends Command
{
    /** @var list<array{0: string, 1: string, 2: string, 3: string}> */
    public const ENDPOINTS = [
        ['GET', '/models', 'models->listModels()', ''],
        ['GET', '/models/{model}', 'models->retrieveModel()', ''],
        ['POST', '/chat/completions', 'chat->createChatCompletion()', 'dangerous'],
        ['POST', '/completions', 'chat->createCompletion()', 'dangerous'],
        ['POST', '/messages', 'chat->createMessage()', 'dangerous'],
        ['POST', '/responses', 'responses->createResponse()', 'dangerous'],
        ['GET', '/responses/{response_id}', 'responses->retrieveResponse()', ''],
        ['POST', '/responses/compact', 'responses->compactResponse()', 'dangerous'],
        ['POST', '/embeddings', 'embeddings->createEmbedding()', 'dangerous'],
        ['POST', '/images/generations', 'images->createImage()', 'dangerous'],
        ['POST', '/audio/speech', 'audio->createSpeech()', 'dangerous'],
        ['POST', '/moderations', 'moderations->createModeration()', ''],
        ['POST', '/rerank', 'rerank->rerank()', 'dangerous'],
        ['POST', '/videos', 'videos->createVideo()', 'dangerous'],
        ['GET', '/videos/{task_id}', 'videos->retrieveVideo()', ''],
        ['GET', '/videos/{task_id}/content', 'videos->downloadVideoContent()', ''],
        ['POST', '/videos/{video_id}/remix', 'videos->remixVideo()', 'dangerous'],
        ['POST', '/video/generations', 'videos->createVideoGeneration()', 'dangerous'],
        ['GET', '/video/generations/{task_id}', 'videos->getVideoGeneration()', ''],
        ['POST', '/tasks/{key}', 'tasks->submitTask()', 'dangerous'],
        ['GET', '/tasks/{key}', 'tasks->getTask()', ''],
        ['GET', '/tasks/{key}/artifacts', 'tasks->listTaskArtifacts()', ''],
        ['GET', '/tasks/{key}/artifacts/{artifact_key}/content', 'tasks->getTaskArtifactContent()', ''],
    ];

    /** @var string */
    protected $signature = 'hitechcloud:ai:endpoints';

    /** @var string */
    protected $description = 'List the HiTechCloud AI Hub — AI Gateway API endpoints available through the SDK';

    public function handle(): int
    {
        $this->table(['Method', 'Path', 'SDK call', 'Notes'], self::ENDPOINTS);
        $this->line(\count(self::ENDPOINTS) . ' endpoints. Facade: HiTechCloudAi::client()->...');

        return self::SUCCESS;
    }
}
