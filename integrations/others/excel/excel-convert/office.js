'use strict';
const button = document.getElementById('go'), msg = document.getElementById('msg');
const key = document.getElementById('key');
function safeCell(value) {
  if (typeof value === 'number') return value;
  const text = String(value ?? '').slice(0,1024);
  return /^\s*[=+\-@]/.test(text) ? "'" + text : text;
}
async function processRange(ctx) {
  const token = key?.value.trim();
  if (key && !token) throw Error('Enter your API key');
  const range = ctx.workbook.getSelectedRange();
  range.load('rowCount,columnCount');
  await ctx.sync();
  const max = key ? 25 : 1000;
  if (range.columnCount !== 1 || range.rowCount > max) throw Error('Select one column with up to '+max+' rows');
  range.load('values');
  await ctx.sync();
  const rows = [key ? ['Input','Status',...fields] : ['Input','Converted']];
  const cache = new Map();
  let failed = 0;
  for (const [value] of range.values) {
    if (!key) {
      rows.push([value,convertIP(value) ?? 'Invalid input']);
      continue;
    }
    const ip = publicIP(value);
    if (!ip) { rows.push([value,'Invalid or non-public',...fields.map(() => '')]);continue; }
    msg.textContent = 'Working on row '+rows.length+' of '+range.rowCount;
    if (!cache.has(ip)) {
      try { cache.set(ip,await lookup(ip,token)); }
      catch (e) {
        if (!cache.size || /HTTP (401|403|429)/.test(e.message)) throw e;
        cache.set(ip,null);
      }
    }
    const data = cache.get(ip);
    if (!data) failed++;
    rows.push([value,data?'OK':'Unavailable',...fields.map(k => data?.[k.replace('.','_')] ?? '')]);
  }
  const sheet = ctx.workbook.worksheets.add();
  const result = sheet.getRangeByIndexes(0,0,rows.length,rows[0].length);
  result.values = rows.map(row => row.map(safeCell));
  result.getRow(0).format.font.bold = true;
  result.format.autofitColumns();
  sheet.activate();
  await ctx.sync();
  msg.textContent = 'New worksheet created'+(failed ? ' · '+failed+' unavailable' : '');
}
Office.onReady(info => {
  if (info.host !== Office.HostType.Excel) return;
  button.disabled = false;
  msg.textContent = '';
  button.onclick = async () => {
    button.disabled = true;
    try { await Excel.run(processRange); }
    catch (err) { msg.textContent = err.code ? 'Excel could not process the selected cells' : err.message; }
    finally { button.disabled = false; }
  };
});
