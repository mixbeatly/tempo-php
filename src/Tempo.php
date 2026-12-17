<?php

declare(strict_types=1);

namespace Mixbeatly\Tempo;

use InvalidArgumentException;

/**
 * Musical timing helpers: beat and note lengths at any BPM, tap tempo,
 * and the speed-to-pitch math behind slowed and sped-up edits.
 *
 * Companion library to the free browser music tools at https://mixbeatly.com/
 */
final class Tempo
{
    public const WHOLE = 1.0;
    public const HALF = 0.5;
    public const QUARTER = 0.25;
    public const EIGHTH = 0.125;
    public const SIXTEENTH = 0.0625;

    /**
     * Length of one quarter-note beat in milliseconds.
     */
    public static function beatMs(float $bpm): float
    {
        if ($bpm <= 0) {
            throw new InvalidArgumentException('BPM must be greater than zero.');
        }

        return 60000 / $bpm;
    }

    /**
     * Length of a note value in milliseconds, for example
     * Tempo::noteMs(120, Tempo::EIGHTH) returns 250.0.
     * Use $dotted for a dotted note (1.5x) and $triplet for a triplet (2/3x).
     */
    public static function noteMs(float $bpm, float $note, bool $dotted = false, bool $triplet = false): float
    {
        $ms = self::beatMs($bpm) * $note * 4;
        if ($dotted) {
            $ms *= 1.5;
        }
        if ($triplet) {
            $ms *= 2 / 3;
        }

        return $ms;
    }

    /**
     * Estimate the tempo in BPM from tap timestamps in milliseconds,
     * for example values collected with performance.now() in a browser.
     *
     * @param array<float|int> $tapsMs
     */
    public static function fromTaps(array $tapsMs): float
    {
        $tapsMs = array_values($tapsMs);
        $count = count($tapsMs);
        if ($count < 2) {
            throw new InvalidArgumentException('At least two taps are needed.');
        }
        $span = $tapsMs[$count - 1] - $tapsMs[0];
        if ($span <= 0) {
            throw new InvalidArgumentException('Taps must be in increasing order.');
        }

        return 60000 / ($span / ($count - 1));
    }

    /**
     * Pitch change in semitones caused by playing audio at $speed
     * without time-stretching, for example 0.85 gives about -2.81.
     */
    public static function speedToSemitones(float $speed): float
    {
        if ($speed <= 0) {
            throw new InvalidArgumentException('Speed must be greater than zero.');
        }

        return 12 * log($speed, 2);
    }

    /**
     * Playback speed ratio that shifts the pitch by $semitones.
     */
    public static function semitonesToSpeed(float $semitones): float
    {
        return 2 ** ($semitones / 12);
    }

    /**
     * Tempo of a track after changing its playback speed,
     * for example 120 BPM at 0.85x is 102 BPM.
     */
    public static function bpmAtSpeed(float $bpm, float $speed): float
    {
        return $bpm * $speed;
    }
}
