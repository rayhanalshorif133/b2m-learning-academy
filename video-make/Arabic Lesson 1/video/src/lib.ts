import { Easing, interpolate, useCurrentFrame, useVideoConfig } from "remotion";
import { loadFont as loadBn } from "@remotion/google-fonts/HindSiliguri";
import { loadFont as loadAr } from "@remotion/google-fonts/Amiri";
import { loadFont as loadEn } from "@remotion/google-fonts/Poppins";

const bn = loadBn("normal", { weights: ["400", "600", "700"] });
const ar = loadAr("normal", { weights: ["400", "700"] });
const en = loadEn("normal", { weights: ["500", "700", "800"] });

export const FONT_BN = `${bn.fontFamily}, sans-serif`;
export const FONT_AR = `${ar.fontFamily}, serif`;
export const FONT_EN = `${en.fontFamily}, ${bn.fontFamily}, sans-serif`;

export const C = {
  navy: "#0b1224",
  navy2: "#14214a",
  blue: "#3b6cf6",
  cyan: "#22c3e6",
  gold: "#f5a623",
  goldSoft: "#ffd27a",
  white: "#ffffff",
  ink: "#0f172a",
  green: "#22c55e",
  rose: "#f472b6",
  card: "rgba(255,255,255,0.08)",
};

export const FPS = 30;
/** Seconds of branded intro before the voice starts. */
export const INTRO_SEC = 3;
export const VOICE_SEC = 129.88;
export const OUTRO_SEC = 5.5;
export const TOTAL_FRAMES = Math.ceil((INTRO_SEC + VOICE_SEC + OUTRO_SEC) * FPS);

/** Voice-timeline seconds (0 = first sample of L2.mp3). Must be used outside any shifting <Sequence>. */
export const useVT = () => {
  const frame = useCurrentFrame();
  const { fps } = useVideoConfig();
  return frame / fps - INTRO_SEC;
};

/** Global frame index for a voice-timeline second. */
export const vf = (sec: number) => Math.round((INTRO_SEC + sec) * FPS);

const clamp = { extrapolateLeft: "clamp", extrapolateRight: "clamp" } as const;

/** 0→1 with a springy overshoot. */
export const pop = (vt: number, at: number, dur = 0.5) =>
  interpolate(vt, [at, at + dur], [0, 1], { ...clamp, easing: Easing.out(Easing.back(1.7)) });

/** 0→1 smooth. */
export const fade = (vt: number, at: number, dur = 0.4) =>
  interpolate(vt, [at, at + dur], [0, 1], { ...clamp, easing: Easing.out(Easing.cubic) });

/** 1 inside [a,b], fading at both edges. */
export const window_ = (vt: number, a: number, b: number, edge = 0.3) =>
  Math.min(fade(vt, a, edge), 1 - fade(vt, b - edge, edge));

export const lerp = (p: number, a: number, b: number) => a + (b - a) * p;
