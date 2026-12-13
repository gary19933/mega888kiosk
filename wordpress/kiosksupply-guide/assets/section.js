(() => {
  'use strict';
  const root=document.querySelector('.ks-shell');
  if (!root) return;
  root.classList.add('ks-js');
  const toggle=root.querySelector('.ks-toggle');
  const menu=root.querySelector('.ks-nav');
  function setMenu(open) {
    toggle.setAttribute('aria-expanded',String(open));
    root.classList.toggle('ks-menu-open',open);
  }
  toggle.addEventListener('click',e=>{
    const open=toggle.getAttribute('aria-expanded')!=='true';
    setMenu(open);
    if (open && e.detail===0) menu.querySelector('a[href]')?.focus();
  });
  document.addEventListener('click',e=>{
    if (!toggle.contains(e.target)) setMenu(false);
  });
  document.addEventListener('keydown',e=>{
    if (e.key==='Escape' && root.classList.contains('ks-menu-open')) { setMenu(false); toggle.focus(); }
  });
  root.addEventListener('focusout',e=>{
    if (e.relatedTarget && !menu.contains(e.relatedTarget) && !toggle.contains(e.relatedTarget)) setMenu(false);
  });

  const list=root.querySelector('.ks-list');
  if (list) {
    const items=Array.from(list.children);
    const controls=document.createElement('div');
    controls.className='ks-tools';
    controls.innerHTML='<label class="ks-search"><svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" stroke="currentColor" fill="none" stroke-width="1.8" stroke-linecap="round"><circle cx="10.5" cy="10.5" r="7.2"/><path d="M16 16l5 5"/></svg><input type="search" aria-label="Search platforms" autocomplete="off" placeholder="Search platforms"></label><select aria-label="Sort platform names"><option value="asc">A to Z</option><option value="desc">Z to A</option></select><span class="ks-count" role="status"></span>';
    list.before(controls);
    const search=controls.querySelector('input'), sort=controls.querySelector('select');
    const message=document.createElement('div');
    message.className='ks-empty';
    message.hidden=true;
    message.innerHTML='<p>No platforms match your search.</p><button type="button">Clear search</button>';
    list.after(message);
    function normal(text){return text.toLowerCase().replace(/[^a-z0-9]/g,'');}
    function update(){
      let matches=0;
      items.forEach(item=>{
        item.hidden=!normal(item.textContent).includes(normal(search.value));
        if(!item.hidden) matches++;
      });
      message.hidden=matches!==0;
      controls.querySelector('.ks-count').textContent=matches+' of '+items.length+' platforms';
    }
    function reorder(){
      const sign=sort.value==='asc'?1:-1;
      items.sort((a,b)=>sign*a.textContent.trim().localeCompare(b.textContent.trim(),'en'));
      items.forEach(item=>list.appendChild(item));
    }
    sort.addEventListener('change',reorder);
    search.addEventListener('input',update);
    message.querySelector('button').addEventListener('click',()=>{search.value='';update();search.focus()});
    update();
    reorder();
  }
  const links=Array.from(root.querySelectorAll('.ks-aside a[href^="#"]'));
  if(links.length){
    const anchors=links.map(a=>document.getElementById(a.hash.substring(1)));
    let pending=false;
    function highlight(){
      let active=0;
      anchors.forEach((el,i)=>{if(el && el.getBoundingClientRect().top<window.innerHeight*.32) active=i});
      if(window.innerHeight+window.scrollY>=document.documentElement.scrollHeight-4)active=links.length-1;
      links.forEach((a,i)=>{ if(i===active)a.setAttribute('aria-current','location');else a.removeAttribute('aria-current'); });
      pending=false;
    }
    window.addEventListener('scroll',()=>{if(!pending){pending=true;requestAnimationFrame(highlight)}},{passive:true});
    highlight();
  }
})();
