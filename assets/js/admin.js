(function(){
  var add=document.getElementById('agdseo-add-redirect');
  var table=document.getElementById('agdseo-redirect-table');
  if(!add||!table)return;
  var next=table.querySelectorAll('tbody tr').length;
  add.addEventListener('click',function(){
    var tbody=table.querySelector('tbody');
    var i='new_'+(next++);
    var row=document.createElement('tr');
    row.innerHTML='<td><input type="text" name="redirects['+i+'][source]" placeholder="/old-page"></td><td><input type="url" name="redirects['+i+'][target]" placeholder="https://example.com/new-page"></td><td><select name="redirects['+i+'][type]"><option value="301">301</option><option value="302">302</option><option value="307">307</option><option value="308">308</option><option value="410">410</option></select></td><td><label><input type="checkbox" name="redirects['+i+'][regex]" value="1"> Regex</label></td>';
    tbody.appendChild(row);
  });
})();
