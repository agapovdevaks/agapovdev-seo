(function(){
  function val(id){var e=document.getElementById(id);return e?e.value.trim():'';}
  function text(id,v){var e=document.getElementById(id);if(e)e.textContent=v;}
  function update(){
    var title=val('agdseo-title'), desc=val('agdseo-description'), keys=val('agdseo-keyphrases');
    text('agdseo-title-count',title.length); text('agdseo-description-count',desc.length);
    text('agdseo-preview-title',title||document.title.replace(/‹.*$/,'').trim()); text('agdseo-preview-desc',desc);
    var list=document.getElementById('agdseo-analysis-list'); if(!list)return;
    var items=[]; var key=(keys.split(',')[0]||'').trim().toLowerCase();
    items.push([title.length>=30&&title.length<=65,'SEO title: '+title.length+' символов (ориентир 30–65).']);
    items.push([desc.length>=120&&desc.length<=170,'Description: '+desc.length+' символов (ориентир 120–170).']);
    if(key){items.push([title.toLowerCase().indexOf(key)!==-1,'Ключевая фраза '+(title.toLowerCase().indexOf(key)!==-1?'есть':'не найдена')+' в title.']);items.push([desc.toLowerCase().indexOf(key)!==-1,'Ключевая фраза '+(desc.toLowerCase().indexOf(key)!==-1?'есть':'не найдена')+' в description.']);}
    else items.push([false,'Добавь focus keyphrase для проверки в title и description.']);
    list.innerHTML=items.map(function(i){return '<li class="'+(i[0]?'good':'warn')+'">'+(i[0]?'✓ ':'• ')+i[1]+'</li>';}).join('');
  }
  ['agdseo-title','agdseo-description','agdseo-keyphrases'].forEach(function(id){var e=document.getElementById(id);if(e)e.addEventListener('input',update);}); update();
})();
