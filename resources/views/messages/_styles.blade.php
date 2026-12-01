<style>
/* ============================================================
   MESSAGING — PICKER & FORM STYLES
   ============================================================ */
.f-row{margin-bottom:16px}
.f-row>label{display:block;font-size:.78rem;font-weight:700;color:var(--muted);margin-bottom:6px;text-transform:uppercase;letter-spacing:.04em}
.f-input{
  width:100%;padding:11px 14px;border:1px solid var(--line-strong);
  border-radius:10px;background:var(--card);color:var(--ink);
  font:inherit;font-size:.92rem;outline:0;
  transition:border-color .2s,box-shadow .2s;
}
.f-input:focus{border-color:var(--brand-gold);box-shadow:0 0 0 3px rgba(212,175,55,.15)}
.f-input::placeholder{color:var(--muted)}
textarea.f-input{resize:vertical;min-height:130px;line-height:1.55}
input.file{padding:9px 12px;font-size:.86rem}

/* Chip row (selected users) */
.chip-row{display:flex;flex-wrap:wrap;gap:6px;min-height:0}

/* Picker buttons ("pick" = item in results, or chip above) */
.pick{
  display:inline-flex;align-items:center;gap:6px;
  padding:8px 12px;border-radius:999px;
  background:var(--bg-tint);border:1px solid var(--line-strong);
  color:var(--ink);font:inherit;font-size:.82rem;font-weight:600;
  cursor:pointer;transition:all .18s var(--ease);text-align:left;
}
.pick:hover{background:var(--card);border-color:var(--brand-gold)}

.pick-list{
  margin-top:8px;padding:6px;border-radius:12px;
  border:1px solid var(--line-strong);background:var(--card);
  box-shadow:var(--shadow-md);
  display:flex;flex-direction:column;gap:2px;
}
.pick-list[hidden]{display:none}
.pick-list .pick{border-radius:8px;padding:9px 12px;width:100%;border-color:transparent;background:transparent}
.pick-list .pick:hover{background:var(--bg-tint);border-color:transparent}
.pick-list .empty{padding:14px;text-align:center;color:var(--muted);font-size:.82rem}

/* Send button */
#msgForm>button[type=submit]{
  display:inline-flex;align-items:center;gap:8px;margin-top:8px;
  padding:11px 22px;border-radius:12px;font-weight:700;font-size:.9rem;
}
</style>