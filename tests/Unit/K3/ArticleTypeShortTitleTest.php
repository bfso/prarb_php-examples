<?php

declare(strict_types=1);

namespace K3;

include('app/K3/ArticleTypeShortTitle.php');

use App\K3\ArticleTypeShortTitle;
use PHPUnit\Framework\TestCase;

final class ArticleTypeShortTitleTest extends TestCase
{
    /**
     * @test
     */
    public function generates_short_title_with_umlauts_and_special_characters()
    {
        $existingShortTitles = [];

        $this->assertEquals(
            'LMB-CFURD001',
            ArticleTypeShortTitle::extractShortTitle(
                "C# für Dummys",
                "LMB",
                $existingShortTitles
            )
        );
    }

    /**
     * @test
     */
    public function ensures_incrementing_number_when_title_exists()
    {
        $existingShortTitles = ['LMO-ONLMA001'];

        $this->assertEquals(
            'LMO-ONLMA002',
            ArticleTypeShortTitle::extractShortTitle(
                "Online Manuskripte",
                "LMO",
                $existingShortTitles
            )
        );
    }

    /**
     * @test
     */
    public function handles_single_word_titles()
    {
        $existingShortTitles = [];

        // Title has only one word -> take up to 5 characters
        $this->assertEquals(
            'ART-HELLO001',
            ArticleTypeShortTitle::extractShortTitle(
                "Hello",
                "ART",
                $existingShortTitles
            )
        );
    }

    /**
     * @test
     */
    public function handles_short_words_and_fills_from_next_word()
    {
        $existingShortTitles = [];

        // First word "Go" is too short (needs 3 chars), should pull from "Lang"
        $this->assertEquals(
            'TST-GOLAN001',
            ArticleTypeShortTitle::extractShortTitle(
                "Go Lang",
                "TST",
                $existingShortTitles
            )
        );
    }

    /**
     * @test
     */
    public function removes_non_letters_and_converts_umlauts()
    {
        $existingShortTitles = [];

        // "Ärger Ökonom Übung ßchnell" should normalize
        // Ä→A, Ö→O, Ü→U, ß→S
        // First 3 chars from "ARGER" = ARG
        // Next 2 chars from "OKONOM" = OK
        $this->assertEquals(
            'AAA-ARGOK001',
            ArticleTypeShortTitle::extractShortTitle(
                "Ärger Ökonom Übung ßchnell",
                "AAA",
                $existingShortTitles
            )
        );
    }

    /**
     * @test
     */
    public function continues_numbering_for_multiple_existing_entries()
    {
        $existingShortTitles = [
            'XYZ-HELLO001',
            'XYZ-HELLO002',
            'XYZ-HELLO003',
        ];

        $this->assertEquals(
            'XYZ-HELLO004',
            ArticleTypeShortTitle::extractShortTitle(
                "Hello",
                "XYZ",
                $existingShortTitles
            )
        );
    }

    /**
     * @test
     */
    public function fills_missing_chars_from_second_word_then_third()
    {
        $existingShortTitles = [];

        // Needs 3 chars from first word "A" (only 1 char available)
        // Fill with "B" (second word), still short -> take "C" (third word)
        // Segment should be "ABC" + 2 chars from second word = "DE"
        $this->assertEquals(
            'FIL-ABCDE001',
            ArticleTypeShortTitle::extractShortTitle(
                "A B CDE",
                "FIL",
                $existingShortTitles
            )
        );
    }

    /**
     * @test
     */
    public function fills_missing_chars_from_previous_word_if_next_not_enough()
    {
        $existingShortTitles = [];

        // First word "XY" (only 2 chars, needs 3) -> take one char from second word "Z"
        // Second word requires 2 chars but only has 1 left -> pull extra from previous word
        $this->assertEquals(
            'REV-XYZXY001',
            ArticleTypeShortTitle::extractShortTitle(
                "XY Z",
                "REV",
                $existingShortTitles
            )
        );
    }

    /**
     * @test
     */
    public function fills_from_next_then_wraps_to_previous_when_exhausted()
    {
        $existingShortTitles = [];

        // "X Y":
        // - First segment (3): X (from first) + Y (next) + X (wrap to previous) = XYX
        // - Second segment (2): Y (from second) + X (wrap to previous) = YX
        // -> Title segment: XYX + YX = XYXYX
        $this->assertEquals(
            'EXH-XYXYX001',
            ArticleTypeShortTitle::extractShortTitle(
                "X Y",
                "EXH",
                $existingShortTitles
            )
        );
    }
}
