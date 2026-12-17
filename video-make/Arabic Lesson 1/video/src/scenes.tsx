import React from "react";
import { AbsoluteFill, Img, staticFile } from "remotion";
import { Person } from "./components/Person";
import { Arabic, BangladeshFlag, Bn, Bubble, Chip, Emoji, EnTxt, PhraseCard } from "./components/UI";
import { C, FONT_AR, FONT_BN, fade, lerp, pop, useVT, window_ } from "./lib";

/* All times below are voice-timeline seconds, taken from L2.srt. */

export const Scene: React.FC<{ start: number; end: number; children: React.ReactNode }> = ({ start, end, children }) => {
  const vt = useVT();
  if (vt < start - 0.05 || vt > end + 0.05) return null;
  const o = window_(vt, start, end, 0.35);
  const s = lerp(fade(vt, start, 0.5), 0.96, 1);
  return <AbsoluteFill style={{ opacity: o, scale: `${s}` }}>{children}</AbsoluteFill>;
};

const Title: React.FC<{ at: number; children: React.ReactNode; icon?: string; color?: string }> = ({ at, children, icon, color = C.gold }) => {
  const vt = useVT();
  const p = pop(vt, at, 0.5);
  return (
    <div style={{ position: "absolute", top: 150, width: "100%", display: "flex", justifyContent: "center", opacity: Math.min(1, p * 1.4), translate: `0 ${(1 - p) * -30}px` }}>
      <div style={{ display: "flex", alignItems: "center", gap: 18, padding: "10px 40px", borderRadius: 60, background: "rgba(255,255,255,0.07)", border: `3px solid ${color}` }}>
        {icon && <Emoji size={54}>{icon}</Emoji>}
        <Bn size={54} weight={700} color={C.white}>
          {children}
        </Bn>
      </div>
    </div>
  );
};

const talk = (vt: number, ranges: [number, number][]) => ranges.some(([a, b]) => vt >= a && vt < b);

/* ===================================================== 1. Welcome (0 – 15.9) */
export const SceneWelcome: React.FC = () => {
  const vt = useVT();
  const partA = window_(vt, -0.2, 5.25, 0.35);
  const partB = window_(vt, 5.2, 16.2, 0.35);
  const strike = fade(vt, 7.1, 0.5);
  const go = pop(vt, 14.6, 0.6);
  return (
    <AbsoluteFill>
      {/* A: greeting + welcome */}
      <AbsoluteFill style={{ opacity: partA }}>
        <div style={{ position: "absolute", left: 120, bottom: 150 }}>
          <Person kind="man" waving={vt < 3.2} height={540} />
        </div>
        <div style={{ position: "absolute", right: 120, bottom: 150 }}>
          <Person kind="woman" waving={vt < 3.2} height={520} seed={3} />
        </div>
        <AbsoluteFill style={{ alignItems: "center", paddingTop: 170 }}>
          <div style={{ scale: `${0.5 + 0.5 * pop(vt, 0.05, 0.6)}`, opacity: fade(vt, 0.05, 0.3), textAlign: "center" }}>
            <Arabic size={150} color={C.goldSoft}>
              السَّلَامُ عَلَيْكُمْ
            </Arabic>
            <Bn size={50} color={C.white} style={{ marginTop: -10 }}>
              আসসালামু আলাইকুম
            </Bn>
          </div>
          <div style={{ marginTop: 34, opacity: fade(vt, 1.6, 0.4), scale: `${0.6 + 0.4 * pop(vt, 1.6, 0.6)}`, textAlign: "center" }}>
            <Bn size={46} color="#cfe8ff" weight={500}>
              আরবি ভাষা শেখার
            </Bn>
            <div style={{ display: "inline-block", marginTop: 6, padding: "10px 44px", borderRadius: 24, background: `linear-gradient(90deg, ${C.blue}, ${C.cyan})`, boxShadow: "0 12px 40px rgba(34,195,230,0.35)" }}>
              <Bn size={64} weight={700}>
                প্রথম লেসনে স্বাগতম!
              </Bn>
            </div>
          </div>
        </AbsoluteFill>
      </AbsoluteFill>

      {/* B: today's agenda */}
      <AbsoluteFill style={{ opacity: partB }}>
        <Title at={5.25} icon="📚">
          আজ আমরা শিখব
        </Title>
        <div style={{ position: "absolute", top: 290, width: "100%", display: "flex", justifyContent: "center", opacity: pop(vt, 5.6, 0.4) * (1 - fade(vt, 8.3, 0.4)) }}>
          <div style={{ position: "relative", padding: "10px 36px", borderRadius: 20, background: "rgba(239,68,68,0.18)", border: "2px solid #ef4444" }}>
            <Bn size={44} color="#fecaca">
              কঠিন নিয়ম 📏
            </Bn>
            <div style={{ position: "absolute", left: 10, top: "50%", height: 6, width: `${strike * 95}%`, background: "#ef4444", borderRadius: 3, rotate: "-4deg" }} />
          </div>
          <Bn size={44} style={{ marginLeft: 20, alignSelf: "center", opacity: fade(vt, 7.3, 0.4) }} color={C.goldSoft}>
            ✗ না — একদম সহজভাবে!
          </Bn>
        </div>
        <div style={{ position: "absolute", top: 380, width: "100%", display: "flex", justifyContent: "center", gap: 50 }}>
          {[
            { at: 9.3, icon: "🤝", t: "সম্ভাষণ", s: "Greeting", c: C.blue },
            { at: 10.9, icon: "💬", t: "কুশল জিজ্ঞাসা", s: "How are you?", c: "#0ea5a4" },
            { at: 12.9, icon: "🙋", t: "নিজের পরিচয়", s: "Introduce yourself", c: "#d97706" },
          ].map((it, i) => {
            const p = pop(vt, it.at, 0.55);
            return (
              <div
                key={i}
                style={{
                  width: 440,
                  height: 380,
                  borderRadius: 36,
                  background: `linear-gradient(170deg, ${it.c}, ${it.c}aa)`,
                  boxShadow: "0 20px 50px rgba(0,0,0,0.4)",
                  display: "flex",
                  flexDirection: "column",
                  alignItems: "center",
                  justifyContent: "center",
                  opacity: Math.min(1, p * 1.5),
                  scale: `${0.3 + 0.7 * p}`,
                  translate: `0 ${Math.sin((vt + i) * 2) * 6}px`,
                }}
              >
                <div style={{ width: 70, height: 70, borderRadius: 35, background: "rgba(255,255,255,0.25)", display: "flex", alignItems: "center", justifyContent: "center", marginBottom: 10 }}>
                  <Bn size={40} weight={700}>
                    {["১", "২", "৩"][i]}
                  </Bn>
                </div>
                <Emoji size={110}>{it.icon}</Emoji>
                <Bn size={54} weight={700} style={{ marginTop: 14 }}>
                  {it.t}
                </Bn>
                <EnTxt size={26} weight={500} color="rgba(255,255,255,0.8)">
                  {it.s}
                </EnTxt>
              </div>
            );
          })}
        </div>
        {/* let's start */}
        <div style={{ position: "absolute", top: 790, width: "100%", display: "flex", justifyContent: "center", opacity: Math.min(1, go * 1.5), scale: `${0.4 + 0.6 * go}` }}>
          <div style={{ display: "flex", alignItems: "center", gap: 16, padding: "8px 40px", borderRadius: 50, background: C.gold }}>
            <Bn size={46} weight={700} color={C.ink}>
              চলুন শুরু করি!
            </Bn>
            <Emoji size={50} style={{ translate: `${fade(vt, 15.0, 0.9) * 40}px ${-fade(vt, 15.0, 0.9) * 40}px` }}>
              🚀
            </Emoji>
          </div>
        </div>
      </AbsoluteFill>
    </AbsoluteFill>
  );
};

