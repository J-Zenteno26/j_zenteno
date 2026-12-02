(() => {
  'use strict';
  const header=document.querySelector('.site-header'),toggle=document.querySelector('.nav-toggle'),nav=document.querySelector('.site-nav');
  if(header&&toggle&&nav){header.classList.add('is-enhanced');toggle.hidden=false;
    const close=()=>{nav.classList.remove('is-open');toggle.setAttribute('aria-expanded','false');};
    toggle.addEventListener('click',()=>{const open=nav.classList.toggle('is-open');toggle.setAttribute('aria-expanded',String(open));});
    nav.addEventListener('click',e=>{if(e.target.closest('a'))close();});document.addEventListener('keydown',e=>{if(e.key==='Escape'&&nav.classList.contains('is-open')){close();toggle.focus();}});matchMedia('(min-width:768px)').addEventListener('change',close);
  }
  document.documentElement.classList.add('motion-ready');
  if('IntersectionObserver' in window&&!matchMedia('(prefers-reduced-motion: reduce)').matches){const io=new IntersectionObserver(entries=>entries.forEach(e=>{if(e.isIntersecting){e.target.classList.remove('pending');io.unobserve(e.target);}}),{threshold:.08});document.querySelectorAll('[data-reveal]').forEach(el=>{if(el.getBoundingClientRect().top>innerHeight){el.classList.add('pending');io.observe(el);}});}
  const form=document.getElementById('contactForm'),slot=document.getElementById('contact-captcha');if(!form||!slot)return;
  const status=document.getElementById('form-status'),help=document.getElementById('captcha-help'),button=form.querySelector('button[type=submit]');let widget=null,loading=null;
  function loadCaptcha(){if(loading)return loading;loading=new Promise((resolve,reject)=>{
    const script=document.createElement('script');let timer;
    const fail=()=>{clearTimeout(timer);script.remove();delete window.zdCaptchaReady;loading=null;help.textContent='No se pudo cargar la verificación. Intenta nuevamente o escribe al correo de contacto.';reject(new Error('captcha'));};
    window.zdCaptchaReady=()=>{clearTimeout(timer);try{widget=grecaptcha.render(slot,{sitekey:slot.dataset.sitekey,size:'compact'});help.textContent='';resolve();}catch(e){fail();}};
    script.src='https://www.google.com/recaptcha/api.js?onload=zdCaptchaReady&render=explicit';script.async=true;script.onerror=fail;timer=setTimeout(fail,15000);document.head.append(script);
  });return loading;}
  if('IntersectionObserver' in window){const io=new IntersectionObserver(entries=>{if(entries.some(e=>e.isIntersecting)){io.disconnect();loadCaptcha().catch(()=>{});}},{rootMargin:'200px'});io.observe(form);}
  form.addEventListener('focusin',()=>loadCaptcha().catch(()=>{}),{once:true});
  form.addEventListener('submit',async e=>{e.preventDefault();if(button.disabled)return;button.disabled=true;
    try{await loadCaptcha();if(widget===null||!grecaptcha.getResponse(widget)){status.textContent='Completa la verificación de seguridad antes de enviar.';return;}
      status.textContent='Enviando consulta…';const response=await fetch(form.action,{method:'POST',body:new FormData(form),signal:AbortSignal.timeout(25000)});const result=(await response.text()).trim();if(response.ok&&result==='OK'){status.textContent='Mensaje enviado correctamente. Te responderemos pronto.';form.reset();}else status.textContent='No pudimos enviar la consulta. Intenta nuevamente o escribe a contacto@zentdigital.cl.';
    }catch(e){status.textContent='No pudimos completar el envío. Intenta nuevamente o escribe a contacto@zentdigital.cl.';}finally{button.disabled=false;if(widget!==null&&window.grecaptcha)grecaptcha.reset(widget);}
  });
})();
