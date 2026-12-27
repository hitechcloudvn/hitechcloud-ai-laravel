<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Ai\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * Facade for HiTechCloud\Ai\AiClient.
 *
 * @property-read \HiTechCloud\Ai\Resources\ModelsResource $models
 * @property-read \HiTechCloud\Ai\Resources\ChatResource $chat
 * @property-read \HiTechCloud\Ai\Resources\ResponsesResource $responses
 * @property-read \HiTechCloud\Ai\Resources\EmbeddingsResource $embeddings
 * @property-read \HiTechCloud\Ai\Resources\ImagesResource $images
 * @property-read \HiTechCloud\Ai\Resources\AudioResource $audio
 * @property-read \HiTechCloud\Ai\Resources\ModerationsResource $moderations
 * @property-read \HiTechCloud\Ai\Resources\RerankResource $rerank
 * @property-read \HiTechCloud\Ai\Resources\VideosResource $videos
 * @property-read \HiTechCloud\Ai\Resources\TasksResource $tasks
 * @method static mixed request(string $method, string $path, array $options = [])
 *
 * @see \HiTechCloud\Ai\AiClient
 */
final class Ai extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'hitechcloud-ai';
    }

    /** The underlying client, for resource access: Ai::client()->models->... */
    public static function client(): \HiTechCloud\Ai\AiClient
    {
        /** @var \HiTechCloud\Ai\AiClient */
        return static::getFacadeRoot();
    }
}
