import React from "react";
import { AbsoluteFill, Img, random, staticFile, useCurrentFrame } from "remotion";
import { C, FONT_AR, FONT_BN, FONT_EN, VOICE_SEC, fade, pop, useVT } from "../lib";
import { CAPTIONS } from "../captions";

/* ------------------------------------------------------------ background */
const Star8: React.FC<{ size: number; color: string; opacity: number }> = ({ size, color, opacity }) => (
  <svg viewBox="-50 -50 100 100" width={size} height={size} style={{ opacity }}>
    <rect x="-30" y="-30" width="60" height="60" fill="none" stroke={color} strokeWidth="2.5" />
    <rect x="-30" y="-30" width="60" height="60" fill="none" stroke={color} strokeWidth="2.5" transform="rotate(45)" />
    <circle r="14" fill="none" stroke={color} strokeWidth="2" />
  </svg>
);

export const Background: React.FC<{ hue?: "night" | "warm" }> = ({ hue = "night" }) => {
  const frame = useCurrentFrame();
  const g1 = hue === "warm" ? "#3b1d5a" : C.navy2;
  return (
    <AbsoluteFill style={{ background: `radial-gradient(ellipse at 50% 30%, ${g1} 0%, ${C.navy} 70%)` }}>
      {/* moving glows */}
      <div
        style={{
          position: "absolute",
          width: 900,
          height: 900,
          borderRadius: "50%",
          left: 1250 + Math.sin(frame / 90) * 80,
          top: -300 + Math.cos(frame / 110) * 60,
          background: "radial-gradient(circle, rgba(34,195,230,0.22), transparent 65%)",
        }}
      />
      <div
        style={{
          position: "absolute",
          width: 1000,
          height: 1000,
          borderRadius: "50%",
          left: -350 + Math.cos(frame / 100) * 70,
          top: 450 + Math.sin(frame / 80) * 50,
          background: "radial-gradient(circle, rgba(59,108,246,0.25), transparent 65%)",
        }}
      />
      {/* islamic-geometry stars, slowly rotating */}
      {[
        [120, 160, 220],
        [1720, 840, 260],
        [1650, 140, 140],
        [260, 880, 160],
        [960, 980, 120],
      ].map(([x, y, s], i) => (
        <div key={i} style={{ position: "absolute", left: x - s / 2, top: y - s / 2, rotate: `${frame * (i % 2 ? 0.15 : -0.12)}deg` }}>
          <Star8 size={s} color={i % 2 ? C.cyan : C.gold} opacity={0.12} />
        </div>
      ))}
      {/* floating particles */}
      {new Array(36).fill(0).map((_, i) => {
        const x = random(`x${i}`) * 1920;
        const speed = 0.4 + random(`s${i}`) * 0.9;
        const y = 1100 - ((frame * speed + random(`y${i}`) * 1200) % 1250);
        const r = 2 + random(`r${i}`) * 4;
        return (
          <div
            key={i}
            style={{
              position: "absolute",
              left: x + Math.sin((frame + i * 40) / 40) * 15,
              top: y,
              width: r,
              height: r,
              borderRadius: "50%",
              background: i % 3 === 0 ? C.gold : C.cyan,
              opacity: 0.35,
            }}
          />
        );
      })}
    </AbsoluteFill>
  );
};

/* ------------------------------------------------------------ header */
export const Header: React.FC = () => {
  const vt = useVT();
  const o = fade(vt, -0.4, 0.6);
  const progress = Math.max(0, Math.min(1, vt / VOICE_SEC));
  return (
    <AbsoluteFill style={{ opacity: o }}>
      <div style={{ position: "absolute", top: 0, left: 0, height: 6, width: `${progress * 100}%`, background: `linear-gradient(90deg, ${C.cyan}, ${C.gold})` }} />
      <div style={{ position: "absolute", top: 30, left: 40, display: "flex", alignItems: "center", gap: 16 }}>
        <Img src={staticFile("logo.png")} style={{ width: 92, height: 92, borderRadius: 20, boxShadow: "0 6px 24px rgba(0,0,0,0.4)", border: "2px solid rgba(255,255,255,0.12)" }} />
        <div style={{ fontFamily: FONT_EN, color: C.white, lineHeight: 1.1 }}>
          <div style={{ fontSize: 30, fontWeight: 800 }}>B2M</div>
          <div style={{ fontSize: 16, fontWeight: 500, color: C.gold, letterSpacing: 2 }}>LEARNING ACADEMY</div>
        </div>
      </div>
      <div
        style={{
          position: "absolute",
          top: 44,
          right: 44,
          padding: "12px 28px",
          borderRadius: 40,
          background: "rgba(255,255,255,0.08)",
          border: "2px solid rgba(255,255,255,0.15)",
          fontFamily: FONT_BN,
          fontSize: 30,
          fontWeight: 600,
          color: C.white,
        }}
      >
        আরবি শিক্ষা • <span style={{ color: C.gold }}>লেসন ১</span>
      </div>
    </AbsoluteFill>
  );
};

