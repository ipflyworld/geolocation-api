'use strict';
function convertIP(input) {
  const value = String(input).trim();
  const decimal = /^(0|[1-9]\d{0,9})$/;
  if (decimal.test(value) && +value <= 4294967295) {
    return [24,16,8,0].map(n => (+value >>> n) & 255).join('.');
  }
  const parts = value.split('.');
  if (parts.length !== 4 || parts.some(p => !decimal.test(p) || +p > 255)) return null;
  return parts.reduce((n,p) => n * 256 + Number(p),0);
}