/* ===================================================== 2. Salam (15.94 – 32.5) */
export const SceneSalam: React.FC = () => {
  const vt = useVT();
  const daily = window_(vt, 26.66, 33, 0.4);
  const main = 1 - fade(vt, 26.4, 0.4);
  return (
    <AbsoluteFill>
      <Title at={15.95} icon="🕌">
        সালাম — সবচেয়ে পরিচিত বাক্য
      </Title>
      <AbsoluteFill style={{ opacity: main }}>
        <div style={{ position: "absolute", left: 130, bottom: 150 }}>
          <Person kind="man" talking={talk(vt, [[18.1, 20.0]])} waving={vt > 18.0 && vt < 20.2} height={500} />
        </div>
        <div style={{ position: "absolute", right: 130, bottom: 150 }}>
          <Person kind="woman" talking={talk(vt, [[24.9, 26.6]])} height={480} seed={3} />
        </div>
        <Bubble at={18.1} tail="left" style={{ left: 230, top: 260 }}>
          <Arabic size={86} color={C.ink}>
            السَّلَامُ عَلَيْكُمْ
          </Arabic>
          <Bn size={40} color={C.blue} weight={700}>
            আসসালামু আলাইকুম
          </Bn>
        </Bubble>
        <Bubble at={24.85} tail="right" style={{ right: 230, top: 260 }} color="#fff4dc">
          <Arabic size={86} color={C.ink}>
            وَعَلَيْكُمُ السَّلَامُ
          </Arabic>
          <Bn size={40} color="#b45309" weight={700}>
            ওয়ালাইকুম আসসালাম
          </Bn>
        </Bubble>
        {/* meaning */}
        <div style={{ position: "absolute", top: 610, width: "100%", display: "flex", justifyContent: "center" }}>
          <div
            style={{
              padding: "16px 40px",
              borderRadius: 28,
              background: "rgba(34,197,94,0.16)",
              border: `3px solid ${C.green}`,
              opacity: Math.min(1, pop(vt, 20.15) * 1.5),
              scale: `${0.5 + 0.5 * pop(vt, 20.15)}`,
              textAlign: "center",
            }}
          >
            <Emoji size={60}>🕊️</Emoji>
            <Bn size={30} color="#bbf7d0" weight={500}>
              অর্থ
            </Bn>
            <Bn size={42} weight={700}>
              আপনার উপর শান্তি বর্ষিত হোক
            </Bn>
          </div>
        </div>
      </AbsoluteFill>
      {/* everyday use */}
      <AbsoluteFill style={{ opacity: daily, alignItems: "center", justifyContent: "center", paddingBottom: 60 }}>
        <div style={{ display: "flex", gap: 18 }}>
          {["শনি", "রবি", "সোম", "মঙ্গল", "বুধ", "বৃহঃ", "শুক্র"].map((d, i) => {
            const p = pop(vt, 26.8 + i * 0.18, 0.4);
            const tick = pop(vt, 27.3 + i * 0.18, 0.35);
            return (
              <div key={d} style={{ width: 170, height: 190, borderRadius: 24, background: "#fff", overflow: "hidden", boxShadow: "0 14px 30px rgba(0,0,0,0.35)", opacity: p, scale: `${0.5 + 0.5 * p}` }}>
                <div style={{ height: 54, background: "#ef4444", display: "flex", alignItems: "center", justifyContent: "center" }}>
                  <Bn size={30} weight={700}>
                    {d}
                  </Bn>
                </div>
                <div style={{ display: "flex", alignItems: "center", justifyContent: "center", height: 136, scale: `${tick}` }}>
                  <Emoji size={70}>✅</Emoji>
                </div>
              </div>
            );
          })}
        </div>
        <Bn size={50} weight={700} style={{ marginTop: 40, opacity: fade(vt, 27.0, 0.4) }}>
          প্রতিদিন শুনি <span style={{ color: C.goldSoft }}>السَّلَامُ عَلَيْكُمْ</span>
        </Bn>
        <div style={{ marginTop: 26, opacity: Math.min(1, pop(vt, 28.8) * 1.4), scale: `${0.5 + 0.5 * pop(vt, 28.8)}` }}>
          <Chip at={28.8} color={C.green}>
            <Emoji size={44}>🎯</Emoji> আজ থেকে সচেতনভাবে ব্যবহার করুন
          </Chip>
        </div>
      </AbsoluteFill>
    </AbsoluteFill>
  );
};

