AI Solutions Website - DFD diagrams

Files
- aisolutions-dfd.mmd - Mermaid file containing three diagrams: Level 0 (Context), Level 1 (Top-level), Level 2 (Authentication subsystem).

Render Instructions

1) Mermaid Live Editor (quick)
   - Open https://mermaid.live/
   - Paste the contents of `aisolutions-dfd.mmd` into the editor pane. Each fenced diagram will render; use the dropdown to switch between diagrams or scroll.

2) VS Code
   - Install a Mermaid preview extension (e.g., "Markdown Preview Mermaid Support" or "Mermaid Preview").
   - Open `aisolutions-dfd.mmd` and use the extension to preview and export (PNG/SVG).

3) CLI (optional)
   - Requires Node.js and npm. Install mermaid CLI:

```powershell
npm install -g @mermaid-js/mermaid-cli
```

   - Save a single diagram block to `diagram.mmd` and run:

```powershell
mmdc -i .\diagram.mmd -o .\diagram.png
```

Notes
- The Level 2 diagram provided is for Authentication & User Management; tell me if you want Level 2 for Content Management or Feedback instead.
- If you want colored boxes, swimlanes, or different layout directions (LR/TB), I can adjust the Mermaid code.
