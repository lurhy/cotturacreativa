// vite.config.js
import { defineConfig } from "file:///C:/QUIVI/spaghettiboost-platform/node_modules/vite/dist/node/index.js";
import { svelte } from "file:///C:/QUIVI/spaghettiboost-platform/node_modules/@sveltejs/vite-plugin-svelte/src/index.js";
var __vite_injected_original_dirname = "C:\\QUIVI\\spaghettiboost-platform";
var themeFolderName = "spaghettiboost";
var vite_config_default = defineConfig({
  base: "/",
  processCssUrls: true,
  build: {
    manifest: true,
    outDir: __vite_injected_original_dirname + "/themes/" + themeFolderName + "/assets/build/",
    rollupOptions: {
      input: [
        __vite_injected_original_dirname + "/themes/" + themeFolderName + "/resources/main.js"
      ],
      output: {
        assetFileNames: "[name].[ext]",
        chunkFileNames: "[name].[ext]",
        entryFileNames: "[name].js"
      }
    },
    write: true
  },
  plugins: [
    svelte()
  ]
});
export {
  vite_config_default as default
};
//# sourceMappingURL=data:application/json;base64,ewogICJ2ZXJzaW9uIjogMywKICAic291cmNlcyI6IFsidml0ZS5jb25maWcuanMiXSwKICAic291cmNlc0NvbnRlbnQiOiBbImNvbnN0IF9fdml0ZV9pbmplY3RlZF9vcmlnaW5hbF9kaXJuYW1lID0gXCJDOlxcXFxRVUlWSVxcXFxzcGFnaGV0dGlib29zdC1wbGF0Zm9ybVwiO2NvbnN0IF9fdml0ZV9pbmplY3RlZF9vcmlnaW5hbF9maWxlbmFtZSA9IFwiQzpcXFxcUVVJVklcXFxcc3BhZ2hldHRpYm9vc3QtcGxhdGZvcm1cXFxcdml0ZS5jb25maWcuanNcIjtjb25zdCBfX3ZpdGVfaW5qZWN0ZWRfb3JpZ2luYWxfaW1wb3J0X21ldGFfdXJsID0gXCJmaWxlOi8vL0M6L1FVSVZJL3NwYWdoZXR0aWJvb3N0LXBsYXRmb3JtL3ZpdGUuY29uZmlnLmpzXCI7aW1wb3J0IHsgZGVmaW5lQ29uZmlnIH0gZnJvbSAndml0ZSdcclxuaW1wb3J0IHsgc3ZlbHRlIH0gZnJvbSAnQHN2ZWx0ZWpzL3ZpdGUtcGx1Z2luLXN2ZWx0ZSdcclxuXHJcbmNvbnN0IHRoZW1lRm9sZGVyTmFtZSA9ICdzcGFnaGV0dGlib29zdCc7IC8vIENoYW5nZSB0aGlzXHJcblxyXG4vLyBodHRwczovL3ZpdGVqcy5kZXYvY29uZmlnL1xyXG5leHBvcnQgZGVmYXVsdCBkZWZpbmVDb25maWcoe1xyXG5cclxuICAgIGJhc2U6ICcvJyxcclxuICAgIHByb2Nlc3NDc3NVcmxzOiB0cnVlLFxyXG5cclxuICAgIGJ1aWxkOiB7XHJcbiAgICAgICAgbWFuaWZlc3Q6IHRydWUsXHJcbiAgICAgICAgb3V0RGlyOiBfX2Rpcm5hbWUgKyAnL3RoZW1lcy8nK3RoZW1lRm9sZGVyTmFtZSsnL2Fzc2V0cy9idWlsZC8nLFxyXG4gICAgICAgIHJvbGx1cE9wdGlvbnM6IHtcclxuXHJcbiAgICAgICAgICAgIGlucHV0OiBbXHJcbiAgICAgICAgICAgICAgICBfX2Rpcm5hbWUgKyAnL3RoZW1lcy8nK3RoZW1lRm9sZGVyTmFtZSsnL3Jlc291cmNlcy9tYWluLmpzJyxcclxuICAgICAgICAgICAgXSxcclxuXHJcbiAgICAgICAgICAgIG91dHB1dDoge1xyXG4gICAgICAgICAgICAgICAgYXNzZXRGaWxlTmFtZXM6IFwiW25hbWVdLltleHRdXCIsXHJcbiAgICAgICAgICAgICAgICBjaHVua0ZpbGVOYW1lczogXCJbbmFtZV0uW2V4dF1cIixcclxuICAgICAgICAgICAgICAgIGVudHJ5RmlsZU5hbWVzOiBcIltuYW1lXS5qc1wiLFxyXG4gICAgICAgICAgICB9LFxyXG5cclxuICAgICAgICB9LFxyXG4gICAgICAgIHdyaXRlOiB0cnVlLFxyXG4gICAgfSxcclxuXHJcbiAgICBwbHVnaW5zOiBbXHJcbiAgICAgICAgc3ZlbHRlKClcclxuICAgIF0sXHJcblxyXG59KVxyXG4iXSwKICAibWFwcGluZ3MiOiAiO0FBQXdSLFNBQVMsb0JBQW9CO0FBQ3JULFNBQVMsY0FBYztBQUR2QixJQUFNLG1DQUFtQztBQUd6QyxJQUFNLGtCQUFrQjtBQUd4QixJQUFPLHNCQUFRLGFBQWE7QUFBQSxFQUV4QixNQUFNO0FBQUEsRUFDTixnQkFBZ0I7QUFBQSxFQUVoQixPQUFPO0FBQUEsSUFDSCxVQUFVO0FBQUEsSUFDVixRQUFRLG1DQUFZLGFBQVcsa0JBQWdCO0FBQUEsSUFDL0MsZUFBZTtBQUFBLE1BRVgsT0FBTztBQUFBLFFBQ0gsbUNBQVksYUFBVyxrQkFBZ0I7QUFBQSxNQUMzQztBQUFBLE1BRUEsUUFBUTtBQUFBLFFBQ0osZ0JBQWdCO0FBQUEsUUFDaEIsZ0JBQWdCO0FBQUEsUUFDaEIsZ0JBQWdCO0FBQUEsTUFDcEI7QUFBQSxJQUVKO0FBQUEsSUFDQSxPQUFPO0FBQUEsRUFDWDtBQUFBLEVBRUEsU0FBUztBQUFBLElBQ0wsT0FBTztBQUFBLEVBQ1g7QUFFSixDQUFDOyIsCiAgIm5hbWVzIjogW10KfQo=