/* ===================================================== 3. Kayfa haluk (32.54 – 46.12) */
const Ending: React.FC<{ base: string; end: string; mark: string; hi: number }> = ({ base, end, mark, hi }) => (
  <span>
    {base}
    <span style={{ color: hi > 0 ? `rgba(255,${Math.round(lerp(hi, 255, 90))},${Math.round(lerp(hi, 255, 90))},1)` : undefined, textShadow: hi > 0 ? `0 0 ${30 * hi}px rgba(255,80,80,${hi})` : undefined }}>
      {end}
    </span>
    {mark}
  </span>
);

export const SceneKayfa: React.FC = () => {
  const vt = useVT();
  const hi = fade(vt, 42.4, 0.5);
  const pulse = hi > 0 ? 1 + Math.sin(vt * 8) * 0.04 * hi : 1;
  return (
    <AbsoluteFill>
      <Title at={32.55} icon="🤔">
        আপনি কেমন আছেন?
      </Title>
      <div style={{ position: "absolute", top: 290, width: "100%", display: "flex", justifyContent: "center", gap: 70 }}>
        {[
          { at: 36.05, card: 37.55, kind: "man" as const, label: "পুরুষকে জিজ্ঞেস করতে", say: "কাইফা হালুকা?", end: "كَ", tag: "কা", c: C.blue },
          { at: 39.45, card: 40.6, kind: "woman" as const, label: "নারীকে জিজ্ঞেস করতে", say: "কাইফা হালুকি?", end: "كِ", tag: "কি", c: C.rose },
        ].map((it, i) => {
          const p = pop(vt, it.at, 0.55);
          return (
            <div
              key={i}
              style={{
                width: 760,
                height: 560,
                borderRadius: 40,
                background: "rgba(255,255,255,0.07)",
                border: `3px solid ${it.c}`,
                display: "flex",
                alignItems: "center",
                gap: 10,
                padding: "0 30px",
                opacity: Math.min(1, p * 1.5),
                scale: `${0.5 + 0.5 * p}`,
              }}
            >
              <Person kind={it.kind} height={400} talking={talk(vt, [[it.card - 0.1, it.card + 1.3]])} seed={i * 3} />
              <div style={{ flex: 1, textAlign: "center" }}>
                <Bn size={34} color={it.c} weight={700}>
                  {it.label}
                </Bn>
                <div style={{ opacity: fade(vt, it.card, 0.3), scale: `${0.6 + 0.4 * pop(vt, it.card)}` }}>
                  <Arabic size={92} style={{ scale: `${pulse}` }}>
                    <Ending base="كَيْفَ حَالُ" end={it.end} mark="؟" hi={hi} />
                  </Arabic>
                  <Bn size={46} color={C.goldSoft} weight={700}>
                    {it.say}
                  </Bn>
                </div>
                <div style={{ marginTop: 16, opacity: pop(vt, 43.3 + i * 0.6), scale: `${0.4 + 0.6 * pop(vt, 43.3 + i * 0.6)}` }}>
                  <span style={{ display: "inline-block", padding: "6px 30px", borderRadius: 30, background: "#ef4444", fontFamily: FONT_BN, fontWeight: 700, fontSize: 40, color: "#fff" }}>
                    শেষে → {it.tag} <span style={{ fontFamily: FONT_AR }}>(ـ{it.end})</span>
                  </span>
                </div>
              </div>
            </div>
          );
        })}
      </div>
    </AbsoluteFill>
  );
};

