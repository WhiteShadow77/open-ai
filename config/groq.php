<?php

return [
    'api-key' => env('GROQ_API_KEY', null),
    'model' => env('GROQ_MODEL', 'openai/gpt-oss-safeguard-20b'),
];