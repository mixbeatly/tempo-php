# mixbeatly/tempo

Musical timing helpers for PHP 8: beat and note lengths at any BPM, tap-tempo estimation, and the speed-to-pitch math behind slowed and sped-up edits. No dependencies.

Useful when a PHP app needs to show tempo-related numbers, for example a delay-time chart on a music blog, a practice log that stores BPM, or a form that turns tap timestamps into a tempo.

It is a companion to [Mixbeatly](https://mixbeatly.com/), a set of free music and audio tools that run in the browser.

## Install

```sh
composer require mixbeatly/tempo
```

## Usage

```php
use Mixbeatly\Tempo\Tempo;

Tempo::beatMs(120);                          // 500.0
Tempo::noteMs(120, Tempo::EIGHTH);           // 250.0
Tempo::noteMs(120, Tempo::EIGHTH, true);     // 375.0  (dotted eighth)
Tempo::noteMs(90, Tempo::QUARTER, false, true); // 444.4 (quarter-note triplet)

Tempo::fromTaps([0, 500, 1000]);             // 120.0  (tap times in ms)

Tempo::speedToSemitones(0.85);               // -2.81  (a typical "slowed" edit)
Tempo::semitonesToSpeed(1);                  // 1.0595
Tempo::bpmAtSpeed(120, 0.85);                // 102.0
```

## Delay times at 90 BPM

| Note | Straight | Dotted | Triplet |
| --- | --- | --- | --- |
| Quarter | 667 ms | 1000 ms | 444 ms |
| Eighth | 333 ms | 500 ms | 222 ms |
| Sixteenth | 167 ms | 250 ms | 111 ms |

## Related browser tools

If you want to hear the result rather than calculate it:

- [Metronome](https://mixbeatly.com/metronome/): practise at any BPM
- [Tap tempo](https://mixbeatly.com/tap-tempo/): find the tempo of a song by tapping
- [Slowed + reverb](https://mixbeatly.com/slowed-reverb/) and [nightcore](https://mixbeatly.com/nightcore/): speed changes that move the pitch
- [Tempo changer](https://mixbeatly.com/tempo-changer/): speed changes that keep the key

A Go version of the same helpers is available at [github.com/mixbeatly/tempo](https://github.com/mixbeatly/tempo).

## License

MIT. See [LICENSE](LICENSE).
