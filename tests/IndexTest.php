<?php

test('robots.txt serves the default crawl rules', function () {
    $response = kirby()->render('/robots.txt');
    expect($response->code())->toBe(200)
        ->and($response->type())->toBe('text/plain')
        ->and($response->body())->toBe("user-agent: *\ndisallow: /kirby/\ndisallow: /site/\ndisallow: /cdn-cgi/\nallow: /media/\n");
});