/* ===================================================== 4. Ana bikhair (46.2 – 54.54) */
export const SceneBikhair: React.FC = () => {
  const vt = useVT();
  return (
    <AbsoluteFill>
      <Title at={46.2} icon="😊">
        উত্তরে — আমি ভালো আছি
      </Title>
      <div style={{ position: "absolute", left: 110, bottom: 150 }}>
        <Person kind="woman" height={460} talking={talk(vt, [[46.4, 47.6]])} seed={3} />
      </div>
      <div style={{ position: "absolute", right: 110, bottom: 150 }}>
        <Person kind="man" height={480} talking={talk(vt, [[49.7, 51.6]])} />
      </div>
      <Bubble at={46.4} tail="left" style={{ left: 80, top: 290 }} color="#fff4dc">
        <Arabic size={70} color={C.ink}>
          كَيْفَ حَالُكَ؟
        </Arabic>
      </Bubble>
      <div style={{ position: "absolute", top: 330, width: "100%", display: "flex", justifyContent: "center" }}>
        <PhraseCard
          at={49.72}
          arabic="أَنَا بِخَيْرٍ، شُكْرًا"
          say="আনা বিখাইর, শুকরান"
          meaning="আমি ভালো আছি, ধন্যবাদ"
          meaningAt={51.74}
          accent={C.green}
          width={820}
          arSize={96}
        />
      </div>
      <div style={{ position: "absolute", right: 520, top: 330, opacity: pop(vt, 51.9), scale: `${pop(vt, 51.9)}`, rotate: `${Math.sin(vt * 6) * 8}deg` }}>
        <Emoji size={110}>👍</Emoji>
      </div>
    </AbsoluteFill>
  );
};

/* ===================================================== 5. Introduce yourself (54.6 – 67.22) */
export const SceneIntro: React.FC = () => {
  const vt = useVT();
  const nameFill = fade(vt, 61.4, 0.6);
  const flagIn = pop(vt, 62.8, 0.6);
  const partName = 1 - fade(vt, 62.55, 0.35);
  return (
    <AbsoluteFill>
      <Title at={54.6} icon="🙋">
        নিজের পরিচয় দিন
      </Title>
      <div style={{ position: "absolute", left: 150, bottom: 150 }}>
        <Person kind="man" height={520} talking={talk(vt, [[58.2, 59.4], [61.3, 62.6], [65.0, 67.0]])} waving={vt > 61.3 && vt < 62.6} />
        {/* name tag */}
        <div
          style={{
            position: "absolute",
            left: 105,
            top: 365,
            padding: "4px 20px",
            borderRadius: 12,
            background: "#fff",
            border: `3px solid ${C.gold}`,
            opacity: pop(vt, 61.4),
            scale: `${pop(vt, 61.4)}`,
            textAlign: "center",
          }}
        >
          <Bn size={26} color={C.ink} weight={700}>
            আরিফ
          </Bn>
        </div>
      </div>
      {/* name */}
      <div style={{ position: "absolute", left: 640, top: 300, opacity: partName }}>
        <div style={{ opacity: Math.min(1, pop(vt, 56.8) * 1.4), scale: `${0.6 + 0.4 * pop(vt, 56.8)}`, width: 1100, padding: "30px 40px", borderRadius: 36, background: "rgba(255,255,255,0.08)", border: `3px solid ${C.cyan}`, textAlign: "center" }}>
          <Bn size={36} color={C.cyan} weight={700}>
            নিজের নাম বলতে
          </Bn>
          <Arabic size={110}>
            اِسْمِي{" "}
            <span style={{ display: "inline-block", minWidth: 280, borderBottom: nameFill < 1 ? "6px dashed rgba(255,255,255,0.6)" : "none", color: C.goldSoft }}>
              <span style={{ opacity: nameFill }}>عَارِف</span>
            </span>
          </Arabic>
          <Bn size={50} color={C.goldSoft} weight={700}>
            ইসমী + <span style={{ color: nameFill > 0.5 ? C.goldSoft : "#cfe8ff" }}>{nameFill > 0.5 ? "আরিফ" : "আপনার নাম"}</span>
          </Bn>
          <Bn size={38} color="#cfe8ff" weight={500} style={{ opacity: fade(vt, 61.8, 0.4) }}>
            অর্থ: আমার নাম আরিফ
          </Bn>
        </div>
      </div>
      {/* country */}
      <div style={{ position: "absolute", left: 600, top: 290, display: "flex", alignItems: "center", gap: 30, opacity: fade(vt, 62.75, 0.35) }}>
        <div style={{ opacity: flagIn, scale: `${0.5 + 0.5 * flagIn}`, transformOrigin: "left bottom" }}>
          <BangladeshFlag width={400} />
        </div>
        <div style={{ textAlign: "center" }}>
          <Bn size={36} color={C.cyan} weight={700} style={{ opacity: fade(vt, 62.9, 0.4) }}>
            কোথা থেকে এসেছেন?
          </Bn>
          <PhraseCard at={64.9} arabic="أَنَا مِنْ بَنْغْلَادِيش" say="আনা মিন বাংলাদেশ" meaning="আমি বাংলাদেশ থেকে এসেছি" meaningAt={65.9} accent="#16a34a" width={700} arSize={84} />
        </div>
      </div>
    </AbsoluteFill>
  );
};

