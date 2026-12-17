"""Synthesize royalty-free background music and sound effects for the lesson video.

Usage: python make_audio.py <output_dir>
"""
import sys
import wave
import numpy as np

SR = 44100
rng = np.random.default_rng(7)
OUT = sys.argv[1]


def write(name, x):
    x = np.asarray(x, dtype=np.float64)
    if x.ndim == 1:
        x = np.stack([x, x], axis=1)
    peak = np.max(np.abs(x)) or 1.0
    x = x / peak * 0.89
    data = (x * 32767).astype(np.int16)
    with wave.open(f"{OUT}/{name}.wav", "wb") as w:
        w.setnchannels(2)
        w.setsampwidth(2)
        w.setframerate(SR)
        w.writeframes(data.tobytes())


def t_of(sec):
    return np.arange(int(sec * SR)) / SR


def lowpass(x, cutoff):
    """One-pole lowpass; cutoff may be scalar or per-sample array."""
    cutoff = np.broadcast_to(np.asarray(cutoff, dtype=np.float64), x.shape)
    a = np.exp(-2 * np.pi * cutoff / SR)
    y = np.empty_like(x)
    prev = 0.0
    for i in range(len(x)):
        prev = (1 - a[i]) * x[i] + a[i] * prev
        y[i] = prev
    return y


def fast_lowpass(x, cutoff):
    # vectorised fixed-cutoff one-pole via scipy-free IIR using cumulative trick
    a = np.exp(-2 * np.pi * cutoff / SR)
    # run in blocks for speed using python loop on smaller arrays is ok for music
    y = np.empty_like(x)
    prev = 0.0
    b = 1 - a
    for i, v in enumerate(x):
        prev = b * v + a * prev
        y[i] = prev
    return y


def midi(n):
    return 440.0 * 2 ** ((n - 69) / 12)


# ---------------------------------------------------------------- music
def make_music(total_sec=142.0):
    bpm = 84
    beat = 60 / bpm
    bar = beat * 4
    n = int(total_sec * SR)
    L = np.zeros(n)
    R = np.zeros(n)
    # D minor: Dm - Bb - F - C   (warm, hopeful, slightly eastern colour)
    chords = [
        [50, 57, 62, 65, 69],  # Dm
        [46, 53, 58, 62, 65],  # Bb
        [53, 57, 60, 65, 69],  # F
        [48, 55, 60, 64, 67],  # C
    ]
    bass = [38, 34, 41, 36]
    # arpeggio patterns (8th notes) drawn from chord tones up an octave
    nbars = int(total_sec / bar) + 1

    def add(buf, start, sig):
        s = int(start * SR)
        if s >= n:
            return
        e = min(n, s + len(sig))
        buf[s:e] += sig[: e - s]

    for b in range(nbars):
        ch = chords[b % 4]
        t0 = b * bar
        # pad: detuned sines + 2nd harmonic, slow swell
        tt = t_of(bar + 1.2)
        env = np.minimum(1, tt / 0.9) * np.minimum(1, np.maximum(0, (bar + 1.2 - tt) / 1.2))
        padL = np.zeros_like(tt)
        padR = np.zeros_like(tt)
        for k, m in enumerate(ch):
            f = midi(m)
            padL += np.sin(2 * np.pi * f * 0.998 * tt + k) + 0.25 * np.sin(2 * np.pi * 2 * f * tt)
            padR += np.sin(2 * np.pi * f * 1.002 * tt + 2 * k) + 0.25 * np.sin(2 * np.pi * 2 * f * 1.001 * tt)
        add(L, t0, padL * env * 0.06)
        add(R, t0, padR * env * 0.06)
        # bass
        tb = t_of(bar)
        fb = midi(bass[b % 4])
        benv = np.exp(-tb * 0.9) * np.minimum(1, tb / 0.02)
        bsig = (np.sin(2 * np.pi * fb * tb) + 0.3 * np.sin(4 * np.pi * fb * tb)) * benv * 0.22
        add(L, t0, bsig)
        add(R, t0, bsig)
        # plucked arpeggio (skip first 2 bars for a soft start)
        if b >= 2:
            order = [0, 2, 3, 4, 3, 2, 4, 3] if b % 2 == 0 else [1, 3, 4, 3, 2, 4, 3, 2]
            for i, idx in enumerate(order):
                f = midi(ch[idx] + 12)
                tp = t_of(1.1)
                penv = np.exp(-tp * 5.5) * np.minimum(1, tp / 0.004)
                sig = (np.sin(2 * np.pi * f * tp) + 0.35 * np.sin(4 * np.pi * f * tp) + 0.12 * np.sin(6 * np.pi * f * tp)) * penv
                pan = 0.5 + 0.35 * np.sin(i)
                vel = 0.10 if i % 2 == 0 else 0.075
                add(L, t0 + i * beat / 2, sig * vel * (1 - pan) * 2)
                add(R, t0 + i * beat / 2, sig * vel * pan * 2)
        # soft frame-drum percussion from bar 4
        if b >= 4:
            for i in range(4):
                tt2 = t_of(0.35)
                if i in (0, 2):
                    f = 95 * np.exp(-tt2 * 6) + 55
                    ph = 2 * np.pi * np.cumsum(f) / SR
                    d = np.sin(ph) * np.exp(-tt2 * 9) * 0.28
                else:
                    nz = rng.standard_normal(len(tt2))
                    nz = nz - fast_lowpass(nz, 2500)
                    d = nz * np.exp(-tt2 * 38) * 0.06
                add(L, t0 + i * beat, d)
                add(R, t0 + i * beat, d)
                # ghost tek on off-beats
                tt3 = t_of(0.12)
                nz = rng.standard_normal(len(tt3))
                g = nz * np.exp(-tt3 * 60) * 0.018
                add(L, t0 + i * beat + beat / 2, g * 1.3)
                add(R, t0 + i * beat + beat / 2, g * 0.7)

    # overall fade in/out
    tt = t_of(total_sec)
    fade = np.minimum(1, tt / 2.5) * np.minimum(1, (total_sec - tt) / 4)
    L = fast_lowpass(L * fade, 7000)
    R = fast_lowpass(R * fade, 7000)
    write("music", np.stack([L, R], axis=1))


