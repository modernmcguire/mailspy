<?php

use Illuminate\Events\CallQueuedListener;
use Illuminate\Queue\CallQueuedClosure;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use ModernMcGuire\MailSpy\Listeners\LogSentEmailListener;

beforeEach(function () {
    config()->set('mail.default', 'array');

    Queue::fake();
});

it('queues its logging work on the default queue when none is configured', function () {
    Mail::raw('Hello', fn ($message) => $message->to('someone@example.com')->subject('Queue test'));

    Queue::assertPushed(
        CallQueuedClosure::class,
        fn (CallQueuedClosure $job, $queue) => $queue === null && $job->connection === null
    );

    Queue::assertPushed(
        CallQueuedListener::class,
        fn (CallQueuedListener $job, $queue) => $job->class === LogSentEmailListener::class && $queue === null
    );

    expect((new LogSentEmailListener)->viaConnection())->toBeNull();
});

it('queues its logging work on the configured queue and connection', function () {
    config()->set('mailspy.queue', 'secondary');
    config()->set('mailspy.queue_connection', 'redis');

    Mail::raw('Hello', fn ($message) => $message->to('someone@example.com')->subject('Queue test'));

    Queue::assertPushedOn(
        'secondary',
        CallQueuedClosure::class,
        fn (CallQueuedClosure $job) => $job->connection === 'redis'
    );

    Queue::assertPushedOn(
        'secondary',
        CallQueuedListener::class,
        fn (CallQueuedListener $job) => $job->class === LogSentEmailListener::class
    );

    expect((new LogSentEmailListener)->viaConnection())->toBe('redis');
});
