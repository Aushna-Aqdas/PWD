<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        </h2>
    </x-slot>

    @section('content')

        <meta charset="UTF-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous"/>
        <script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4sF0xIM+B07jRM" crossorigin="anonymous"></script>

        <style>
            .page-wrapper { width: 100%; max-width: 100%; margin: 30px 0; padding: 0 30px; box-sizing: border-box; }
            .ops-header {
                background: linear-gradient(135deg, #1a3a5c, #2563a8);
                color: white;
                border-radius: 12px 12px 0 0;
                padding: 18px 24px 0 24px;
            }
            .ops-header h4 { margin: 0 0 14px 0; font-family: 'Segoe UI'; font-weight: 700; font-size: 18px; }
            .ops-header .nav-tabs { border-bottom: none; flex-wrap: nowrap; overflow-x: auto; }
            .ops-header .nav-tabs .nav-link {
                color: rgba(255,255,255,0.7);
                border: none;
                border-radius: 8px 8px 0 0;
                padding: 8px 20px;
                font-family: 'Segoe UI';
                font-size: 13px;
                font-weight: 600;
                background: rgba(0,0,0,0.2);
                margin-right: 3px;
                white-space: nowrap;
            }
            .ops-header .nav-tabs .nav-link:hover  { color: white; background: rgba(0,0,0,0.35); }
            .ops-header .nav-tabs .nav-link.active  { background: white; font-weight: 700; color: #1a3a5c; }

            .ops-body {
                background: white;
                border-radius: 0 0 12px 12px;
                box-shadow: 0 4px 20px rgba(0,0,0,0.1);
                padding: 26px;
            }
            .warn-blue   { background: #e8f0fe; border-left: 5px solid #2563a8; border-radius: 6px; padding: 11px 15px; margin-bottom: 20px; font-size: 13px; color: #1a3a5c; }
            .warn-red    { background: #fee2e2; border-left: 5px solid #dc3545; border-radius: 6px; padding: 11px 15px; margin-bottom: 20px; font-size: 13px; color: #721c24; }
            .mono-textarea { font-family: 'Courier New', monospace; font-size: 13px; border: 2px solid #2d3748; border-radius: 8px; resize: vertical; width: 100%; padding: 10px;background: #1e2530; color: #e6e6e6; caret-color: #4fd1c5; }
            .mono-textarea::placeholder { color: #6b7785;}
            .mono-textarea:focus { border-color: #2563a8; box-shadow: 0 0 0 3px rgba(37,99,168,0.12); outline: none; }
            .mono-input { font-family: 'Courier New', monospace; font-size: 13px; border: 2px solid #dee2e6; border-radius: 8px; padding: 8px; }
            .mono-input:focus { border-color: #2563a8; box-shadow: 0 0 0 3px rgba(37,99,168,0.25); outline: none;background: #1a2029; }
            .section-label { font-size: 12px; font-weight: 700; color: #495057; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 7px; }
            hr.div { border: none; border-top: 1px solid #e9ecef; margin: 18px 0; }
            .result-alert { border-radius: 8px; padding: 13px 16px; font-size: 13px; margin-top: 14px; }
            .result-danger { background: #f8d7da; border-left: 5px solid #dc3545; color: #721c24; }
            .result-success { background: #d4edda; border-left: 5px solid #28a745; color: #155724; }
            .cond-row { display:flex; gap:8px; margin-bottom:8px; align-items:center; }
            .results-wrap { max-height: 500px; overflow: auto; margin-top: 16px; border-radius: 8px; border: 1px solid #e9ecef; }
            #resultsTable { border-collapse: collapse; width: 100%; font-size: 13px; }
            #resultsTable th { border: 1px solid #ddd; padding: 8px 10px; background: #f0f2f5; position: sticky; top: 0; }
            #resultsTable td { border: 1px solid #ddd; padding: 6px 10px; }

            /* SQL editor autocomplete */
            .editor-wrap { position: relative; }
           .ac-dropdown {
              position: absolute; z-index: 50; left: 0; right: 0; top: 100%;
              background: #1e2530;
              border: 1px solid #2d3748;
              border-top: none;
              border-radius: 0 0 8px 8px;
              max-height: 220px; overflow-y: auto;
              box-shadow: 0 6px 14px rgba(0,0,0,0.35);
              display: none;
          }
          .ac-item {padding: 7px 12px;font-family: 'Courier New', monospace;font-size: 13px;cursor: pointer;display:flex; justify-content:space-between;color: #e6e6e6;}
          .ac-item:hover, .ac-item.active {background: #2a3441;}
          .ac-item .ac-badge {font-size: 10px; text-transform: uppercase; color: #8b98a9; font-weight: 700;}

            .action-tabs { display:flex; gap:6px; margin-bottom:16px; }
            .action-tab { padding:6px 16px; border-radius:6px; font-size:12px; font-weight:700; cursor:pointer; border:2px solid #dee2e6; background:#f8f9fa; color:#495057; }
            .action-tab.active { border-color:#2563a8; background:#e8f0fe; color:#1a3a5c; }
            .action-tab.active[data-action="delete"] { border-color:#dc3545; background:#fee2e2; color:#721c24; }
            .action-tab.active[data-action="update"] { border-color:#e0a800; background:#fff8e1; color:#7a5c00; }
        </style>

        <div class="container-fluid px-0">
        <div class="page-wrapper">

            <div class="ops-header">
                <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:14px;">
                    <h4 style="margin:0;">🗄️ Database Query Viewer <small style="font-weight:400; opacity:0.75; font-size:12px;">(Read / Write / DDL access)</small></h4>
                </div>
                <ul class="nav nav-tabs" id="qvTabs" role="tablist">
                    <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#raw-panel" role="tab" onclick="switchTab('raw', this); return false;">📝 Raw SQL</a></li>
                    <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#filter-panel" role="tab" onclick="switchTab('filter', this); return false;">🔍 Simple Filter</a></li>
                </ul>
            </div>

            <div class="ops-body">
            <div class="tab-content" id="qvTabsContent">

                {{-- RAW SQL PANEL --}}
                <div id="raw-panel" class="tab-pane fade show active" role="tabpanel">
                    <div class="warn-blue">📝 <strong>Raw SQL:</strong> <code>SELECT</code> / <code>SHOW</code> / <code>DESCRIBE</code> / <code>EXPLAIN</code> / <code>INSERT</code> / <code>UPDATE</code> / <code>DELETE</code> / <code>REPLACE</code> / <code>DROP</code> / <code>ALTER</code> / <code>CREATE</code> / <code>RENAME</code> allowed. <code>UPDATE</code> / <code>DELETE</code> must add a <code>WHERE</code> clause. <code>UPDATE</code> / <code>DELETE</code> / <code>REPLACE</code> / <code>DROP</code> / <code>ALTER</code> / <code>CREATE</code> / <code>RENAME</code> all require confirmation before running — the last group changes table structure and can't be undone, so double-check the SQL before confirming. Typing table names and column names shows suggestions (Ctrl+Space).</div>

                      <div class="editor-wrap" style="flex:1; min-width:0;">
                          <label class="section-label">SQL Query</label>
                          <textarea id="rawSql" class="mono-textarea" style="height:140px;" placeholder="SELECT * FROM users WHERE city = 'Lahore'" autocomplete="off" spellcheck="false"></textarea>
                          <div id="acDropdown" class="ac-dropdown"></div>
                      </div>

                    <div style="flex:0 0 auto; display:flex; gap:8px; margin-top:24px;">
                      <button class="btn btn-primary btn-sm" onclick="runRawQuery()">▶ Run Query</button>
                      <button class="btn btn-warning btn-sm" onclick="exportExcel('raw')">⬇ Export to Excel</button>
                      <button class="btn btn-outline-secondary btn-sm" onclick="exportSql('raw')">⬇ Export as SQL (.sql)</button>
                  </div>
                </div>

                {{-- SIMPLE FILTER PANEL --}}
                <div id="filter-panel" class="tab-pane fade" role="tabpanel">
                    <div class="warn-blue">🔍 <strong>Simple Filter:</strong> table, action aur filters .</div>

                    <div class="action-tabs">
                        <div class="action-tab active" data-action="select" onclick="setFilterAction('select')">🔎 Select</div>
                        <div class="action-tab" data-action="update" onclick="setFilterAction('update')">✏️ Update</div>
                        <div class="action-tab" data-action="delete" onclick="setFilterAction('delete')">🗑️ Delete</div>
                    </div>

                    <div class="form-group">
                        <label class="section-label">Table</label>
                        <select id="tableSelect" class="form-control mono-input" style="max-width:320px;" onchange="onTableChange()">
                            @foreach($tables as $t)
                                <option value="{{ $t }}">{{ $t }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group" id="columnsGroup">
                        <label class="section-label">Columns <small class="text-muted text-lowercase font-weight-normal">(Empty)</small></label>
                        <input type="text" id="columnsInput" class="form-control mono-input" list="colDatalist" placeholder="e.g. id, name, email" style="max-width:320px;">
                        <datalist id="colDatalist"></datalist>
                    </div>

                    <div class="form-group" id="setGroup" style="display:none;">
                        <label class="section-label">Set Values <small class="text-muted text-lowercase font-weight-normal">(update)</small></label>
                        <div id="setFields"></div>
                        <button class="btn btn-secondary btn-sm" onclick="addSetField()">+ Set Column</button>
                    </div>

                    <div class="form-group">
                        <label class="section-label">Filters <span id="filtersRequiredHint" class="text-muted text-lowercase font-weight-normal" style="display:none;">(must for update/delete)</span> <small class="text-muted text-lowercase font-weight-normal">(Optional for select)</small></label>
                        <div id="conditions"></div>
                        <button class="btn btn-secondary btn-sm" onclick="addCondition()">+ Add Filter</button>
                    </div>

                    <hr class="div"/>
                    <div class="d-flex justify-content-between">
                        <div></div>
                        <div style="display:flex; gap:8px;">
                            <button class="btn btn-primary btn-sm" id="filterRunBtn" onclick="runFilterQuery()">▶ Run Query</button>
                            <button class="btn btn-warning btn-sm" onclick="exportExcel('filter')">⬇ Export to Excel</button>
                            <button class="btn btn-outline-secondary btn-sm" onclick="exportSql('filter')">⬇ Export as SQL (.sql)</button>
                        </div>
                    </div>
                </div>

                <div id="errorBox"></div>
                <div id="rowCountBox" style="font-size:13px; color:#495057; margin-top:10px; font-weight:600;"></div>
                <div class="results-wrap">
                    <table id="resultsTable"></table>
                </div>

            </div>
            </div>

        </div>
        </div>

<script>
const csrfToken = '{{ csrf_token() }}';
const runUrl = '{{ route("db-query-viewer.run") }}';
const exportUrl = '{{ route("db-query-viewer.export") }}';
const exportSqlUrl = '{{ route("db-query-viewer.export-sql") }}';
const schemaMap = @json($schemaMap); // { table: [columns...] }
const tableNames = Object.keys(schemaMap);
let lastSql = '';
let filterAction = 'select';

function switchTab(tab, btn) {
  document.querySelectorAll('#qvTabs .nav-link').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  document.getElementById('raw-panel').classList.toggle('show', tab === 'raw');
  document.getElementById('raw-panel').classList.toggle('active', tab === 'raw');
  document.getElementById('filter-panel').classList.toggle('show', tab === 'filter');
  document.getElementById('filter-panel').classList.toggle('active', tab === 'filter');
}

function showError(msg) {
  document.getElementById('errorBox').innerHTML = msg
    ? `<div class="result-alert result-danger">${msg}</div>` : '';
}

function showSuccess(msg) {
  document.getElementById('errorBox').innerHTML = msg
    ? `<div class="result-alert result-success">${msg}</div>` : '';
}

function renderResults(columns, rows) {
  const table = document.getElementById('resultsTable');
  const rowCountBox = document.getElementById('rowCountBox');

  if (!columns.length) {
    table.innerHTML = '<tr><td class="p-3 text-muted">No results found.</td></tr>';
    rowCountBox.textContent = '0 rows fetched.';
    return;
  }

  rowCountBox.textContent = rows.length === 1 ? '1 row fetched.' : `${rows.length.toLocaleString('en-US')} rows fetched.`;

  let html = '<tr>' + columns.map(c => `<th>${c}</th>`).join('') + '</tr>';
  rows.forEach(r => {
    html += '<tr>' + columns.map(c => `<td>${r[c] ?? ''}</td>`).join('') + '</tr>';
  });

  table.innerHTML = html;
}

function clearResults() {
  document.getElementById('resultsTable').innerHTML = '';
  document.getElementById('rowCountBox').textContent = '';
}

// Extract the leading SQL verb for confirm-dialog wording. Covers the
// destructive / irreversible statement types that now require a
// confirmation round trip: UPDATE, DELETE, REPLACE, DROP, ALTER,
// CREATE, RENAME.
function detectVerb(sql) {
  const m = sql.match(/^\s*(DELETE|UPDATE|REPLACE|DROP|ALTER|CREATE|RENAME)\b/i);
  return m ? m[1].toUpperCase() : 'UPDATE';
}

// Schema-changing verbs get a stronger warning than row-level writes,
// since there's no "undo" for a dropped/altered table the way there is
// (in principle) for restoring rows from a backup.
const SCHEMA_VERBS = ['DROP', 'ALTER', 'CREATE', 'RENAME'];

// ---------------- Raw SQL: run + write confirmation ----------------

async function runRawQuery(confirm = false) {
  showError('');
  const sql = document.getElementById('rawSql').value.trim();
  if (!sql) { showError('First write a query.'); return; }

  const body = new URLSearchParams();
  body.append('mode', 'raw');
  body.append('sql', sql);
  if (confirm) body.append('confirm', '1');

  const res = await fetch(runUrl, {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded', 'X-CSRF-TOKEN': csrfToken},
    body
  });
  const data = await res.json();

  if (!data.success) {
    if (data.requires_confirm) {
      const verb = detectVerb(sql);
      const msg = SCHEMA_VERBS.includes(verb)
        ? `⚠️ this ${verb} query database schema permanently change/remove.Not undo. Confirm ?`
        : `⚠️ this ${verb} query remove/change  data according to the conditions?`;
      if (window.confirm(msg)) {
        return runRawQuery(true);
      }
      return;
    }
    showError(data.error);
    return;
  }

  lastSql = data.sql;

  if (data.type === 'write') {
    clearResults();
    showSuccess(`✅ Run Query. ${data.affected} row(s) affected.`);
    return;
  }

  renderResults(data.columns, data.rows);
}

// ---------------- Filter builder ----------------

function setFilterAction(action) {
  filterAction = action;
  document.querySelectorAll('.action-tab').forEach(t => t.classList.toggle('active', t.dataset.action === action));

  document.getElementById('columnsGroup').style.display = action === 'select' ? '' : 'none';
  document.getElementById('setGroup').style.display = action === 'update' ? '' : 'none';
  document.getElementById('filtersRequiredHint').style.display = action === 'select' ? 'none' : '';

  const btn = document.getElementById('filterRunBtn');
  if (action === 'select') { btn.className = 'btn btn-primary btn-sm'; btn.textContent = '▶ Run Query'; }
  if (action === 'update') { btn.className = 'btn btn-warning btn-sm'; btn.textContent = '✏️ Update Rows'; }
  if (action === 'delete') { btn.className = 'btn btn-danger btn-sm'; btn.textContent = '🗑️ Delete Rows'; }
}

function onTableChange() {
  const table = document.getElementById('tableSelect').value;
  const cols = schemaMap[table] || [];
  document.getElementById('colDatalist').innerHTML = cols.map(c => `<option value="${c}">`).join('');
  document.querySelectorAll('.cond-col-list, .set-col-list').forEach(dl => {
    dl.innerHTML = cols.map(c => `<option value="${c}">`).join('');
  });
}

function addCondition() {
  const table = document.getElementById('tableSelect').value;
  const cols = schemaMap[table] || [];
  const listId = 'condCols_' + Math.random().toString(36).slice(2);
  const div = document.createElement('div');
  div.className = 'cond-row';
  div.innerHTML = `
    <input type="text" placeholder="column" class="cond-col mono-input" list="${listId}" style="flex:1;">
    <datalist id="${listId}" class="cond-col-list">${cols.map(c => `<option value="${c}">`).join('')}</datalist>
    <select class="cond-op mono-input" style="flex:1;">
      <option value="=">=</option><option value="!=">!=</option>
      <option value=">">&gt;</option><option value="<">&lt;</option>
      <option value=">=">&gt;=</option><option value="<=">&lt;=</option>
      <option value="LIKE">LIKE (contains)</option>
    </select>
    <input type="text" placeholder="value" class="cond-val mono-input" style="flex:1;">
    <button class="btn btn-outline-danger btn-sm" onclick="this.parentElement.remove()">✕</button>
  `;
  document.getElementById('conditions').appendChild(div);
}

function addSetField() {
  const table = document.getElementById('tableSelect').value;
  const cols = schemaMap[table] || [];
  const listId = 'setCols_' + Math.random().toString(36).slice(2);
  const div = document.createElement('div');
  div.className = 'cond-row';
  div.innerHTML = `
    <input type="text" placeholder="column" class="set-col mono-input" list="${listId}" style="flex:1;">
    <datalist id="${listId}" class="set-col-list">${cols.map(c => `<option value="${c}">`).join('')}</datalist>
    <span style="flex:0 0 auto; color:#6c757d;">=</span>
    <input type="text" placeholder="new value" class="set-val mono-input" style="flex:1;">
    <button class="btn btn-outline-danger btn-sm" onclick="this.parentElement.remove()">✕</button>
  `;
  document.getElementById('setFields').appendChild(div);
}

async function runFilterQuery(confirm = false) {
  showError('');
  const table = document.getElementById('tableSelect').value;
  const columns = document.getElementById('columnsInput').value.trim() || '*';
  const where = [...document.querySelectorAll('#conditions > div')].map(row => ({
    column: row.querySelector('.cond-col').value.trim(),
    operator: row.querySelector('.cond-op').value,
    value: row.querySelector('.cond-val').value
  })).filter(c => c.column);

  if (filterAction !== 'select' && where.length === 0) {
    showError(`${filterAction === 'update' ? 'Update' : 'Delete'} query requires at least one condition.`);
    return;
  }

  const body = new URLSearchParams();
  body.append('mode', 'filter');
  body.append('action', filterAction);
  body.append('table', table);
  body.append('columns', columns);
  if (confirm) body.append('confirm', '1');
  where.forEach((c, i) => {
    body.append(`where[${i}][column]`, c.column);
    body.append(`where[${i}][operator]`, c.operator);
    body.append(`where[${i}][value]`, c.value);
  });

  if (filterAction === 'update') {
    const setPairs = [...document.querySelectorAll('#setFields > div')].map(row => ({
      column: row.querySelector('.set-col').value.trim(),
      value: row.querySelector('.set-val').value
    })).filter(s => s.column);

    if (setPairs.length === 0) {
      showError('Atleast one "Set Values" field is required.');
      return;
    }
    setPairs.forEach((s, i) => {
      body.append(`set[${i}][column]`, s.column);
      body.append(`set[${i}][value]`, s.value);
    });
  }

  if (filterAction !== 'select' && !confirm) {
    const verb = filterAction === 'update' ? 'UPDATE' : 'DELETE';
    if (!window.confirm(`⚠️ ${verb} Matching query all data change according to the conditions?`)) {
      return;
    }
  }

  const res = await fetch(runUrl, {
    method: 'POST',
    headers: {'X-CSRF-TOKEN': csrfToken},
    body
  });
  const data = await res.json();

  if (!data.success) {
    if (data.requires_confirm) {
      return runFilterQuery(true);
    }
    showError(data.error);
    return;
  }

  lastSql = data.sql;

  if (data.type === 'write') {
    clearResults();
    showSuccess(`✅ Query run successfully. ${data.affected} row(s) affected.`);
    return;
  }

  renderResults(data.columns, data.rows);
}

function exportExcel(mode) {
  let sql = mode === 'raw' ? document.getElementById('rawSql').value.trim() : lastSql;
  if (!sql) { showError('First run a SELECT query.'); return; }
  if (!/^\s*(SELECT|SHOW|DESCRIBE)\s+/i.test(sql)) {
    showError('ONLY SELECT / SHOW / DESCRIBE results export.');
    return;
  }

  const form = document.createElement('form');
  form.method = 'POST';
  form.action = exportUrl;
  form.innerHTML = `
    <input type="hidden" name="_token" value="${csrfToken}">
    <input type="hidden" name="sql" value="${sql.replace(/"/g, '&quot;')}">
  `;
  document.body.appendChild(form);
  form.submit();
  document.body.removeChild(form);
}

function exportSql(mode) {
  let sql = mode === 'raw' ? document.getElementById('rawSql').value.trim() : lastSql;
  if (!sql) { showError('First run a SELECT query.'); return; }
  if (!/^\s*(SELECT|SHOW|DESCRIBE|WITH)\s+/i.test(sql)) {
    showError('ONLY SELECT / SHOW / DESCRIBE (or WITH ... SELECT) results export.');
    return;
  }

  const form = document.createElement('form');
  form.method = 'POST';
  form.action = exportSqlUrl;
  form.innerHTML = `
    <input type="hidden" name="_token" value="${csrfToken}">
    <input type="hidden" name="sql" value="${sql.replace(/"/g, '&quot;')}">
  `;
  document.body.appendChild(form);
  form.submit();
  document.body.removeChild(form);
}

// ---------------- Raw SQL editor: table/column autocomplete ----------------

const acDropdown = document.getElementById('acDropdown');
const rawSqlEl = document.getElementById('rawSql');
let acItems = [];
let acIndex = -1;

// keywords that usually precede a table name — extended to cover DDL
// verbs (DROP TABLE x, ALTER TABLE x, RENAME TABLE x) so autocomplete
// still suggests table names in those contexts.
const TABLE_CONTEXT_RE = /\b(FROM|JOIN|INTO|UPDATE|TABLE|DROP|ALTER|RENAME)\s+[A-Za-z0-9_]*$/i;

function getCurrentToken() {
  const pos = rawSqlEl.selectionStart;
  const text = rawSqlEl.value.slice(0, pos);
  const match = text.match(/[A-Za-z0-9_]*$/);
  return { token: match ? match[0] : '', start: pos - (match ? match[0].length : 0), end: pos, textBefore: text };
}

function buildSuggestions(textBefore, token) {
  const lower = token.toLowerCase();
  let candidates = [];

  if (TABLE_CONTEXT_RE.test(textBefore)) {
    candidates = tableNames.map(t => ({ label: t, type: 'table' }));
  } else {
    const referenced = tableNames.filter(t => new RegExp('\\b' + t + '\\b', 'i').test(textBefore));
    const colSet = new Set();
    const pool = referenced.length ? referenced : tableNames;
    pool.forEach(t => (schemaMap[t] || []).forEach(c => colSet.add(c)));
    candidates = [...colSet].map(c => ({ label: c, type: 'column' }));
    tableNames.forEach(t => candidates.push({ label: t, type: 'table' }));
  }

  if (!lower) return candidates.slice(0, 30);
  return candidates.filter(c => c.label.toLowerCase().startsWith(lower)).slice(0, 30);
}

function renderAc(suggestions) {
  acItems = suggestions;
  acIndex = -1;
  if (!suggestions.length) { acDropdown.style.display = 'none'; return; }
  acDropdown.innerHTML = suggestions.map((s, i) =>
    `<div class="ac-item" data-i="${i}" onclick="applyAcItem(${i})"><span>${s.label}</span><span class="ac-badge">${s.type}</span></div>`
  ).join('');
  acDropdown.style.display = 'block';
}

function applyAcItem(i) {
  const item = acItems[i];
  if (!item) return;
  const { start, end } = getCurrentToken();
  const val = rawSqlEl.value;
  rawSqlEl.value = val.slice(0, start) + item.label + val.slice(end);
  const newPos = start + item.label.length;
  rawSqlEl.setSelectionRange(newPos, newPos);
  acDropdown.style.display = 'none';
  rawSqlEl.focus();
}

rawSqlEl.addEventListener('input', () => {
  const { token, textBefore } = getCurrentToken();
  if (token.length === 0 && !TABLE_CONTEXT_RE.test(textBefore)) {
    acDropdown.style.display = 'none';
    return;
  }
  renderAc(buildSuggestions(textBefore, token));
});

rawSqlEl.addEventListener('keydown', (e) => {
  if ((e.ctrlKey || e.metaKey) && e.key === 'Enter') {
    e.preventDefault();
    acDropdown.style.display = 'none';
    runRawQuery();
    return;
  }

  if ((e.ctrlKey || e.metaKey) && e.key === '/') {
    e.preventDefault();
    toggleSqlComment(rawSqlEl);
    return;
  }

  if (acDropdown.style.display !== 'block') return;

  if (e.key === 'ArrowDown') {
    e.preventDefault();
    acIndex = Math.min(acIndex + 1, acItems.length - 1);
    highlightAc();
  } else if (e.key === 'ArrowUp') {
    e.preventDefault();
    acIndex = Math.max(acIndex - 1, 0);
    highlightAc();
  } else if (e.key === 'Enter' || e.key === 'Tab') {
    if (acIndex >= 0) {
      e.preventDefault();
      applyAcItem(acIndex);
    }
  } else if (e.key === 'Escape') {
    acDropdown.style.display = 'none';
  }
});
function toggleSqlComment(el) {
  const value = el.value;
  const start = el.selectionStart;
  const end = el.selectionEnd;

  const lineStart = value.lastIndexOf('\n', start - 1) + 1;
  let lineEnd = value.indexOf('\n', end);
  if (lineEnd === -1) lineEnd = value.length;

  const block = value.slice(lineStart, lineEnd);
  const lines = block.split('\n');

  const allCommented = lines.every(l => l.trim() === '' || l.trimStart().startsWith('-- '));

  const newLines = lines.map(l => {
    if (allCommented) return l.replace(/^(\s*)-- ?/, '$1');
    return l.trim() === '' ? l : '-- ' + l;
  });

  const newBlock = newLines.join('\n');
  el.value = value.slice(0, lineStart) + newBlock + value.slice(lineEnd);

  el.selectionStart = lineStart;
  el.selectionEnd = lineStart + newBlock.length;
  el.focus();
}

function highlightAc() {
  [...acDropdown.children].forEach((el, i) => el.classList.toggle('active', i === acIndex));
  const active = acDropdown.children[acIndex];
  if (active) active.scrollIntoView({ block: 'nearest' });
}

document.addEventListener('click', (e) => {
  if (e.target !== rawSqlEl && !acDropdown.contains(e.target)) {
    acDropdown.style.display = 'none';
  }
});

if (tableNames.length) onTableChange();
</script>
@endsection
</x-app-layout>