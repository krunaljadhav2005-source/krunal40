(()=>{
 const $=(s,r=document)=>r.querySelector(s), $$=(s,r=document)=>[...r.querySelectorAll(s)];
 const sidebar=$('#sidebar'), menu=$('#menuToggle');
 menu?.addEventListener('click',()=>sidebar?.classList.toggle('open'));
 document.addEventListener('click',e=>{if(sidebar?.classList.contains('open')&&!sidebar.contains(e.target)&&!menu?.contains(e.target))sidebar.classList.remove('open')});
 $$('[data-open-record]').forEach(b=>b.addEventListener('click',()=>$('#recordModal')?.classList.add('open')));
 $$('[data-open-user]').forEach(b=>b.addEventListener('click',()=>$('#userModal')?.classList.add('open')));
 $$('[data-close-modal]').forEach(b=>b.addEventListener('click',()=>b.closest('.modal-backdrop')?.classList.remove('open')));
 $$('.modal-backdrop').forEach(m=>m.addEventListener('click',e=>{if(e.target===m)m.classList.remove('open')}));
 const search=$('#recordSearch');
 search?.addEventListener('input',()=>{const q=search.value.toLocaleLowerCase();let n=0;$$('#recordsTable tbody tr').forEach(tr=>{const show=tr.innerText.toLocaleLowerCase().includes(q);tr.hidden=!show;if(show)n++});const c=$('#visibleCount');if(c)c.textContent=n;const f=$('#footerCount');if(f)f.textContent=n;});
 $$('.alert-close').forEach(b=>b.addEventListener('click',()=>b.parentElement.remove()));
 const chartData=window.CAMPUSONE_CHART_DATA;
 const canvas=$('#recordsChart');
 if(canvas&&window.Chart&&Array.isArray(chartData)){
   const labels=chartData.map(x=>x.label), values=chartData.map(x=>x.count);
   new Chart(canvas,{type:'bar',data:{labels,datasets:[{data:values,backgroundColor:['#5477e8','#8b74df','#37b9b0','#e9b45d','#6e9ddf','#56b8cf'],borderRadius:7,borderSkipped:false,maxBarThickness:24}]},options:{maintainAspectRatio:false,plugins:{legend:{display:false},tooltip:{backgroundColor:'#18264d',padding:10,displayColors:false}},scales:{x:{grid:{display:false},ticks:{color:'#8d98ad',font:{family:'Plus Jakarta Sans',size:8},maxRotation:45,minRotation:0}},y:{beginAtZero:true,ticks:{precision:0,color:'#9aa4b7',font:{size:8}},grid:{color:'#edf0f6'}}}}});
 }
})();
