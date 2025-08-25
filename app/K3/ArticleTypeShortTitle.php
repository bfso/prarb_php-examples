<?php

namespace App\K3;

use App\Exceptions\NotAnArrayException;
use App\Exceptions\NotANumberException;

/**
 * Class SumOfAnArrayWithExceptions
 *
 * @package App\K3
 */

        /**
         * Input Fields
         * ------------
         * - articleType: A string of exactly 3 characters.
         * - title: A string that may contain one or more words.
         * - existingShortTitles
         *
         * Processing Steps
         * ----------------
         * 1. Normalize title:
         *    - Convert to uppercase.
         *    - Convert German umlauts and special characters:
         *      Ä → A, Ö → O, Ü → U, ß → S
         *    - Remove all characters except letters A–Z (no digits, punctuation or symbols).
         *    - Split the cleaned title into words.
         *
         * 2. Generate the title segment:
         *    - If the title has 1 word: take up to the first 5 characters.
         *    - If the title has 2 or more words: take up to 3 characters from the first word
         *      and 2 characters from the second.
         *    - If a word has fewer characters than required, fill in the missing characters
         *      from the next or previous word in order. If the next word also lacks characters,
         *      continue to the next until the required total is reached or all words are exhausted.
         *
         * 3. Ensure uniqueness:
         *    - Append a three-digit incrementing number (e.g., 001, 002, etc.).
         *    - If the generated string already exists in a given list of existing strings,
         *      increment the number until a unique string is found.
         *
         * 4. Construct the string:
         *    - Format: ARTICLE_TYPE-TITLE_SEGMENTNUMBER
         *
         * Example
         * -------
         * Input:
         *   article_type = "LMB"
         *   title        = "C# für Dummys"
         *
         * Output:
         *   LMB-CFURD001
         */


class ArticleTypeShortTitle
{
    public static function extractShortTitle(string $title, string $articleType, array $existingShortTitles): string
    {

    }
}