# ---------------------------------------------------------------- SFX
def whoosh(dur=0.7):
    tt = t_of(dur)
    nz = rng.standard_normal(len(tt))
    env = np.sin(np.pi * np.clip(tt / dur, 0, 1)) ** 2
    cutoff = 300 + 4500 * np.sin(np.pi * np.clip(tt / dur, 0, 1)) ** 1.5
    x = lowpass(nz, cutoff) * env
    return x


def pop():
    tt = t_of(0.16)
    f = 900 * np.exp(-tt * 30) + 220
    ph = 2 * np.pi * np.cumsum(f) / SR
    return np.sin(ph) * np.exp(-tt * 28) * np.minimum(1, tt / 0.002)


def ding(base=1318.5, dur=1.6):
    tt = t_of(dur)
    x = np.zeros_like(tt)
    for ratio, amp, dec in [(1, 1, 3.0), (2.0, 0.5, 4.5), (2.76, 0.3, 6), (5.4, 0.15, 9)]:
        x += amp * np.sin(2 * np.pi * base * ratio * tt) * np.exp(-tt * dec)
    return x * np.minimum(1, tt / 0.003)


def chime():
    out = np.zeros(int(1.9 * SR))
    for i, m in enumerate([84, 88, 91, 96]):
        d = ding(midi(m), 1.4) * (0.8 - i * 0.1)
        s = int(i * 0.09 * SR)
        out[s : s + len(d)] += d[: len(out) - s]
    return out


def sparkle():
    out = np.zeros(int(1.3 * SR))
    for i in range(14):
        f = rng.uniform(2500, 6000)
        tt = t_of(0.25)
        d = np.sin(2 * np.pi * f * tt) * np.exp(-tt * 22) * rng.uniform(0.3, 1)
        s = int(rng.uniform(0, 0.9) * SR)
        out[s : s + len(d)] += d[: len(out) - s]
    return out


def click():
    tt = t_of(0.05)
    nz = rng.standard_normal(len(tt))
    return (0.6 * nz * np.exp(-tt * 300) + np.sin(2 * np.pi * 2000 * tt) * np.exp(-tt * 120))


def typing():
    out = np.zeros(int(1.4 * SR))
    tpos = 0.0
    while tpos < 1.3:
        tt = t_of(0.04)
        nz = rng.standard_normal(len(tt))
        nz = nz - fast_lowpass(nz, 1500)
        d = nz * np.exp(-tt * 180) * rng.uniform(0.5, 1)
        s = int(tpos * SR)
        out[s : s + len(d)] += d[: len(out) - s]
        tpos += rng.uniform(0.07, 0.15)
    return out


def rise_boom():
    dur = 2.2
    tt = t_of(dur)
    nz = rng.standard_normal(len(tt))
    rise_end = 1.3
    env = np.where(tt < rise_end, (tt / rise_end) ** 2, 0)
    cutoff = 200 + 6000 * np.clip(tt / rise_end, 0, 1) ** 2
    r = lowpass(nz, cutoff) * env * 0.6
    tb = np.clip(tt - rise_end, 0, None)
    f = 110 * np.exp(-tb * 5) + 45
    ph = 2 * np.pi * np.cumsum(f) / SR
    boom = np.where(tt >= rise_end, np.sin(ph) * np.exp(-tb * 3.2), 0)
    return r + boom * 1.2 + np.where(tt >= rise_end, sparkle_tail(tt, rise_end), 0)


def sparkle_tail(tt, start):
    x = np.zeros_like(tt)
    for i in range(10):
        f = rng.uniform(3000, 7000)
        s = start + rng.uniform(0, 0.6)
        d = np.clip(tt - s, 0, None)
        x += np.where(tt >= s, np.sin(2 * np.pi * f * d) * np.exp(-d * 18), 0) * 0.15
    return x


def success():
    out = np.zeros(int(1.2 * SR))
    for i, m in enumerate([79, 84]):
        d = ding(midi(m), 1.0)
        s = int(i * 0.12 * SR)
        out[s : s + len(d)] += d[: len(out) - s]
    return out


if __name__ == "__main__":
    write("sfx_whoosh", whoosh())
    write("sfx_pop", pop())
    write("sfx_ding", ding())
    write("sfx_chime", chime())
    write("sfx_sparkle", sparkle())
    write("sfx_click", click())
    write("sfx_typing", typing())
    write("sfx_rise", rise_boom())
    write("sfx_success", success())
    make_music()
    print("done")