/* ===================================================== 6. Goodbye (67.3 – 71.18) */
export const SceneGoodbye: React.FC = () => {
  const vt = useVT();
  return (
    <AbsoluteFill>
      <Title at={67.3} icon="👋">
        বিদায় নেওয়ার সময়
      </Title>
      <div style={{ position: "absolute", left: 140, bottom: 150 }}>
        <Person kind="man" height={500} waving={vt > 69.4} talking={talk(vt, [[69.5, 71]])} />
      </div>
      <div style={{ position: "absolute", right: 140, bottom: 150 }}>
        <Person kind="woman" height={480} waving={vt > 69.7} seed={3} />
      </div>
      <div style={{ position: "absolute", top: 340, width: "100%", display: "flex", justifyContent: "center" }}>
        <PhraseCard at={69.5} arabic="مَعَ السَّلَامَة" say="মা আসসালামা" meaning="বিদায় / নিরাপদে থাকুন" meaningAt={70.3} accent={C.cyan} width={760} arSize={120} />
      </div>
    </AbsoluteFill>
  );
};

/* ===================================================== 7. Recap (71.26 – 112.2) */
const RECAP = [
  { at: 74.2, m: 76.6, label: "সালাম", ar: "السَّلَامُ عَلَيْكُمْ", say: "আসসালামু আলাইকুম", mean: "আপনার উপর শান্তি বর্ষিত হোক", c: C.gold },
  { at: 78.64, m: 81.3, label: "সালামের উত্তর", ar: "وَعَلَيْكُمُ السَّلَامُ", say: "ওয়ালাইকুম আসসালাম", mean: "আপনার উপরও শান্তি বর্ষিত হোক", c: C.gold },
  { at: 83.76, m: 86.9, label: "কুশল জিজ্ঞাসা (পুরুষ)", ar: "كَيْفَ حَالُكَ؟", say: "কাইফা হালুকা?", mean: "আপনি কেমন আছেন?", c: C.blue },
  { at: 88.86, m: 91.0, label: "কুশল জিজ্ঞাসা (নারী)", ar: "كَيْفَ حَالُكِ؟", say: "কাইফা হালুকি?", mean: "আপনি কেমন আছেন?", c: C.rose },
  { at: 92.86, m: 96.3, label: "ভালো থাকার উত্তর", ar: "أَنَا بِخَيْرٍ، شُكْرًا", say: "আনা বিখাইর, শুকরান", mean: "আমি ভালো আছি, ধন্যবাদ", c: C.green },
  { at: 98.36, m: 101.1, label: "নিজের নাম বলা", ar: "اِسْمِي عَارِف", say: "ইসমী আরিফ", mean: "আমার নাম আরিফ", c: C.cyan },
  { at: 102.72, m: 105.6, label: "নিজের দেশ বলা", ar: "أَنَا مِنْ بَنْغْلَادِيش", say: "আনা মিন বাংলাদেশ", mean: "আমি বাংলাদেশ থেকে এসেছি", c: "#16a34a" },
  { at: 107.6, m: 109.78, label: "বিদায়", ar: "مَعَ السَّلَامَة", say: "মা আসসালামা", mean: "বিদায় / নিরাপদে থাকুন", c: C.cyan },
];
export const RECAP_TIMES = RECAP.map((r) => r.at);

