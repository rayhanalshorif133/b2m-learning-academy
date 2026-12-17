// Render preview stills at given voice-timeline seconds.
// Usage: node tools/preview.mjs <outDir> <sec> [sec...]
import { bundle } from "@remotion/bundler";
import { renderStill, selectComposition } from "@remotion/renderer";
import path from "node:path";

const CHROME = "C:/Program Files/Google/Chrome/Application/chrome.exe";
const [outDir, ...secs] = process.argv.slice(2);
const serveUrl = await bundle({ entryPoint: path.resolve("src/index.ts") });
const comp = await selectComposition({ serveUrl, id: "ArabicLesson1", browserExecutable: CHROME, chromeMode: "chrome-for-testing" });
for (const s of secs) {
  const frame = Math.round((3 + Number(s)) * 30);
  const output = path.join(outDir, `t${s}.jpg`);
  await renderStill({ serveUrl, composition: comp, frame, output, imageFormat: "jpeg", jpegQuality: 70, scale: 0.5, browserExecutable: CHROME, chromeMode: "chrome-for-testing" });
  console.log(output);
}
