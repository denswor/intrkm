import { defineConfig } from "vite";
export default defineConfig({
  base: "./",
  build: {
    outDir: "../dist",
    emptyOutDir: true,
    rollupOptions: {
      input: "src/main.ts",
      output: { entryFileNames: "shop.js", assetFileNames: "[name][extname]" },
    },
  },
});