export const SceneRecap: React.FC = () => {
  const vt = useVT();
  const intro = 1 - fade(vt, 73.9, 0.35);
  let cur = -1;
  RECAP.forEach((r, i) => {
    if (vt >= r.at - 0.05) cur = i;
  });
  return (
    <AbsoluteFill>
      {/* intro board */}
      <AbsoluteFill style={{ opacity: intro, alignItems: "center", justifyContent: "center", paddingBottom: 100 }}>
        <div style={{ scale: `${0.5 + 0.5 * pop(vt, 71.3, 0.6)}`, opacity: fade(vt, 71.3, 0.3), textAlign: "center" }}>
          <Emoji size={150}>🏆</Emoji>
          <Bn size={80} weight={700}>
            আজ আমরা শিখলাম
          </Bn>
          <div style={{ display: "inline-block", marginTop: 10, padding: "8px 46px", borderRadius: 50, background: C.gold }}>
            <Bn size={58} weight={700} color={C.ink}>
              ৭টি সহজ বাক্য ✨
            </Bn>
          </div>
        </div>
      </AbsoluteFill>
      {/* list + flashcard */}
      <AbsoluteFill style={{ opacity: fade(vt, 73.9, 0.4) }}>
        <div style={{ position: "absolute", left: 70, top: 160, width: 560, display: "flex", flexDirection: "column", gap: 12 }}>
          <Bn size={38} weight={700} color={C.goldSoft} style={{ marginBottom: 4 }}>
            📋 রিভিশন
          </Bn>
          {RECAP.map((r, i) => {
            const done = i < cur;
            const active = i === cur;
            const seen = vt >= r.at - 0.05;
            return (
              <div
                key={i}
                style={{
                  display: "flex",
                  alignItems: "center",
                  gap: 16,
                  padding: "10px 20px",
                  borderRadius: 18,
                  background: active ? `${r.c}44` : "rgba(255,255,255,0.06)",
                  border: `2px solid ${active ? r.c : "rgba(255,255,255,0.1)"}`,
                  opacity: seen ? 1 : 0.35,
                  translate: `${active ? 16 : 0}px 0`,
                }}
              >
                <div style={{ width: 44, height: 44, borderRadius: 22, background: done || active ? r.c : "rgba(255,255,255,0.15)", display: "flex", alignItems: "center", justifyContent: "center" }}>
                  <Bn size={26} weight={700}>
                    {done ? "✓" : "১২৩৪৫৬৭৮"[i]}
                  </Bn>
                </div>
                <Bn size={32} weight={active ? 700 : 500}>
                  {r.label}
                </Bn>
              </div>
            );
          })}
        </div>
        {cur >= 0 && (
          <div key={cur} style={{ position: "absolute", left: 700, top: 230, width: 1160, display: "flex", justifyContent: "center" }}>
            <PhraseCard
              at={RECAP[cur].at}
              label={RECAP[cur].label}
              arabic={RECAP[cur].ar}
              say={RECAP[cur].say}
              meaning={RECAP[cur].mean}
              meaningAt={RECAP[cur].m}
              accent={RECAP[cur].c}
              width={1080}
              arSize={120}
              style={{ padding: "40px 44px 46px" }}
            />
          </div>
        )}
      </AbsoluteFill>
    </AbsoluteFill>
  );
};

