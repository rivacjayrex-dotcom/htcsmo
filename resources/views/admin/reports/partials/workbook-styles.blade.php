@pushOnce('styles', 'report-workbook-styles')
<style>
    .reports-workspace { color:#24392e; }
    .report-page-heading { display:flex; align-items:center; justify-content:space-between; gap:var(--space-16); margin-bottom:var(--space-24); }
    .report-page-heading h1 { margin:0 0 var(--space-4); font-size:var(--text-heading-lg); font-weight:800; letter-spacing:-.03em; }
    .report-page-heading p { margin:0; color:#728078; font-size:var(--text-secondary); }
    .report-analytics-link { display:inline-flex; align-items:center; gap:var(--space-8); color:#536b5c; font-size:var(--text-secondary); font-weight:650; text-decoration:none; }
    .report-analytics-link svg { width:16px; height:16px; }
    .report-workbook { min-width:0; overflow:hidden; border:1px solid #d6e2da; border-radius:14px; background:#fff; box-shadow:0 4px 20px #173b2607; }
    .report-control-panel { margin:0; }
    .report-sheet-toolbar { display:flex; align-items:center; justify-content:space-between; gap:var(--space-16); padding:var(--space-16) var(--space-24); border-bottom:1px solid #e3eae5; }
    .report-sheet-title { display:flex; align-items:center; gap:var(--space-12); min-width:0; }
    .report-sheet-title > svg { width:32px; height:32px; padding:var(--space-8); box-sizing:content-box; border:1px solid #dce8df; border-radius:10px; background:#f2f8f4; color:#217547; flex-shrink:0; }
    .report-sheet-title-copy { min-width:0; }
    .report-type-select { width:min(280px, 100%); min-height:38px; margin-bottom:var(--space-4); font-size:var(--text-heading-sm)!important; font-weight:800; }
    .report-sheet-title small { display:block; max-width:620px; color:#718178; font-size:var(--text-caption); line-height:var(--line-body); }
    .report-export-actions { display:flex; align-items:center; flex:0 0 auto; gap:var(--space-8); }
    .report-tool-button { display:inline-flex; align-items:center; justify-content:center; gap:var(--space-8); min-height:40px; padding:var(--space-8) var(--space-12); border:1px solid #d5dfd8; border-radius:7px; color:#415b4b; background:#fff; font-size:var(--text-secondary); font-weight:700; white-space:nowrap; }
    .report-tool-button svg { width:16px; height:16px; }
    .report-tool-button:hover { border-color:#8bb49a; background:#f3f8f5; }
    .report-tool-button.is-primary { border-color:#1c6841; background:#1c6841; color:#fff; }
    .report-tool-button.is-primary:hover { background:#154f32; }
    .report-tool-button:disabled { cursor:wait; }
    .report-filter-bar { display:flex; flex-wrap:wrap; align-items:flex-end; gap:var(--space-12); padding:var(--space-16) var(--space-24); background:#fbfcfb; border-bottom:1px solid #dce6df; }
    .report-filter { flex:1 1 155px; max-width:240px; min-width:0; }
    .report-filter[hidden] { display:none!important; }
    .report-filter.is-short { flex-basis:115px; max-width:145px; }
    .report-filter-search { flex:2 1 260px; max-width:360px; }
    .report-column-options { display:grid; flex:1 1 100%; grid-template-columns:repeat(2,minmax(0,1fr)); gap:var(--space-12); }
    .report-column-options details { min-width:0; padding:var(--space-12) var(--space-16); border:1px solid #e0e9e3; border-radius:9px; background:#fff; color:#718178; font-size:var(--text-caption); }
    .report-column-options details:not([open]) > :not(summary) { display:none; }
    .report-column-options summary { display:flex; align-items:center; gap:var(--space-8); min-height:22px; color:#365b43; font-weight:750; cursor:pointer; }
    .report-column-options summary i { width:16px; height:16px; flex:0 0 auto; }
    .report-column-options details > span { display:block; margin-top:var(--space-8); color:#829087; }
    .report-column-options details > label { display:inline-flex; align-items:center; gap:var(--space-8); margin:var(--space-8) var(--space-12) 0 0; color:#52685a; }
    .report-column-options input[type="checkbox"] { width:16px; height:16px; margin:0; accent-color:#1c6841; cursor:pointer; }
    .report-visible-column-list { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:var(--space-8) var(--space-12); max-height:210px; margin-top:var(--space-12); padding:var(--space-12); overflow:auto; border:1px solid #e7eee9; border-radius:7px; background:#fbfdfb; }
    .report-visible-column-list label { display:flex; align-items:center; gap:var(--space-8); min-width:0; margin:0; color:#52685a; cursor:pointer; }
    .report-visible-column-list label span { overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
    .report-table [hidden] { display:none!important; }
    .report-control-panel > .report-date-feedback { margin:0; padding:var(--space-8) var(--space-24); background:#fbfcfb; border-bottom:1px solid #dce6df; }
    .report-filter > label { display:block; margin-bottom:var(--space-4); color:#6b7b70; font-size:var(--text-caption); font-weight:750; }
    #reportForm :is(.form-select,.form-control) { min-height:40px; padding-block:var(--space-8); border:1px solid #d6e1d9; border-radius:6px; background-color:#fff; font-size:var(--text-secondary); color:#294333; }
    #reportForm :is(.form-select,.form-control):focus { border-color:#549770; box-shadow:0 0 0 3px #28774b14; }
    .report-reset { display:inline-flex; align-items:center; justify-content:center; gap:var(--space-4); min-height:40px; padding:var(--space-8); color:#708175; text-decoration:none; font-size:var(--text-caption); }
    .report-reset svg { width:14px; height:14px; }
    .report-fallback { padding:var(--space-12); }
    .report-preview-header { display:flex; align-items:center; justify-content:space-between; gap:var(--space-16); padding:var(--space-16) var(--space-24); }
    .report-preview-header h2 { margin:0 0 var(--space-4); color:#263c2f; font-size:var(--text-heading-sm); font-weight:800; }
    .report-preview-header p { margin:0; color:#7b897f; font-size:var(--text-caption); }
    .report-preview-header p > span { padding-inline:var(--space-8); color:#b1beb5; }
    .report-summary { display:flex; flex-direction:column; align-items:flex-end; gap:var(--space-4); flex-shrink:0; }
    .report-summary span { color:#7b8b80; font-size:var(--text-caption); }
    .report-summary strong { color:#216540; font-size:var(--text-heading-md); font-weight:800; font-variant-numeric:tabular-nums; }
    .report-sheet-grid { max-height:65dvh; overflow:auto; border-block:1px solid #d6e2da; scrollbar-width:thin; }
    .report-sheet-grid:focus-visible { outline:2px solid #74a487; outline-offset:-2px; }
    .report-table { width:100%; min-width:680px; border-collapse:separate; border-spacing:0; color:#34493c; font-size:var(--text-secondary); }
    .report-table th,.report-table td { min-width:128px; padding:var(--space-8) var(--space-12); border-right:1px solid #e2e8e3; border-bottom:1px solid #e2e8e3; vertical-align:top; line-height:var(--line-body); white-space:nowrap; overflow-wrap:normal; word-break:normal; }
    .report-table thead { position:sticky; top:0; z-index:3; }
    .report-table thead th { background:#eef3ef; color:#526959; font-size:var(--text-caption); font-weight:750; white-space:nowrap; }
    .report-table tbody tr:nth-child(even) td { background:#fbfdfb; }
    .report-table tbody tr:hover td { background:#edf6ef; }
    .report-table tbody tr[data-report-row] { cursor:pointer; }
    .report-table tbody tr[data-report-row]:focus-visible { outline:3px solid #72a687; outline-offset:-3px; }
    .report-table .report-row-number { position:sticky; left:0; z-index:1; width:42px; min-width:42px; padding-inline:var(--space-8); background:#f1f5f2; color:#8b9b90; text-align:center; font-size:var(--text-caption); font-weight:500; }
    .report-table thead .report-row-number { z-index:4; }
    .report-table .is-numeric { text-align:right; white-space:nowrap; font-variant-numeric:tabular-nums; }
    .report-table :is(th,td):is([data-column="tier"],[data-column="unit"]) { min-width:96px; }
    .report-table td:is([data-column="purpose"],[data-column="item"],[data-column="specifications"],[data-column="remarks"],[data-column="device"],[data-column="action"]) { width:280px; min-width:240px; max-width:380px; white-space:normal; overflow-wrap:anywhere; }
    .report-table td[data-column="specifications"] { width:360px; min-width:320px; }
    .report-table .report-empty { padding:var(--space-32) var(--space-16); text-align:center; color:#8c9c90; }
    .report-empty > svg { display:block; width:32px; height:32px; margin:0 auto var(--space-12); color:#a6b8ac; }
    .report-empty strong,.report-empty span { display:block; margin-block:var(--space-4); }
    .report-empty strong { color:#59715f; font-weight:700; }
    .report-sheet-footer { display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:var(--space-12); padding:var(--space-12) var(--space-16); color:#849489; font-size:var(--text-caption); }
    .report-sheet-footer > span:first-child { color:#5d7665; font-weight:650; }
    .report-sheet-footer .pagination { margin:0; }
    .report-sheet-footer nav > .d-none { gap:var(--space-12); }
    .report-sheet-footer nav p { display:none; }
    .report-data-notes { padding:var(--space-12) var(--space-16); border-top:1px solid #e6ede8; color:#7a8d7f; font-size:var(--text-caption); }
    .report-data-notes summary { width:fit-content; cursor:pointer; }
    .report-data-notes p { margin:var(--space-8) 0 0; }
    .report-row-modal { overflow:hidden; border:1px solid #dce8df; border-radius:14px; box-shadow:0 20px 60px #102b1b30; }
    .report-row-modal .modal-header { align-items:flex-start; padding:var(--space-24); border-bottom:1px solid #e6ede8; }
    .report-row-modal .modal-title { margin-top:var(--space-4); color:#24392e; font-size:var(--text-heading-md); font-weight:800; }
    .report-row-modal-eyebrow { color:#41835a; font-size:var(--text-caption); font-weight:800; letter-spacing:var(--tracking-label); text-transform:uppercase; }
    .report-row-modal-hint { margin:0 0 var(--space-16); color:#718178; font-size:var(--text-secondary); }
    .report-row-detail-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:var(--space-8) var(--space-12); margin:0; }
    .report-row-detail-grid > div { min-width:0; padding:var(--space-12); border:1px solid #e7eee9; border-radius:8px; background:#fbfdfb; }
    .report-row-detail-grid dt { margin-bottom:var(--space-4); color:#718178; font-size:var(--text-caption); font-weight:750; }
    .report-row-detail-grid dd { margin:0; color:#293f32; font-size:var(--text-secondary); overflow-wrap:anywhere; }
    .report-detail-section { margin-top:var(--space-24); }
    .report-detail-section h3 { margin:0 0 var(--space-12); color:#344b3b; font-size:var(--text-heading-sm); font-weight:800; }
    .report-detail-workflow { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:var(--space-8); margin:0; padding:0; list-style:none; }
    .report-detail-workflow-step { display:grid; grid-template-columns:minmax(0,1fr) auto; gap:var(--space-4) var(--space-8); padding:var(--space-12); border:1px solid #e3ebe5; border-radius:8px; background:#fbfdfb; }
    .report-detail-workflow-step strong { color:#344b3b; font-size:var(--text-secondary); }
    .report-detail-workflow-step > span { align-self:start; padding:2px 7px; border-radius:999px; background:#edf1ee; color:#65746a; font-size:11px; font-weight:800; text-transform:capitalize; }
    .report-detail-workflow-step small { grid-column:1/-1; color:#718178; overflow-wrap:anywhere; }
    .report-detail-workflow-step.is-completed > span { background:#e4f3e9; color:#237043; }
    .report-detail-workflow-step.is-current > span,.report-detail-workflow-step.is-clarification > span { background:#fff2d8; color:#936109; }
    .report-detail-workflow-step.is-rejected > span { background:#fde9e7; color:#a93227; }
    .report-detail-items-wrap { overflow:auto; border:1px solid #e3ebe5; border-radius:8px; }
    .report-detail-items { width:100%; min-width:560px; border-collapse:collapse; color:#34493c; font-size:var(--text-secondary); }
    .report-detail-items th,.report-detail-items td { padding:var(--space-8) var(--space-12); border-bottom:1px solid #e8eee9; text-align:right; vertical-align:top; }
    .report-detail-items th:first-child,.report-detail-items td:first-child { width:55%; text-align:left; }
    .report-detail-items thead th { background:#f3f7f4; color:#64756a; font-size:var(--text-caption); }
    .report-detail-items td:first-child strong,.report-detail-items td:first-child small { display:block; }
    .report-detail-items td:first-child small { margin-top:var(--space-4); color:#78877e; white-space:normal; }
    .report-detail-items tfoot th { border-bottom:0; color:#253d2e; font-weight:800; }
    .report-detail-timeline { position:relative; display:grid; gap:0; margin:0; padding:0; list-style:none; }
    .report-detail-timeline-event { position:relative; display:grid; grid-template-columns:18px minmax(0,1fr); gap:var(--space-12); padding:0 0 var(--space-20); }
    .report-detail-timeline-event:not(:last-child)::before { position:absolute; top:15px; bottom:0; left:7px; width:2px; background:#dce9df; content:""; }
    .report-detail-timeline-marker { z-index:1; width:16px; height:16px; margin-top:2px; border:4px solid #e2f0e6; border-radius:50%; background:#2f8050; }
    .report-detail-timeline-heading { display:flex; flex-wrap:wrap; justify-content:space-between; gap:var(--space-4) var(--space-12); }
    .report-detail-timeline-heading strong { color:#2f4938; }
    .report-detail-timeline-heading time,.report-detail-timeline-event p { color:#78877e; font-size:var(--text-caption); }
    .report-detail-timeline-event p { margin:var(--space-4) 0 0; overflow-wrap:anywhere; }
    .report-detail-timeline-event .report-detail-remarks { padding:var(--space-8) var(--space-12); border-left:3px solid #d9e7dc; background:#f7faf7; color:#53665a; }
    .report-detail-timeline-event .report-detail-signature { color:#267246; font-weight:700; }
    .report-row-modal .modal-footer { padding:var(--space-12) var(--space-24); border-top:1px solid #e6ede8; }
    .report-tool-button:focus-visible,.report-reset:focus-visible,.report-analytics-link:focus-visible,.report-type-select:focus-visible { outline:3px solid #89b39a; outline-offset:2px; }
    .pdf-generation-modal { border-radius:18px!important; }
    .pdf-generation-modal .modal-body { padding:var(--space-32) var(--space-24); }
    .pdf-generation-spinner { width:56px; height:56px; margin:0 auto var(--space-16); border:5px solid #dcebe2; border-top-color:#187044; border-radius:50%; animation:pdf-generation-spin .72s linear infinite; }
    .pdf-generation-error { width:56px; height:56px; display:grid; place-items:center; margin:0 auto var(--space-16); border-radius:17px; background:#feeceb; color:#b42318; }
    .pdf-generation-error svg { width:27px; height:27px; }
    .pdf-generation-eyebrow { color:#218653; font-size:var(--text-caption); font-weight:800; letter-spacing:var(--tracking-label); text-transform:uppercase; }
    .pdf-generation-modal h5 { margin:var(--space-4) 0 var(--space-8); color:#1d3025; font-weight:800; }
    .pdf-generation-modal p { margin:0; color:#6d7d74; font-size:var(--text-body); line-height:var(--line-body); }
    @keyframes pdf-generation-spin { to { transform:rotate(360deg); } }
    @media(max-width:767px) { .report-page-heading { align-items:flex-start; margin-bottom:var(--space-16); }.report-analytics-link { font-size:var(--text-caption); }.report-analytics-link svg { display:none; }.report-sheet-toolbar { align-items:flex-start; flex-direction:column; padding:var(--space-16); }.report-sheet-title > svg { display:none; }.report-type-select { width:min(100%, 360px); }.report-export-actions { width:100%; }.report-export-actions .report-tool-button { flex:1; }.report-filter-bar { padding:var(--space-12) var(--space-16); gap:var(--space-8); }.report-filter,.report-filter.is-short,.report-filter-search { flex:1 1 140px; max-width:none; }.report-column-options { grid-template-columns:1fr; }.report-visible-column-list { grid-template-columns:repeat(2,minmax(0,1fr)); }.report-preview-header { align-items:flex-start; padding:var(--space-16); }.report-summary { max-width:40%; }.report-summary span { text-align:right; }.report-page-summary { display:none; }.report-sheet-grid { max-height:none; overflow:visible; border:0; }.report-table { display:block; width:100%; min-width:0; }.report-table thead { display:none; }.report-table tbody { display:grid; gap:var(--space-12); padding:var(--space-12); }.report-table tbody tr { display:block; overflow:hidden; border:1px solid #dfe9e2; border-radius:10px; background:#fff; box-shadow:0 2px 8px #173b260a; }.report-table tbody tr:hover td { background:#f5faf6; }.report-table .report-row-number { display:none; }.report-table tbody td { display:grid; grid-template-columns:minmax(100px,34%) minmax(0,1fr); align-items:start; gap:var(--space-12); width:100%; min-width:0; max-width:none; padding:var(--space-8) var(--space-12); border-right:0; white-space:normal; text-align:left; overflow-wrap:anywhere; }.report-table tbody td::before { content:attr(data-label); color:#819087; font-size:var(--text-caption); font-weight:800; text-align:left; text-transform:uppercase; }.report-table tbody td.is-numeric { text-align:left; }.report-row-detail-grid,.report-detail-workflow { grid-template-columns:1fr; }.report-row-modal .modal-header { padding:var(--space-16); }.report-row-modal .modal-footer { padding:var(--space-12) var(--space-16); }.report-detail-section { margin-top:var(--space-16); }.report-detail-section h3 { font-size:var(--text-body); }.report-detail-timeline-heading { align-items:flex-start; flex-direction:column; } }
    @media(prefers-reduced-motion:reduce) { .pdf-generation-spinner { animation-duration:1.6s; } }
</style>
@endPushOnce
