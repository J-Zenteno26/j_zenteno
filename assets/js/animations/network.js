/* ZentDigital / procedural data mesh. Native Canvas 2D, no dependencies. */
(() => {
  const canvas=document.getElementById('hero-network');if(!canvas)return;const ctx=canvas.getContext('2d');if(!ctx)return;
  const hero=canvas.closest('.hero'),wrap=canvas.parentElement,toggle=hero.querySelector('.motion-toggle');
  const reduce=matchMedia('(prefers-reduced-motion: reduce)'),fine=matchMedia('(pointer:fine)');
  let w=0,h=0,dpr=1,frame=0,time=0,last=0,visible=true,paused=false,mx=0,my=0,px=0,py=0;
  const canRun=()=>visible&&!paused&&!reduce.matches&&!document.hidden&&w>0&&h>0;
  function render(){
    if(!w||!h)return;ctx.setTransform(dpr,0,0,dpr,0,0);ctx.clearRect(0,0,w,h);
    const n=w<400?19:w<650?25:32,gradient=ctx.createLinearGradient(w*.12,h*.08,w*.88,h*.92);
    gradient.addColorStop(0,'rgba(255,255,255,.80)');gradient.addColorStop(.38,'rgba(245,242,234,.65)');gradient.addColorStop(.70,'rgba(248,220,148,.80)');gradient.addColorStop(1,'rgba(242,193,78,.95)');
    const points=new Array(n*n),scale=Math.min(w/700,h/300),sx=w*.71/410,sy=h*.69/310;
    for(let i=0;i<n;i++)for(let j=0;j<n;j++){
      const x=(i/(n-1)-.5)*410,y=(j/(n-1)-.5)*310,z=29*Math.sin(x*.019+time)*Math.cos(y*.022-time*.6)+23*Math.cos(Math.hypot(x,y)*.03-time);
      points[i*n+j]=[w*.5+x*sx+y*sx*(.45+px*.08),h*.5+y*sy-x*sy*.22-z*scale+py*x*sy*.08];
    }
    ctx.strokeStyle=gradient;ctx.lineWidth=Math.max(.6,Math.min(1,scale));
    for(let k=0;k<2;k++){ctx.globalAlpha=k?.58:1;for(let i=0;i<n;i++){ctx.beginPath();for(let j=0;j<n;j++){const p=points[k?i*n+j:j*n+i];j?ctx.lineTo(...p):ctx.moveTo(...p);}ctx.stroke();}}
    ctx.globalAlpha=1;ctx.fillStyle='#F2C14E';
    for(let i=0;i<3;i++){const u=(Math.sin(time*.7+i*2)+1)*(n-1)/2,a=Math.floor(u),b=Math.min(a+1,n-1),j=Math.floor(n*(.3+i*.2)),p=points[a*n+j],q=points[b*n+j],f=u-a;ctx.beginPath();ctx.arc(p[0]+(q[0]-p[0])*f,p[1]+(q[1]-p[1])*f,Math.max(1.6,2.3*scale),0,Math.PI*2);ctx.fill();}
  }
  function tick(t){frame=0;if(!canRun())return;const dt=last?Math.min(t-last,50):0;last=t;time+=dt*.00045;px+=(mx-px)*.04;py+=(my-py)*.04;render();frame=requestAnimationFrame(tick);}
  function sync(){if(canRun()){if(!frame){last=0;frame=requestAnimationFrame(tick);}}else{if(frame)cancelAnimationFrame(frame);frame=0;last=0;render();}}
  function resize(){const r=wrap.getBoundingClientRect();w=r.width;h=r.height;dpr=Math.min(devicePixelRatio||1,w<500?1.5:2);canvas.width=Math.max(1,Math.round(w*dpr));canvas.height=Math.max(1,Math.round(h*dpr));render();sync();}
  if('ResizeObserver' in window)new ResizeObserver(resize).observe(wrap);else window.addEventListener('resize',resize,{passive:true});
  if('IntersectionObserver' in window)new IntersectionObserver(([entry])=>{visible=entry.isIntersecting;sync();}).observe(wrap);
  hero.addEventListener('pointermove',e=>{if(!fine.matches||e.pointerType==='touch'||reduce.matches)return;const r=hero.getBoundingClientRect();mx=Math.max(-1,Math.min(1,(e.clientX-r.left)/r.width*2-1));my=Math.max(-1,Math.min(1,(e.clientY-r.top)/r.height*2-1));},{passive:true});
  hero.addEventListener('pointerleave',()=>{mx=my=0;});document.addEventListener('visibilitychange',sync);reduce.addEventListener('change',()=>{mx=my=px=py=0;sync();});
  if(toggle){toggle.hidden=false;toggle.addEventListener('click',()=>{paused=!paused;toggle.setAttribute('aria-pressed',String(paused));toggle.querySelector('.motion-label').textContent=paused?'Reanudar animación':'Pausar animación';toggle.firstElementChild.textContent=paused?'▶':'Ⅱ';sync();});}
  resize();
})();
