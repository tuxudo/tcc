<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(Tcc_model::class, function (Faker\Generator $faker) {
    $client = $faker->randomElement([
        '/Applications/Safari.app/Contents/MacOS/Safari',
        '/Applications/Google Chrome.app/Contents/MacOS/Google Chrome',
        '/Applications/Microsoft Excel.app/Contents/MacOS/Microsoft Excel',
        '/Applications/Microsoft Word.app/Contents/MacOS/Microsoft Word',
        '/Applications/Slack.app/Contents/MacOS/Slack',
        '/Applications/zoom.us.app/Contents/MacOS/zoom.us',
        'com.apple.Terminal',
        'com.google.Chrome',
        'com.microsoft.Excel',
    ]);
    $service = $faker->randomElement([
        'kTCCServiceCamera',
        'kTCCServiceMicrophone',
        'kTCCServiceScreenCapture',
        'kTCCServiceAccessibility',
        'kTCCServiceSystemPolicyAllFiles',
        'kTCCServiceAppleEvents',
        'kTCCServiceNotifications',
        'kTCCServiceCalendar',
        'kTCCServiceAddressBook',
        'kTCCServicePhotos',
    ]);

    return [
        'dbpath' => FakerDataStore::demoPath('tcc'),
        'service' => $service,
        'client' => $client,
        'client_type' => strpos($client, '/') === 0 ? 0 : 1,
        'auth_value' => $faker->randomElement([0, 0, 2, 2, 2, 3]),
        'allowed' => $faker->randomElement(['0', '1', '1', '1']),
        'prompt_count' => $faker->numberBetween(0, 5),
        'auth_reason' => $faker->randomElement([1, 2, 3, 4, 5]),
        'indirect_object_identifier' => 'UNUSED',
        'last_modified' => $faker->dateTimeBetween('-180 days')->format('U'),
    ];
});
