<?php
function contains_banned_words($text) {
    $words = file('../data/banned_words.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($words as $word) {
        if ($word[0] === '#') continue;
        if (stripos($text, $word) !== false) {
            return true;
        }
    }
    return false;
}
?>