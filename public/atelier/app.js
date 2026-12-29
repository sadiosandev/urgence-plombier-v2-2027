const toggle=document.querySelector('header button'),nav=document.querySelector('nav');
function menu(open){
 nav.classList.toggle('open',open);
 toggle.setAttribute('aria-expanded',String(open));
}
toggle.onclick=()=>menu(!nav.classList.contains('open'));
nav.onclick=()=>menu(false);
document.addEventListener('keydown',e=>{if(e.key==='Escape')menu(false)});
const search=document.querySelector('#search');
const normalize=s=>s.normalize('NFD').replace(/[\u0300-\u036f]/g,'').toLowerCase().replace(/[^a-z0-9]/g,'');
if(search)search.oninput=()=>{
 let found=false;
 document.querySelectorAll('.towns a').forEach(a=>{
  a.hidden=!normalize(a.textContent).includes(normalize(search.value));
  if(!a.hidden)found=true;
 });
 document.querySelector('#empty').hidden=found;
};
const form=document.querySelector('form:not(#callback)');
if(form)form.onsubmit=async e=>{
 e.preventDefault();
 const button=form.querySelector('button'),status=form.querySelector('[role=status]');
 button.disabled=true;
 status.textContent='Envoi en cours…';
 try{
  const response=await fetch(form.action,{method:'POST',body:new FormData(form),headers:{Accept:'application/json'}});
  if(!response.ok||!(await response.json()).success)throw Error();
  form.reset();
  status.textContent='Votre demande a bien été envoyée.';
 }catch{
  status.textContent='Envoi impossible. Vérifiez vos coordonnées ou appelez-nous directement.';
 }finally{button.disabled=false}
};

const callback=document.querySelector('#callback');
if(callback){
 callback.querySelector('button').disabled=false;
 callback.addEventListener('submit',event=>{
  event.preventDefault();
  const data=new FormData(callback);
  const field=name=>data.get(name).trim();
  const text=['Bonjour, merci de me rappeler.', 'Nom : '+field('nom'),'Téléphone : '+field('telephone'),'Commune : '+field('commune'),'Intervention : '+field('metier'),'Disponibilité : '+(field('horaire')||'Dès que possible'),'Message : '+field('probleme')].join('\n');
  window.location.assign('https://wa.me/'+callback.dataset.number+'?text='+encodeURIComponent(text));
 });
}
document.querySelectorAll('[data-fallback]').forEach(photo=>{
 const replace=()=>{if(photo.dataset.fallback){photo.src=photo.dataset.fallback;delete photo.dataset.fallback}};
 photo.addEventListener('error',replace,{once:true});
 if(photo.complete&&!photo.naturalWidth)replace();
});