/* ------------------------------------------------------------ subtitles */
const KEY_PHRASES = [
  "আসসালামু আলাইকুম",
  "ওয়ালাইকুম আসসালাম",
  "কাইফা হালুকা",
  "কাইফা হালুকি",
  "আনা বিখাইর শুকরান",
  "ইসমী আরিফ",
  "ইসমী",
  "আনা মিন বাংলাদেশ",
  "মা আসসালামা",
];
const phraseRe = new RegExp(`(${KEY_PHRASES.join("|")})`, "g");

export const Subtitles: React.FC = () => {
  const vt = useVT();
  // Shown exactly from cue start; held through tiny gaps (<0.6s) to avoid flicker.
  let idx = -1;
  for (let i = 0; i < CAPTIONS.length; i++) {
    const c = CAPTIONS[i];
    const next = CAPTIONS[i + 1];
    const holdEnd = next && next.start - c.end < 0.6 ? next.start : c.end + 0.15;
    if (vt >= c.start && vt < holdEnd) idx = i;
  }
  if (idx < 0) return null;
  const cap = CAPTIONS[idx];
  const p = fade(vt, cap.start, 0.18);
  const parts = cap.text.split(phraseRe);
  return (
    <AbsoluteFill style={{ justifyContent: "flex-end", alignItems: "center", paddingBottom: 46 }}>
      <div
        style={{
          maxWidth: 1600,
          padding: "16px 40px 20px",
          borderRadius: 22,
          background: "rgba(5,10,25,0.78)",
          border: "2px solid rgba(255,255,255,0.10)",
          boxShadow: "0 10px 30px rgba(0,0,0,0.35)",
          fontFamily: FONT_BN,
          fontWeight: 600,
          fontSize: 44,
          lineHeight: 1.45,
          color: C.white,
          textAlign: "center",
          opacity: p,
          translate: `0 ${(1 - p) * 14}px`,
        }}
      >
        {parts.map((t, i) =>
          KEY_PHRASES.includes(t) ? (
            <span key={i} style={{ color: C.goldSoft }}>
              {t}
            </span>
          ) : (
            <span key={i}>{t}</span>
          ),
        )}
      </div>
    </AbsoluteFill>
  );
};

/* ------------------------------------------------------------ text pieces */
export const Arabic: React.FC<{ children: React.ReactNode; size?: number; color?: string; style?: React.CSSProperties }> = ({
  children,
  size = 110,
  color = C.white,
  style,
}) => (
  <div dir="rtl" style={{ fontFamily: FONT_AR, fontWeight: 700, fontSize: size, color, lineHeight: 1.5, textShadow: "0 6px 24px rgba(0,0,0,0.35)", ...style }}>
    {children}
  </div>
);

export const Bn: React.FC<{ children: React.ReactNode; size?: number; color?: string; weight?: number; style?: React.CSSProperties }> = ({
  children,
  size = 48,
  color = C.white,
  weight = 600,
  style,
}) => <div style={{ fontFamily: FONT_BN, fontWeight: weight, fontSize: size, color, lineHeight: 1.4, ...style }}>{children}</div>;

/** Arabic phrase flashcard: arabic / pronunciation (bn) / meaning. */
export const PhraseCard: React.FC<{
  at: number;
  arabic: React.ReactNode;
  say: string;
  meaning?: string;
  meaningAt?: number;
  accent?: string;
  arSize?: number;
  width?: number;
  label?: string;
  style?: React.CSSProperties;
}> = ({ at, arabic, say, meaning, meaningAt, accent = C.gold, arSize = 104, width = 1000, label, style }) => {
  const vt = useVT();
  const p = pop(vt, at, 0.55);
  const m = meaningAt !== undefined ? pop(vt, meaningAt, 0.5) : 0;
  return (
    <div
      style={{
        width,
        padding: "26px 44px 32px",
        borderRadius: 36,
        background: "linear-gradient(160deg, rgba(255,255,255,0.14), rgba(255,255,255,0.05))",
        border: `3px solid ${accent}`,
        boxShadow: `0 20px 60px rgba(0,0,0,0.35), 0 0 40px ${accent}33`,
        textAlign: "center",
        opacity: Math.min(1, p * 1.5),
        scale: `${0.6 + 0.4 * p}`,
        ...style,
      }}
    >
      {label && (
        <Bn size={30} color={accent} weight={700} style={{ letterSpacing: 1, marginBottom: 18 }}>
          {label}
        </Bn>
      )}
      <Arabic size={arSize}>{arabic}</Arabic>
      <Bn size={52} color={C.goldSoft} weight={700}>
        {say}
      </Bn>
      {meaning && (
        <div style={{ height: 70 * m, overflow: "hidden", opacity: m }}>
          <Bn size={40} color="#cfe8ff" weight={500} style={{ marginTop: 8 }}>
            অর্থ: {meaning}
          </Bn>
        </div>
      )}
    </div>
  );
};

