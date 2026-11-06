import { PurgeCSS } from "purgecss";
import { writeFile, mkdir } from "node:fs/promises";
import { basename } from "node:path";

// Retain the purchased Application theme; ship only selectors used by this site.
const result = await new PurgeCSS().purge({
  content: ["resources/views/**/*.blade.php", "resources/js/**/*.js"],
  css: ["resources/vendor/crafto/*.css"],
  safelist: {
    standard: ["html", "body", ":root", "is-active", "is-open", "is-success"],
    deep: [/^status-/],
  },
});
await mkdir("public/vendor/crafto/css", { recursive: true });
for (const item of result)
  await writeFile(`public/vendor/crafto/css/${basename(item.file)}`, item.css);
console.log(
  `Crafto CSS: ${Math.round(result.reduce((sum, item) => sum + Buffer.byteLength(item.css), 0) / 1024)} KiB`,
);
