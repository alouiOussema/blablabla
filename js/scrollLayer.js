/*function initScrollLayer() {
  var wndo = new dw_scrollObj('wn', 'lyr1', 't1');
  dw_scrollObj.GeckoTableBugFix('wn'); 
}*/

function initScrollLayer(elem_id, lyr_id, table_id) {
  var wndo = new dw_scrollObj(elem_id, lyr_id, table_id);
  dw_scrollObj.GeckoTableBugFix(elem_id); 
}