/** Speech bubble with a tail. */
export const Bubble: React.FC<{ at: number; children: React.ReactNode; tail?: "left" | "right"; style?: React.CSSProperties; color?: string }> = ({
  at,
  children,
  tail = "left",
  style,
  color = "#ffffff",
}) => {
  const vt = useVT();
  const p = pop(vt, at, 0.5);
  return (
    <div
      style={{
        position: "absolute",
        padding: "14px 40px 18px",
        borderRadius: 34,
        background: color,
        boxShadow: "0 16px 40px rgba(0,0,0,0.35)",
        opacity: Math.min(1, p * 1.5),
        scale: `${0.4 + 0.6 * p}`,
        transformOrigin: tail === "left" ? "15% 110%" : "85% 110%",
        textAlign: "center",
        ...style,
      }}
    >
      {children}
      <div
        style={{
          position: "absolute",
          bottom: -26,
          [tail === "left" ? "left" : "right"]: 70,
          width: 0,
          height: 0,
          borderLeft: "22px solid transparent",
          borderRight: "22px solid transparent",
          borderTop: `30px solid ${color}`,
        }}
      />
    </div>
  );
};

export const Chip: React.FC<{ at: number; children: React.ReactNode; color?: string; style?: React.CSSProperties }> = ({ at, children, color = C.blue, style }) => {
  const vt = useVT();
  const p = pop(vt, at, 0.45);
  return (
    <div
      style={{
        display: "inline-flex",
        alignItems: "center",
        gap: 14,
        padding: "12px 34px",
        borderRadius: 60,
        background: color,
        color: C.white,
        fontFamily: FONT_BN,
        fontWeight: 700,
        fontSize: 40,
        boxShadow: "0 10px 30px rgba(0,0,0,0.3)",
        opacity: Math.min(1, p * 1.5),
        scale: `${0.5 + 0.5 * p}`,
        ...style,
      }}
    >
      {children}
    </div>
  );
};

export const BangladeshFlag: React.FC<{ width?: number }> = ({ width = 380 }) => {
  const f = useCurrentFrame();
  // waving via per-column vertical offsets
  const cols = 24;
  const w = width;
  const h = (w * 3) / 5;
  return (
    <div style={{ position: "relative", width: w + 30, height: h + 40 }}>
      <div style={{ position: "absolute", left: 0, top: 0, width: 10, height: h + 260, background: "linear-gradient(90deg,#d6d6d6,#8d8d8d)", borderRadius: 5 }} />
      <svg width={w} height={h + 30} style={{ position: "absolute", left: 10, top: 4, overflow: "visible" }}>
        <defs>
          <clipPath id="bdclip">
            <rect width={w} height={h} />
          </clipPath>
        </defs>
        {new Array(cols).fill(0).map((_, i) => {
          const x = (i * w) / cols;
          const dy = Math.sin(f / 6 - i / 3) * 8 * (i / cols);
          const shade = 0.85 + 0.15 * Math.cos(f / 6 - i / 3);
          return (
            <g key={i} transform={`translate(0 ${dy})`}>
              <svg x={x} y={0} width={w / cols + 1} height={h} viewBox={`${x} 0 ${w / cols + 1} ${h}`} overflow="hidden">
                <rect x={0} y={0} width={w} height={h} fill="#006a4e" />
                <circle cx={w * 0.45} cy={h / 2} r={h * 0.33} fill="#f42a41" />
                <rect x={0} y={0} width={w} height={h} fill="black" opacity={1 - shade} />
              </svg>
            </g>
          );
        })}
      </svg>
    </div>
  );
};

export const Emoji: React.FC<{ children: string; size?: number; style?: React.CSSProperties }> = ({ children, size = 90, style }) => (
  <span style={{ fontSize: size, lineHeight: 1, fontFamily: "'Segoe UI Emoji','Noto Color Emoji','Apple Color Emoji',sans-serif", ...style }}>{children}</span>
);

export const EnTxt: React.FC<{ children: React.ReactNode; size?: number; color?: string; weight?: number; style?: React.CSSProperties }> = ({
  children,
  size = 40,
  color = C.white,
  weight = 700,
  style,
}) => <div style={{ fontFamily: FONT_EN, fontSize: size, color, fontWeight: weight, ...style }}>{children}</div>;
