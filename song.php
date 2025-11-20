<?php
    $title = "Indigo (With You)";
    $artist = "Maki";
    $releaseDate = "September " . true . "9" . "," . false . " 2025"; // type juggling and operators

    // store nouns, verbs, and adjectives in arrays
    $nouns = ["indigo", "midnight", "talks", "dates", "reason", "friends", "mind","love", "heart", "eyes", "feelin'", "song"];
    $verbs = ["go", "doin'", "staying", "falling", "want", "deny", "look", "need", "trade", "feel", "tell", "know", "stay"];
    $adjectives = ["scared", "sober", "late", "delusional", "like", "broken", "crazy", "lame", "shy"];

    $noVerses = 2;
    $noChorus = 2;

    // store line in arrays per part
    $intro = [
        "With you, $nouns[0], $nouns[0]",
        "Anywhere you $verbs[0], I $verbs[0]",
        "With you, $nouns[0], $nouns[0]",
        "Anywhere"
    ];

    $verse_one = [
        "I'm $adjectives[0] of $nouns[1] $nouns[2] and $adjectives[1] $nouns[3]",
        "You're here with me now and it's getting $adjectives[2] again",
        "And for some $nouns[4], I don't $nouns[6]",
        "I don't wanna be $adjectives[3]",
        "I don't $adjectives[4] myself, I don't have a lot of $nouns[5]",
        "Oh, what are you $verbs[1] here?"
    ];

    $pre_chorus = [
        "In my, in $nouns[6] every day",
        "I should $verbs[0], but why am I $verbs[2]?",
        "Am I, am I $verbs[3] in $nouns[7] again?",
        "I don't $verbs[11] where we're going",
        "Don't $verbs[4] my $nouns[8] to get $adjectives[5] again but"
    ];

    $chorus = [
        "I can't $verbs[5], I $verbs[11] you $verbs[11] (My $nouns[8] is going $adjectives[6])",
        "Is it just your $nouns[9] or (There's something 'bout the way you $verbs[6] at me)",
        "I don't $verbs[7] an answer, but I $verbs[4] you to $verbs[11] that",
        "I'd $verbs[8] every moment, just to be with you",
        "In this, in this, in this $nouns[0]"
    ];

    $post_chorus = [
        "With you, $nouns[0], $nouns[0]",
        "Anywhere you $verbs[0], I $verbs[0]",
        "With you, $nouns[0], $nouns[0]",
        "Anywhere you $verbs[0], I $verbs[0]"
    ];

    $verse_two = [
        "I get the $nouns[10] you might $verbs[9] the same",
        "Wrote a $nouns[11] again and it's kinda $adjectives[7]",
        "'Cause I'm too $adjectives[8] to $verbs[10] you, mm",
        "I don't $verbs[11], I don't $verbs[11], I don't $verbs[11], I don't $verbs[11]",
        "Do I $verbs[4] us to be more than $nouns[5] or let's just $verbs[12] here?"
    ];


    // function to display part line by line.
    function displayPart($part) {
        foreach ($part as $line) {
            echo "$line <br>";
        }
    }
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Lyric Remix</title>

    <style>
        body {
            font-family: "Helvetica", sans-serif;
            text-align: center;
            background-color: #330099;
            color: white;
        }

    </style>
</head>
<body>
    <!-- Display Song Title, Artist, and lyrics -->
    <h1><?= $title?></h1>
    <h2><?= $artist?></h2>
    <h4>Released on: <?= $releaseDate?></h4>
    <p><?= displayPart($intro)?></p>
    <p><?= displayPart($verse_one)?></p>
    <p><?= displayPart($pre_chorus)?></p>
    <p><?= displayPart($chorus)?></p>
    <p><?= displayPart($post_chorus)?></p>
    <p><?= displayPart($verse_two)?></p>
    <p><?= displayPart($pre_chorus)?></p>
    <p><?= displayPart($chorus)?></p>
    <p><?= displayPart($post_chorus)?></p>

    <p>Verses: <?= $noVerses?></p>
    <p>Chorus Repeats: <?= $noChorus?></p>
</body>
</html>