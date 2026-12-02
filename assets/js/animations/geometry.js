/* A slowly evolving version of the approved elliptical study. */
(() => {
  const svg=document.getElementById('process-geometry');if(!svg)return;const panel=svg.closest('.process-visual'),button=panel.querySelector('.geometry-toggle'),ellipses=[...svg.querySelectorAll('ellipse')],reduce=matchMedia('(prefers-reduced-motion: reduce)');let visible=false,paused=false,raf=0,last=0,time=0;
  const canRun=()=>visible&&!paused&&!reduce.matches&&!document.hidden;
  function draw(){ellipses.forEach((e,i)=>{const phase=i*.20+time; e.setAttribute('transform',`rotate(${-40+i*5+12*Math.sin(phase)} 200 150)`);e.setAttribute('ry',String(23+i*4+4*Math.sin(time*.8+i*.16)));});}
  function tick(t){raf=0;if(!canRun())return;time+=(last?Math.min(t-last,50):0)*.00055;last=t;draw();raf=requestAnimationFrame(tick);}
  function sync(){if(canRun()){if(!raf){last=0;raf=requestAnimationFrame(tick);}}else{if(raf)cancelAnimationFrame(raf);raf=0;last=0;if(reduce.matches){time=0;draw();}}}
  if('IntersectionObserver' in window)new IntersectionObserver(([entry])=>{visible=entry.isIntersecting;sync();}).observe(svg);else visible=true;
  if(button){button.hidden=false;button.addEventListener('click',()=>{paused=!paused;button.setAttribute('aria-pressed',String(paused));button.textContent=paused?'Reanudar animación':'Pausar animación';sync();});}
  reduce.addEventListener('change',sync);document.addEventListener('visibilitychange',sync);sync();
})();
