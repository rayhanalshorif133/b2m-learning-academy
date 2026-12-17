import React from "react";
import { AbsoluteFill, Img, staticFile } from "remotion";
import { Person } from "./components/Person";
import { Arabic, Background, Bn, EnTxt } from "./components/UI";
import { C } from "./lib";

/** Designed on a 1920x1080 canvas; scaled for 1280x720. */
export const Thumbnail: React.FC<{ scale?: number }> = ({ scale = 1 }) => {
  return (
    <AbsoluteFill style={{ backgroundColor: C.navy, overflow: "hidden" }}>
      <div style={{ width: 1920, height: 1080, flexShrink: 0, scale: `${scale}`, transformOrigin: "0 0", position: "relative" }}>
        <Background />
        {/* gold diagonal accent */}
        <div style={{ position: "absolute", right: -200, top: -100, width: 1050, height: 1400, background: "linear-gradient(160deg, #1d4ed8, #22c3e6)", rotate: "12deg", boxShadow: "-20px 0 80px rgba(0,0,0,0.5)" }} />
        <div style={{ position: "absolute", right: 760, top: -100, width: 26, height: 1400, background: C.gold, rotate: "12deg" }} />

        {/* characters */}
        <div style={{ position: "absolute", right: 380, bottom: -40 }}>
          <Person kind="man" height={720} seed={1} />
        </div>
        <div style={{ position: "absolute", right: 20, bottom: -40 }}>
          <Person kind="woman" height={660} seed={3} happy />
        </div>
        {/* speech bubble */}
        <div style={{ position: "absolute", right: 300, top: 70, padding: "6px 44px 16px", borderRadius: 40, background: "#fff", boxShadow: "0 20px 50px rgba(0,0,0,0.4)", rotate: "-3deg" }}>
          <Arabic size={100} color={C.ink} style={{ textShadow: "none" }}>
            السَّلَامُ عَلَيْكُمْ
          </Arabic>
          <div style={{ position: "absolute", bottom: -36, left: 120, borderLeft: "28px solid transparent", borderRight: "28px solid transparent", borderTop: "40px solid #fff" }} />
        </div>

        {/* logo + lesson badge */}
        <div style={{ position: "absolute", left: 60, top: 50, display: "flex", alignItems: "center", gap: 20 }}>
          <Img src={staticFile("logo.png")} style={{ width: 130, height: 130, borderRadius: 26, border: "3px solid rgba(255,255,255,0.2)" }} />
          <div style={{ padding: "10px 34px", borderRadius: 50, background: "#ef4444", boxShadow: "0 10px 30px rgba(0,0,0,0.4)" }}>
            <Bn size={52} weight={700}>
              লেসন ১
            </Bn>
          </div>
        </div>

        {/* headline */}
        <div style={{ position: "absolute", left: 70, top: 250, width: 980 }}>
          <Bn size={92} weight={700} color={C.white} style={{ lineHeight: 1.2, textShadow: "0 8px 30px rgba(0,0,0,0.6)" }}>
            আরবিতে
          </Bn>
          <Bn size={124} weight={700} color={C.goldSoft} style={{ lineHeight: 1.15, textShadow: "0 8px 30px rgba(0,0,0,0.6)" }}>
            সালাম, কুশল
          </Bn>
          <Bn size={124} weight={700} color={C.goldSoft} style={{ lineHeight: 1.15, textShadow: "0 8px 30px rgba(0,0,0,0.6)" }}>
            ও পরিচয়
          </Bn>
          <div style={{ display: "inline-flex", alignItems: "center", gap: 16, marginTop: 30, padding: "12px 40px", borderRadius: 24, background: C.white }}>
            <Bn size={58} weight={700} color={C.ink}>
              ৭টি সহজ বাক্য
            </Bn>
            <span style={{ width: 4, height: 54, background: C.ink, opacity: 0.25 }} />
            <Bn size={58} weight={700} color="#dc2626">
              মাত্র ২ মিনিটে!
            </Bn>
          </div>
        </div>
        <EnTxt size={34} weight={700} color="rgba(255,255,255,0.8)" style={{ position: "absolute", left: 76, bottom: 50, letterSpacing: 2 }}>
          ARABIC FOR BEGINNERS • BANGLA
        </EnTxt>
      </div>
    </AbsoluteFill>
  );
};