/* ===================================================== 8. Homework (112.32 – 126.0) */
export const SceneHomework: React.FC = () => {
  const vt = useVT();
  const typed = "ইসমী ";
  const typeP = Math.max(0, Math.min(1, (vt - 120.5) / 1.3));
  const nameDots = vt > 121.8;
  const speak = window_(vt, 123.8, 126.3, 0.3);
  return (
    <AbsoluteFill>
      <Title at={112.35} icon="📝">
        আজকের হোমওয়ার্ক
      </Title>
      {/* notebook */}
      <div
        style={{
          position: "absolute",
          left: 130,
          top: 290,
          width: 820,
          height: 560,
          borderRadius: 24,
          background: "#fffdf5",
          boxShadow: "0 24px 60px rgba(0,0,0,0.45)",
          backgroundImage: "repeating-linear-gradient(#fffdf5 0px, #fffdf5 62px, #b9d3f0 63px, #b9d3f0 65px)",
          borderLeft: "16px solid #ef4444",
          padding: "40px 50px",
          opacity: Math.min(1, pop(vt, 112.5) * 1.5),
          scale: `${0.6 + 0.4 * pop(vt, 112.5)}`,
          rotate: "-2deg",
        }}
      >
        <Bn size={40} color={C.ink} weight={700} style={{ opacity: fade(vt, 113.6, 0.4) }}>
          ✏️ নিজের নাম দিয়ে একটি বাক্য তৈরি করুন
        </Bn>
        <Arabic size={100} color="#1e3a8a" style={{ opacity: fade(vt, 114.6, 0.4), textShadow: "none", marginTop: 10 }}>
          اِسْمِي{" "}
          <span style={{ color: "#b45309" }}>{vt > 117.2 ? "عَارِف" : "______"}</span>
        </Arabic>
        <div style={{ opacity: fade(vt, 117.2, 0.4) }}>
          <Bn size={42} color="#b45309" weight={700}>
            যেমন: ইসমী আরিফ — আমার নাম আরিফ
          </Bn>
        </div>
      </div>
      {/* comment box */}
      <div
        style={{
          position: "absolute",
          right: 110,
          top: 300,
          width: 800,
          padding: 30,
          borderRadius: 28,
          background: "#ffffff",
          boxShadow: "0 24px 60px rgba(0,0,0,0.45)",
          opacity: Math.min(1, pop(vt, 120.2) * 1.5) * (1 - fade(vt, 123.6, 0.3)),
          scale: `${0.6 + 0.4 * pop(vt, 120.2)}`,
        }}
      >
        <div style={{ display: "flex", alignItems: "center", gap: 14, marginBottom: 18 }}>
          <Emoji size={50}>💬</Emoji>
          <Bn size={38} color={C.ink} weight={700}>
            কমেন্টে লিখে জানান
          </Bn>
        </div>
        <div style={{ display: "flex", gap: 16, alignItems: "center" }}>
          <div style={{ width: 70, height: 70, borderRadius: 35, background: `linear-gradient(135deg, ${C.blue}, ${C.cyan})`, flexShrink: 0 }} />
          <div style={{ flex: 1, borderBottom: "3px solid #3b82f6", paddingBottom: 6 }}>
            <Bn size={44} color={C.ink} weight={600}>
              {typed.slice(0, Math.round(typeP * typed.length))}
              {nameDots && <span style={{ color: "#b45309" }}>[আপনার নাম]</span>}
              <span style={{ opacity: Math.floor(vt * 3) % 2 ? 1 : 0, color: "#3b82f6" }}>|</span>
            </Bn>
          </div>
        </div>
        <div style={{ display: "flex", justifyContent: "flex-end", marginTop: 18 }}>
          <div style={{ padding: "8px 30px", borderRadius: 30, background: vt > 122.8 ? "#2563eb" : "#cbd5e1" }}>
            <EnTxt size={28} color="#fff">
              Comment
            </EnTxt>
          </div>
        </div>
      </div>
      {/* say it 3 times */}
      <div style={{ position: "absolute", right: 110, top: 300, width: 800, opacity: speak, textAlign: "center" }}>
        <Emoji size={130}>📢</Emoji>
        <Bn size={54} weight={700}>
          অথবা জোরে জোরে ৩ বার বলুন
        </Bn>
        <div style={{ display: "flex", gap: 30, justifyContent: "center", marginTop: 24 }}>
          {[0, 1, 2].map((i) => {
            const p = pop(vt, 124.5 + i * 0.45, 0.4);
            return (
              <div key={i} style={{ width: 120, height: 120, borderRadius: 60, background: C.gold, display: "flex", alignItems: "center", justifyContent: "center", scale: `${p}`, boxShadow: "0 10px 30px rgba(245,166,35,0.5)" }}>
                <Bn size={64} weight={700} color={C.ink}>
                  {["১", "২", "৩"][i]}
                </Bn>
              </div>
            );
          })}
        </div>
      </div>
    </AbsoluteFill>
  );
};

/* ===================================================== 9. See you (126.04 – 129.88) */
export const SceneSeeYou: React.FC = () => {
  const vt = useVT();
  return (
    <AbsoluteFill>
      <div style={{ position: "absolute", left: 160, bottom: 150 }}>
        <Person kind="man" height={500} waving />
      </div>
      <div style={{ position: "absolute", right: 160, bottom: 150 }}>
        <Person kind="woman" height={480} waving seed={3} />
      </div>
      <AbsoluteFill style={{ alignItems: "center", paddingTop: 220 }}>
        <div style={{ opacity: fade(vt, 126.05, 0.3), scale: `${0.5 + 0.5 * pop(vt, 126.05)}`, textAlign: "center" }}>
          <Bn size={66} weight={700}>
            দেখা হচ্ছে
          </Bn>
          <div style={{ display: "inline-block", padding: "8px 46px", borderRadius: 30, background: `linear-gradient(90deg, ${C.blue}, ${C.cyan})` }}>
            <Bn size={70} weight={700}>
              পরবর্তী লেসনে!
            </Bn>
          </div>
        </div>
        <div style={{ marginTop: 30, opacity: fade(vt, 128.0, 0.3), scale: `${0.5 + 0.5 * pop(vt, 128.0)}`, textAlign: "center" }}>
          <Arabic size={120} color={C.goldSoft}>
            مَعَ السَّلَامَة 👋
          </Arabic>
        </div>
      </AbsoluteFill>
    </AbsoluteFill>
  );
};

/* ===================================================== Brand intro / outro (global time) */
export const BrandIntro: React.FC = () => {
  const vt = useVT(); // runs from -3 to 0
  const t = vt + 3;
  const logoP = pop(t, 0.2, 1.0);
  const out = 1 - fade(t, 2.65, 0.35);
  return (
    <AbsoluteFill style={{ alignItems: "center", justifyContent: "center", opacity: out }}>
      <div style={{ position: "absolute", width: 900, height: 900, borderRadius: "50%", border: `4px solid ${C.cyan}`, opacity: 0.4 * (1 - fade(t, 1.2, 1.2)), scale: `${0.2 + fade(t, 1.2, 1.2) * 1.4}` }} />
      <Img
        src={staticFile("logo.png")}
        style={{
          width: 560,
          height: 560,
          borderRadius: 60,
          scale: `${0.3 + 0.7 * logoP}`,
          opacity: Math.min(1, logoP * 1.5),
          rotate: `${(1 - logoP) * -20}deg`,
          boxShadow: "0 30px 90px rgba(34,195,230,0.35)",
          translate: "-615.1px 233.5px"
        }}
      />
      <div style={{ marginTop: 30, opacity: fade(t, 1.4, 0.5), translate: `0 ${(1 - fade(t, 1.4, 0.5)) * 30}px`, textAlign: "center" }}>
        <Bn size={58} weight={700}>
          আরবি ভাষা শিক্ষা • <span style={{ color: C.gold }}>লেসন ১</span>
        </Bn>
      </div>
    </AbsoluteFill>
  );
};

export const BrandOutro: React.FC = () => {
  const vt = useVT();
  const t = vt - 129.88;
  if (t < -0.1) return null;
  const sub = pop(t, 1.2, 0.5);
  const clicked = t > 2.0;
  return (
    <AbsoluteFill style={{ alignItems: "center", justifyContent: "center", opacity: fade(t, 0, 0.4), background: "rgba(5,10,25,0.6)" }}>
      <Img src={staticFile("logo.png")} style={{ width: 330, height: 330, borderRadius: 40, scale: `${0.4 + 0.6 * pop(t, 0.1, 0.7)}`, boxShadow: "0 20px 70px rgba(34,195,230,0.35)" }} />
      <Bn size={50} weight={700} style={{ marginTop: 24, opacity: fade(t, 0.6, 0.4) }}>
        প্রতিদিন নতুন লেসন পেতে
      </Bn>
      <div style={{ display: "flex", gap: 50, marginTop: 30 }}>
        <div style={{ scale: `${sub * (clicked && t < 2.25 ? 0.92 : 1)}`, display: "flex", alignItems: "center", gap: 18, padding: "18px 40px", borderRadius: 20, background: clicked ? "#525252" : "#ff0000", boxShadow: "0 14px 40px rgba(255,0,0,0.35)" }}>
          <svg width="64" height="46" viewBox="0 0 64 46">
            <rect width="64" height="46" rx="12" fill="#fff" />
            <path d="M26 13 L44 23 L26 33 Z" fill={clicked ? "#525252" : "#ff0000"} />
          </svg>
          <div>
            <EnTxt size={40}>{clicked ? "SUBSCRIBED ✓" : "SUBSCRIBE"}</EnTxt>
            <EnTxt size={22} weight={500} color="rgba(255,255,255,0.85)">
              youtube.com/@B2MLearningAcademy
            </EnTxt>
          </div>
          {clicked && (
            <Emoji size={50} style={{ rotate: `${Math.sin(t * 20) * 20 * (1 - fade(t, 2.4, 1))}deg` }}>
              🔔
            </Emoji>
          )}
        </div>
        <div style={{ scale: `${pop(t, 1.6, 0.5)}`, display: "flex", alignItems: "center", gap: 18, padding: "18px 40px", borderRadius: 20, background: "#1877f2", boxShadow: "0 14px 40px rgba(24,119,242,0.35)" }}>
          <svg width="52" height="52" viewBox="0 0 52 52">
            <circle cx="26" cy="26" r="26" fill="#fff" />
            <path d="M29 44 V29 h5 l1-6 h-6 v-4 c0-2 1-3 3-3 h3 v-5 c-1 0-3-0.3-5-0.3 c-5 0-7 3-7 8 v4.3 h-5 v6 h5 v15 Z" fill="#1877f2" />
          </svg>
          <div>
            <EnTxt size={40}>FOLLOW</EnTxt>
            <EnTxt size={22} weight={500} color="rgba(255,255,255,0.85)">
              facebook.com/b2mlearningacademy
            </EnTxt>
          </div>
        </div>
      </div>
      {/* mouse cursor clicking subscribe */}
      <div style={{ position: "absolute", left: lerp(fade(t, 1.4, 0.6), 1500, 700), top: lerp(fade(t, 1.4, 0.6), 1000, 790), opacity: window_(t, 1.3, 3.2, 0.2) }}>
        <svg width="54" height="64" viewBox="0 0 24 28" style={{ scale: t > 2 && t < 2.2 ? "0.85" : "1" }}>
          <path d="M2 2 L2 22 L7 17 L11 26 L14 24.5 L10 16 L17 16 Z" fill="#fff" stroke="#000" strokeWidth="1.5" />
        </svg>
      </div>
    </AbsoluteFill>
  );
};
