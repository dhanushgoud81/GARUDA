<?php
$current_product = '3d-printing-services';
include 'header.php';
?>


          <!--=====HERO AREA START=======-->

<div id="top"></div>
<div class="common-hero" style="background-image: url('images/images/3D Printing Services India _ FFF, SLA, SLS, Metal _ Garuda3D_files/3d-priniting-services.jpg');">
    <div class="overlay"></div> <div class="container">
        <div class="row">
            <div class="col-lg-7">
                <div class="common-hero-heading" style="padding-top: 7.5rem;">
                    <h1 class="display-4 text-white fw-semibold">3D Printing Services</h1>
                    <div class="page-change">
                        <p class="lead text-white fw-normal mt-3">
                            Transform your ideas with our 3D printing services. Improve product innovation, speed, and competitiveness. Bring your vision to life with precision and efficiency. Revolutionize your production process today.
                        </p>
                        <a class="btn btn-warning mt-4" href="https://docs.google.com/forms/d/e/1FAIpQLSfLzfduD6cKAGbPdkV7ApAfCi-lxJfvKK3t3LJD3CChlIh03w/viewform" role="button" target="_blank" rel="noopener noreferrer">Get a quote now</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="breadcrumb-video">
                    <?php if (file_exists(__DIR__ . '/videos/3d-printing-sample.mp4')): ?>
                      <video class="img-fluid d-block mx-auto rounded shadow" width="700" height="400" autoplay muted loop playsinline controls poster="images/hero-video-poster.jpg">
                        <source src="videos/3d-printing-sample.mp4" type="video/mp4">
                        Your browser does not support the video tag.
                      </video>
                    <?php else: ?>
                      <img loading="lazy" width="700" height="400" src="images/hero-video-poster.jpg" alt="3D printing sample" class="img-fluid d-block mx-auto rounded shadow">
                    <?php endif; ?>
                </div>
            </div>
        </div>
        </div>
    </div>

          <!--=====HERO AREA END=======-->

          <section style="background: linear-gradient(90deg,#f97316,#fb923c);">
            <div class="container py-4 text-center">
              <span class="text-white me-3">Ready to get your parts printed?</span>
              <a class="btn btn-warning btn-sm" href="https://docs.google.com/forms/d/e/1FAIpQLSfLzfduD6cKAGbPdkV7ApAfCi-lxJfvKK3t3LJD3CChlIh03w/viewform" target="_blank" rel="noopener noreferrer">Get a quote</a>
            </div>
          </section>

          <!--=====ABOUT AREA START=======-->
          <section id="how-it-works" class="py-5">
            <div class="container">
              <div class="row">
                <div class="col-lg-8 m-auto text-center">
                  <div class="heading1">
                    <h2 class="h2 mb-3 fw-semibold title1">How 3D Printing Works</h2>
                    <p class="text-muted">Layer-by-layer fabrication shown with a simple animation. Use the controls to play or pause.</p>
                  </div>
                </div>
              </div>
              <div class="row align-items-center">
                <div class="col-lg-8 m-auto">
                  <div class="border rounded p-3 bg-white">
                    <svg id="printerSvg" class="w-100" viewBox="0 0 600 300" width="600" height="300" role="img" aria-label="3D printer building an object layer by layer">
                      <rect x="0" y="0" width="600" height="300" fill="#f8fafc"></rect>
                      <rect x="50" y="230" width="500" height="20" rx="4" fill="#cbd5e1"></rect>
                      <rect x="70" y="50" width="460" height="10" rx="5" fill="#94a3b8"></rect>
                      <rect id="nozzle" x="80" y="60" width="30" height="30" rx="4" fill="#f97316"></rect>
                      <rect x="70" y="60" width="10" height="180" fill="#94a3b8"></rect>
                      <rect x="520" y="60" width="10" height="180" fill="#94a3b8"></rect>
                      <rect id="part" x="250" y="210" width="100" height="0" fill="#fb923c" rx="2"></rect>
                    </svg>
                    <div class="d-flex gap-2 justify-content-center mt-3">
                      <button id="playBtn" type="button" class="btn btn-warning btn-sm">Play</button>
                      <button id="pauseBtn" type="button" class="btn btn-outline-warning btn-sm">Pause</button>
                      <button id="resetBtn" type="button" class="btn btn-outline-warning btn-sm">Restart</button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </section>
          <?php
            $howGif = null;
            $gifDirPath = __DIR__ . DIRECTORY_SEPARATOR . 'gif';
            if (is_dir($gifDirPath)) {
              foreach (scandir($gifDirPath) as $g) {
                if ($g === '.' || $g === '..') continue;
                if (strtolower(pathinfo($g, PATHINFO_EXTENSION)) === 'gif') { $howGif = $g; break; }
              }
            }
          ?>
          <style>
            #process-gif .circuit-canvas{position:absolute;inset:0;width:100%;height:100%;pointer-events:none;z-index:0}
          </style>
          <section id="process-gif" class="py-5" aria-label="3D Printing GIF" style="background:#f6f9fc;">
            <div class="container">
              <div class="row align-items-center g-4">
                <div class="col-lg-6">
                  <div class="pe-lg-5">
                    <p class="text-uppercase text-muted mb-2">About the process</p>
                    <h2 class="display-6 fw-semibold mb-3">Vision-Led <span class="text-warning">Momentum</span> of Growth</h2>
                    <p class="text-muted mb-4">We bring ideas to life with precision additive manufacturing. From concept to functional parts, our workflow is efficient, transparent and quality-driven.</p>
                    <div class="row gy-3 mb-4">
                      <div class="col-12 col-sm-6 d-flex align-items-start gap-2">
                        <div class="text-warning"><i class="fa-solid fa-shield-halved fa-lg"></i></div>
                        <div>
                          <div class="fw-semibold">Experience</div>
                          <div class="small text-muted">25+ Years Of Excellence</div>
                        </div>
                      </div>
                      <div class="col-4 col-sm-4">
                        <div class="fw-semibold">Quality</div>
                        <div class="progress mt-1" style="height:4px;">
                          <div class="progress-bar bg-warning" role="progressbar" style="width: 90%"></div>
                        </div>
                      </div>
                      <div class="col-4 col-sm-4">
                        <div class="fw-semibold">Service</div>
                        <div class="progress mt-1" style="height:4px;">
                          <div class="progress-bar bg-warning" role="progressbar" style="width: 85%"></div>
                        </div>
                      </div>
                      <div class="col-4 col-sm-4">
                        <div class="fw-semibold">Reliability</div>
                        <div class="progress mt-1" style="height:4px;">
                          <div class="progress-bar bg-warning" role="progressbar" style="width: 95%"></div>
                        </div>
                      </div>
                    </div>
                    <a href="#services" class="btn btn-warning">Explore More</a>
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="position-relative" style="min-height: 420px;">
                    <canvas id="circuitCanvas" class="circuit-canvas"></canvas>
                    <div class="bg-white rounded-circle position-absolute" style="width: 360px; height: 360px; right: -40px; top: -40px; opacity: .2;"></div>
                    <div class="border rounded-4 p-2 bg-white position-relative shadow-sm" style="z-index:1;">
                      <?php if ($howGif): ?>
                        <img loading="lazy" decoding="async" class="img-fluid rounded-4 w-100" src="<?php echo 'gif/' . htmlspecialchars($howGif); ?>" alt="3D printing process animation GIF">
                      <?php else: ?>
                        <div class="ratio ratio-16x9 rounded-4 bg-light"></div>
                      <?php endif; ?>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </section>
          <script>
            (function(){
              var section=document.getElementById('process-gif');
              var canvas=document.getElementById('circuitCanvas');
              if(!canvas||!section) return;
              var ctx=canvas.getContext('2d');
              var DPR=Math.max(1,window.devicePixelRatio||1);
              var nodes=[];var mouse={x:null,y:null,active:false};
              var prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
              var running=true; // paused when offscreen
              if('IntersectionObserver' in window){
                try{
                  var io=new IntersectionObserver(function(entries){
                    if(entries && entries.length){ running = !!entries[0].isIntersecting; }
                  },{root:null,threshold:0});
                  io.observe(section);
                }catch(e){}
              }
              function size(){
                var rect=canvas.parentElement.getBoundingClientRect();
                canvas.width=rect.width*DPR;canvas.height=rect.height*DPR;canvas.style.width=rect.width+'px';canvas.style.height=rect.height+'px';
              }
              function init(){
                nodes.length=0;var rect=canvas.getBoundingClientRect();
                var base=(window.innerWidth<768)?(prefersReduced?26000:22000):(prefersReduced?18000:15000);
                var area=(rect.width*rect.height)/base;var count=Math.max(18,Math.min(60,Math.round(area)));
                for(var i=0;i<count;i++){
                  nodes.push({x:Math.random()*canvas.width,y:Math.random()*canvas.height,vx:(Math.random()*2-1)*0.15*DPR,vy:(Math.random()*2-1)*0.15*DPR});
                }
              }
              function step(){
                if(!running){ requestAnimationFrame(step); return; }
                ctx.clearRect(0,0,canvas.width,canvas.height);
                var orange1='#f97316',orange2='#fb923c';
                ctx.save();
                ctx.globalCompositeOperation='lighter';
                for(var i=0;i<nodes.length;i++){
                  var n=nodes[i];
                  n.x+=n.vx;n.y+=n.vy;
                  if(n.x<0||n.x>canvas.width) n.vx*=-1;
                  if(n.y<0||n.y>canvas.height) n.vy*=-1;
                  if(mouse.active){
                    var dx=(mouse.x*DPR)-n.x,dy=(mouse.y*DPR)-n.y;var d=Math.hypot(dx,dy);
                    if(d<200*DPR){ n.vx+=dx/(d+0.001)*0.02*DPR; n.vy+=dy/(d+0.001)*0.02*DPR; }
                  }
                }
                for(var a=0;a<nodes.length;a++){
                  for(var b=a+1;b<nodes.length;b++){
                    var n1=nodes[a],n2=nodes[b];
                    var dx=n1.x-n2.x,dy=n1.y-n2.y;var d2=dx*dx+dy*dy;
                    if(d2<(260*DPR)*(260*DPR)){
                      var alpha=1-Math.min(1,Math.sqrt(d2)/(260*DPR));
                      ctx.strokeStyle='rgba(249,115,22,'+Math.max(0.35,alpha).toFixed(3)+')';
                      ctx.lineWidth=2.0*DPR;ctx.shadowColor='rgba(251,146,60,'+(Math.max(0.6,alpha)*1.0).toFixed(3)+')';ctx.shadowBlur=16*DPR;
                      ctx.beginPath();ctx.moveTo(n1.x,n1.y);ctx.lineTo(n2.x,n2.y);ctx.stroke();
                    }
                  }
                }
                for(var i2=0;i2<nodes.length;i2++){
                  var p=nodes[i2];
                  var grd=ctx.createRadialGradient(p.x,p.y,0,p.x,p.y,13*DPR);grd.addColorStop(0,orange2);grd.addColorStop(1,'rgba(249,115,22,0)');
                  ctx.fillStyle=grd;ctx.shadowColor='rgba(251,146,60,1)';ctx.shadowBlur=18*DPR;ctx.beginPath();ctx.arc(p.x,p.y,3.2*DPR,0,Math.PI*2);ctx.fill();
                }
                ctx.restore();
                requestAnimationFrame(step);
              }
              function onMove(e){var r=canvas.getBoundingClientRect();mouse.x=(e.clientX-r.left);mouse.y=(e.clientY-r.top);mouse.active=true}
              function onLeave(){mouse.active=false}
              size();init();step();
              window.addEventListener('resize',function(){size();init()});
              section.addEventListener('mousemove',onMove);section.addEventListener('mouseleave',onLeave);
            })();
          </script>
          
          <!--=====RESEARCH BOXS AREA START=======-->

          <div id="why" class="py-5">
            <div class="container">
              <div class="row">
                <div class="col-lg-6 m-auto text-center">
                  <div class="heading1 mt-30">
                    <h2 class="h2 mb-2 fw-semibold title1">Why 3D Printing</h2>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-lg-4 col-md-6">
                  <div class="research-box mt-30">
                    <div class="image image-anime _relative">
                      <img loading="lazy" width="600" height="400" class="img-fluid w-100" src="images/images/3D Printing Services India _ FFF, SLA, SLS, Metal _ Garuda3D_files/fast.jpg" alt="A 3D printer rapidly producing a prototype part">
                    </div>
                    <div class="heading1">
                      <h4 class="title1 fw-semibold">Fast Turnaround</h4>
                      <p class="mb-30 text-16 font-normal pera1 leading-25 mt-3">Working on a project for a demanding customer? Get models returned quickly, then 3D print fresh iterations as needed for final feedback and production</p>
                    </div>
                  </div>
                </div>

                <div class="col-lg-4 col-md-6">
                  <div class="research-box mt-30">
                    <div class="image image-anime _relative">
                      <img loading="lazy" width="600" height="400" class="img-fluid w-100" src="images/images/3D Printing Services India _ FFF, SLA, SLS, Metal _ Garuda3D_files/reduced.jpg" alt="A complex 3D printed part that combines multiple components into one">
                    </div>
                    <div class="heading1">
                      <h4 class="title1 fw-semibold">Reduced Assembly Time</h4>
                      <p class="mb-30 text-16 font-normal pera1 leading-25 mt-3">3D printing reduces assembly time by producing complex geometries and integrated components in a single print. This eliminates multiple parts and assembly steps, cutting assembly times.</p>
                    </div>
                  </div>
                </div>

                <div class="col-lg-4 col-md-6">
                  <div class="research-box mt-30">
                    <div class="image image-anime _relative">
                      <img loading="lazy" width="600" height="400" class="img-fluid w-100" src="images/images/3D Printing Services India _ FFF, SLA, SLS, Metal _ Garuda3D_files/reliable.jpg" alt="A high-precision 3D printed gear showing fine detail">
                    </div>
                    <div class="heading1">
                      <h4 class="title1 fw-semibold">Reliable Quality</h4>
                      <p class="mb-30 text-16 font-normal pera1 leading-25 mt-3">These technologies produce consistent, repeatable results with minimal error. High-accuracy 3D printing processes, such as SLA and SLS, guarantee precise dimensions and functionality.</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!--=====RESEARCH BOXS AREA START=======-->

       <div class="container">
    <div class="row">
        <div class="col-lg-6 m-auto text-center">
            <div class="heading1">
                <h2 class="h2 mb-3 fw-semibold title1">Our Achievements</h2>
            </div>
        </div>
    </div>
    <div class="row">
       <div class="col-12 col-sm-6 col-md-6 col-lg-4">
            <div class="counter-box colored text-center"> 
                <div class="counter-content">
                    <span class="counter">50000</span>
                    <p>Printed Functional Parts</p>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-6 col-lg-4">
            <div class="counter-box colored text-center"> 
                <div class="counter-content">
                    <span class="counter">1000</span>
                    <p>Satisfied Customers</p>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-6 col-lg-4">
            <div class="counter-box colored text-center"> 
                <div class="counter-content">
                    <span class="counter">5000</span>
                    <p>Completed Projects</p>
                </div>
            </div>
        </div>
    </div>
</div>

          <!--=====ABOUT AREA END=======-->

          <!--=====SERVICE AREA START=======-->

          <div id="tech" class="service sp" style="background: #F1F5FD;margin-top: 50px;">
            <div class="container">
              <div class="row">
                <div class="col-lg-12 m-auto text-center">
                  <div class="heading1">
                    <!-- <span class="span1 text-18 leading-18 title1 font-normal mb-16 aos-init aos-animate" data-aos="fade-left" data-aos-duration="700"><img src="assets/img/icons/span1.svg" alt=""> Our Service</span> -->
                   <h2 class="h2 mb-2 fw-semibold title1">Cutting Edge Technologies</h2>
                  </div>
                </div>
              </div>

              <div class="row">
                <div class="col-lg-3 col-md-6 aos-init aos-animate" data-aos="zoom-in-up" data-aos-duration="1200" data-aos-delay="300">
                  <div class="service-box1 mt-30">
                    <div class="image image-anime d-flex justify-content-center align-items-center">
                      <img loading="lazy" width="600" height="500" class="img-fluid w-100" src="images/images/3D Printing Services India _ FFF, SLA, SLS, Metal _ Garuda3D_files/fff-3d-printing.jpg" alt="Fused Filament Fabrication (FFF) 3D printer in action">
                    </div>
                    <div class="heading1">
                      <h4 class="title1 fw-semibold">FFF / FDM 3D Printing</h4>
                      <p class="mt-2 text-16 font-normal pera5 leading-21"><b>Available print size:</b> Up to 500x500x500mm </p>
                      <p class="mt-2 text-16 font-normal pera5 leading-21"><b>Materials:</b> PLA, ABS, ASA, TPU, PETG, CF, Nylon, PP, PC, PMMA, etc.</p>
                      <p class="mt-2 text-16 font-normal pera5 leading-21"><b>Available Colors:</b> White, Black (Contact us for more colors)</p>
                      <button type="button" class="btn btn-warning mt-3" disabled title="More details coming soon">Know more about FFF&nbsp;
                        <span class="arrow1"><i class="fa-solid fa-arrow-right"></i></span></button>
                    </div>
                  </div>
                </div>

                <div class="col-lg-3 col-md-6 aos-init aos-animate" data-aos="zoom-in-up" data-aos-duration="1000" data-aos-delay="300">
                  <div class="service-box1 mt-30">
                    <div class="image image-anime d-flex justify-content-center align-items-center">
                      <img loading="lazy" width="600" height="500" class="img-fluid w-100" src="images/images/3D Printing Services India _ FFF, SLA, SLS, Metal _ Garuda3D_files/sla-3d-printing.jpg" alt="SLA 3D printed part">
                    </div>
                    <div class="heading1">
                      <h4 class="title1 fw-semibold">SLA 3D Printing</h4>
                      <p class="mt-2 text-16 font-normal pera5 leading-21"><b>Available print size:</b> 600x600x400mm  </p>
                      <p class="mt-2 text-16 font-normal pera5 leading-21"><b>Materials:</b> ABS, Flexible, Nylon </p>
                      <p class="mt-2 text-16 font-normal pera5 leading-21"><b>Available Colors:</b> White, Grey (Contact us for more colors)</p>
                      <button type="button" class="btn btn-warning mt-3" disabled title="More details coming soon">Know more about SLA&nbsp;<span class="arrow1"><i class="fa-solid fa-arrow-right"></i></span></button>
                    </div>
                  </div>
                </div>

                <div class="col-lg-3 col-md-6 aos-init aos-animate" data-aos="zoom-in-up" data-aos-duration="700" data-aos-delay="300">
                  <div class="service-box1 mt-30">
                     <div class="image image-anime d-flex justify-content-center align-items-center">
                      <img loading="lazy" width="600" height="500" class="img-fluid w-100" src="images/images/3D Printing Services India _ FFF, SLA, SLS, Metal _ Garuda3D_files/sls.jpg" alt="SLS 3D printed part">
                    </div>
                    <div class="heading1">
                      <h4 class="title1 fw-semibold">SLS 3D Printing</h4>
                      <p class="mt-2 text-16 font-normal pera5 leading-21"><b>Available print size:</b> 340x340x600mm  </p>
                      <p class="mt-2 text-16 font-normal pera5 leading-21"><b>Materials:</b> PA11 & PA12 (Nylon)  </p>
                      <p class="mt-2 text-16 font-normal pera5 leading-21"><b>Available Colors:</b> White (Contact us for more colors)</p>
                      <button type="button" class="btn btn-warning mt-3" disabled title="More details coming soon">Know more about SLS&nbsp;<span class="arrow1"><i class="fa-solid fa-arrow-right"></i></span></button>
                    </div>
                  </div>
                </div>

                <div class="col-lg-3 col-md-6 aos-init aos-animate" data-aos="zoom-in-up" data-aos-duration="800" data-aos-delay="300">
                  <div class="service-box1 mt-30">
                    <div class="image image-anime d-flex justify-content-center align-items-center">
                      <img loading="lazy" width="600" height="500" class="img-fluid w-100" src="images/images/3D Printing Services India _ FFF, SLA, SLS, Metal _ Garuda3D_files/metal.jpg" alt="Metal 3D printed part">
                    </div>
                    <div class="heading1">
                      <h4 class="title1 fw-semibold">Metal 3D Printing</h4>
                      <p class="mt-2 text-16 font-normal pera5 leading-21"><b>Available print size:</b> 340x340x600mm  </p>
                      <p class="mt-2 text-16 font-normal pera5 leading-21"><b>Materials:</b> SS 316L, AlSi10Mg, IN 718, Ti6AI4V, CoCrW, Maraging steel, 17-4 PH, Commercially pure Ti powder</p>
                      <p class="mt-2 text-16 font-normal pera5 leading-21"><b>Available Colors:</b> Natural colors</p>
                      <button type="button" class="btn btn-warning mt-3" disabled title="More details coming soon">Know more about Metal&nbsp;<span class="arrow1"><i class="fa-solid fa-arrow-right"></i></span></button>
                    </div>
                  </div>
                </div>

              </div>
              
            </div>
          </div>

          <!--=====SERVICE AREA END=======-->

          <!--=====ABOUT AREA START=======-->

         <div id="services" class="py-5">
            <div class="container">
              <div class="row">
                <div class="col-lg-6 m-auto text-center">
                 <div class="heading1 mt-30">
                    <h2 class="h2 mb-2 fw-semibold title1">Our 3D Printing Services</h2>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-lg-3 col-md-6">
                  <div class="research-box mt-30">
                    <div class="image image-anime _relative">
                      <img loading="lazy" width="600" height="400" class="img-fluid w-100" src="images/images/3D Printing Services India _ FFF, SLA, SLS, Metal _ Garuda3D_files/rpt1-2.jpg" alt="Rapid prototyping of industrial components">
                    </div>
                    <div class="heading1">
                      <h4 class="title1 fw-semibold">Rapid Prototyping</h4>
                      <p class="mb-30 text-16 font-normal pera1 leading-25 mt-3">Accelerate your design process with our lightning-fast Fused Filament Fabrication (FFF) rapid prototyping service</p>
                      <!-- <a href="#" class="learn text-16 leading-16 font-semibold title1">Read More <span class="arrow1"><i class="fa-solid fa-arrow-right"></i></span><span class="arrow2"><i class="fa-solid fa-arrow-right"></i></span></a> -->
                    </div>
                  </div>
                </div>

                <div class="col-lg-3 col-md-6">
                  <div class="research-box mt-30">
                    <div class="image image-anime _relative">
                      <img loading="lazy" width="600" height="400" class="img-fluid w-100" src="images/images/3D Printing Services India _ FFF, SLA, SLS, Metal _ Garuda3D_files/other-technologies.jpg" alt="Precision 3D Printing with SLA & SLS">
                    </div>
                    <div class="heading1">
                      <h4 class="title1 fw-semibold">Precision 3D Printing</h4>
                      <p class="mb-30 text-16 font-normal pera1 leading-25 mt-3">Experience unparalleled accuracy down to the minutest detail with our precision 3D printing capabilities</p>
                      <!-- <a href="#" class="learn text-16 leading-16 font-semibold title1">Read More <span class="arrow1"><i class="fa-solid fa-arrow-right"></i></span><span class="arrow2"><i class="fa-solid fa-arrow-right"></i></span></a> -->
                    </div>
                  </div>
                </div>

                <div class="col-lg-3 col-md-6">
                  <div class="research-box mt-30">
                    <div class="image image-anime _relative">
                      <img loading="lazy" width="600" height="400" class="img-fluid w-100" src="images/images/3D Printing Services India _ FFF, SLA, SLS, Metal _ Garuda3D_files/scale-model.jpg" alt="3D printed scale models">
                    </div>
                    <div class="heading1">
                      <h4 class="title1 fw-semibold">Scale Model</h4>
                      <p class="mb-30 text-16 font-normal pera1 leading-25 mt-3">Bring your designs to life with our meticulously crafted scale models, capturing every intricate detail.</p>
                      <!-- <a href="#" class="learn text-16 leading-16 font-semibold title1">Read More <span class="arrow1"><i class="fa-solid fa-arrow-right"></i></span><span class="arrow2"><i class="fa-solid fa-arrow-right"></i></span></a> -->
                    </div>
                  </div>
                </div>
                <div class="col-lg-3 col-md-6">
                  <div class="research-box mt-30">
                    <div class="image image-anime _relative">
                      <img loading="lazy" width="600" height="400" class="img-fluid w-100" src="images/images/3D Printing Services India _ FFF, SLA, SLS, Metal _ Garuda3D_files/interior.jpg" alt="3D printing for art and interior decoration">
                    </div>
                    <div class="heading1">
                      <h4 class="title1 fw-semibold">Art Work</h4>
                      <p class="mb-30 text-16 font-normal pera1 leading-25 mt-3">Explore the boundless realms of 3D printed art with our innovative and creative artworks.</p>
                      <!-- <a href="#" class="learn text-16 leading-16 font-semibold title1">Read More <span class="arrow1"><i class="fa-solid fa-arrow-right"></i></span><span class="arrow2"><i class="fa-solid fa-arrow-right"></i></span></a> -->
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!--=====ABOUT AREA END=======-->

          <!--=====GALLERY START=======-->
          <section id="gallery" class="py-5" aria-label="3D Printing Gallery">
            <div class="container">
              <div class="row">
                <div class="col-lg-8 m-auto text-center">
                  <div class="heading1">
                    <h2 class="h2 mb-3 fw-semibold title1">3D Printing Gallery</h2>
                    <p class="text-muted">Explore prints across FDM, SLA, SLS, and Metal. All images are representative stock visuals.</p>
                  </div>
                </div>
              </div>
              <div class="row g-3 mt-1">
                <div class="col-6 col-md-4 col-lg-3">
                  <img loading="lazy" width="600" height="400" class="img-fluid rounded shadow-sm" src="images/gal-fdm.jpg" alt="FDM 3D printer in operation">
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                  <img loading="lazy" width="600" height="400" class="img-fluid rounded shadow-sm" src="images/gal-prototype.jpg" alt="3D printed functional prototype">
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                  <img loading="lazy" width="600" height="400" class="img-fluid rounded shadow-sm" src="images/gal-sla.jpg" alt="SLA resin 3D printed part">
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                  <img loading="lazy" width="600" height="400" class="img-fluid rounded shadow-sm" src="images/gal-sls.jpg" alt="SLS powder bed 3D printing">
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                  <img loading="lazy" width="600" height="400" class="img-fluid rounded shadow-sm" src="images/gal-metal.jpg" alt="Metal additive manufacturing">
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                  <img loading="lazy" width="600" height="400" class="img-fluid rounded shadow-sm" src="images/gal-gear.jpg" alt="Precision 3D printed gear">
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                  <img loading="lazy" width="600" height="400" class="img-fluid rounded shadow-sm" src="images/gal-enclosure.jpg" alt="3D printed enclosure">
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                  <img loading="lazy" width="600" height="400" class="img-fluid rounded shadow-sm" src="images/gal-architectural.jpg" alt="3D printed scale model">
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                  <img loading="lazy" width="600" height="400" class="img-fluid rounded shadow-sm" src="images/gal-art.jpg" alt="3D printed art object">
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                  <img loading="lazy" width="600" height="400" class="img-fluid rounded shadow-sm" src="images/gal-filament.jpg" alt="3D printing filament">
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                  <img loading="lazy" width="600" height="400" class="img-fluid rounded shadow-sm" src="images/gal-nozzle.jpg" alt="3D printer nozzle extruder">
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                  <img loading="lazy" width="600" height="400" class="img-fluid rounded shadow-sm" src="images/gal-parts.jpg" alt="Collection of 3D printed parts">
                </div>
              </div>
            </div>
          </section>
          <!--=====GALLERY END=======-->

          <!--=====faq=======-->
          <div id="faq" class="sp">
    <div class="container">
      <div class="row">
                <div class="col-lg-12 m-auto text-center">
                 <div class="heading1 mt-10">
                    <h2 class="h2 mb-2 fw-semibold title1">Frequently Asked Questions</h2>
                  </div>
                </div>
              </div>
        <div class="row">
            <div class="col-lg-6">
                <div class="research-faq">
                    <!-- <h3 class="text-32 leading-32 mb-30 font-semibold title1">Frequently Asked Questions-Common</h3> -->
                        <div class="accordion" id="accordionExample">
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button text-20 leading-20 font-semibold title1" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">What file formats do you accept for 3D printing?
                                    </button>
                                </h2>
                                <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                       <p class="mt-10 text-17 font-normal pera1 leading-25"><b>We accept the following file formats:</b></p>
                                       <p class="mt-10 text-16 font-normal pera1 leading-26"><b>STL</b> (Stereolithography)</p>
                                       <p class="mt-10 text-16 font-normal pera1 leading-26"><b>OBJ</b> (Object File Format)</p>
                                       <p class="mt-10 text-16 font-normal pera1 leading-26"><b>AMF</b> (Additive Manufacturing File Format)</p>
                                       <p class="mt-10 text-16 font-normal pera1 leading-26"><b>3MF</b> (3D Manufacturing Format)</p>
                                       <p class="mt-10 text-16 font-normal pera1 leading-26"><b>STEP</b> (Standard for the Exchange of Product Data)</p>
                                       <!--  -->
                                       <p class="mt-20 text-17 font-normal pera1 leading-26"><b>Additional guidelines:</b></p>
                                       <p class="mt-15 text-16 font-normal pera1 leading-26">Ensure files are exported with precise dimensions and scale.</p>
                                       <p class="mt-10 text-16 font-normal pera1 leading-26">For complex models, consider exporting in STL or OBJ format.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button text-20 leading-20 font-semibold title1 collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">What if my file isn’t in the accepted formats?
                                    </button>
                                </h2>
                                <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                       <p class="mt-10 text-17 font-normal pera1 leading-25">Don’t worry! If your file isn’t in one of our accepted formats, we offer the following options:</p>
                                       
                                       <!--  -->
                                       <p class="mt-20 text-17 font-normal pera1 leading-26"><b>File Conversion Services:</b></p>
                                       <p class="mt-15 text-16 font-normal pera1 leading-25">We can convert your file from various CAD formats, such as SolidWorks or Fusion 360.</p>
                                       <p class="mt-10 text-16 font-normal pera1 leading-26">Additional fees may apply, depending on complexity.</p> 
                                       <!--  -->
                                       <p class="mt-20 text-17 font-normal pera1 leading-26"><b>Supported CAD Formats for Conversion:</b></p>
                                       <p class="mt-15 text-16 font-normal pera1 leading-26">SolidWorks (.sldprt, .sldasm)</p>
                                       <p class="mt-10 text-16 font-normal pera1 leading-26">For complex models, consider exporting in STL or OBJ format.</p> 
                                       <p class="mt-10 text-16 font-normal pera1 leading-26">CATIA (.catpart, .catproduct)</p> 
                                       <p class="mt-10 text-16 font-normal pera1 leading-26">Other formats (contact us for confirmation)</p> 
                                       <!--  -->
                                       <p class="mt-20 text-17 font-normal pera1 leading-26"><b>Alternative Options:</b></p>
                                       <p class="mt-15 text-16 font-normal pera1 leading-25">Provide a 2D drawing or sketch with dimensions for our design team to recreate the model.</p>
                                       <p class="mt-10 text-16 font-normal pera1 leading-25">Engage our design services to create a custom 3D model. Please read the next question to understand the 3D modeling or design services.</p> 
                                    </div>
                                </div>
                            </div>
                            <!--  -->
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button text-20 leading-20 font-semibold title1 collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">Do you offer design-for-3D-printing (DFAM) services?
                                    </button>
                                </h2>
                                <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        <p class="mt-10 text-16 font-normal pera1 leading-25"><b>Ans:</b> Yes, we offer Design-for-3D-Printing (DFAM) services to optimize your designs for additive manufacturing.</p>
                                        <p class="mt-20 text-17 font-normal pera1 leading-26"><b>DFAM Services:</b></p>
                                    
                                          <p class="mt-15 text-16 font-normal pera1 leading-26">Design analysis and optimization</p>
                                          <p class="mt-15 text-16 font-normal pera1 leading-26">Geometry modification for printability</p>
                                          <p class="mt-15 text-16 font-normal pera1 leading-26">Material selection guidance</p>
                                          <p class="mt-15 text-16 font-normal pera1 leading-26">Structural reinforcement and lightweighting</p>
                                          <p class="mt-15 text-16 font-normal pera1 leading-26">Assembly and part consolidation</p>
                                      
                                        <p class="mt-20 text-16 font-normal pera1 leading-26"><b>Benefits of DFAM:</b></p>
                                       
                                          <p class="mt-15 text-16 font-normal pera1 leading-26">Improved print quality and accuracy</p>
                                          <p class="mt-15 text-16 font-normal pera1 leading-26">Reduced material waste and weight</p>
                                          <p class="mt-15 text-16 font-normal pera1 leading-26">Enhanced structural integrity</p>
                                          <p class="mt-15 text-16 font-normal pera1 leading-26">Increased complexity and intricacy</p>
                                          <p class="mt-15 text-16 font-normal pera1 leading-26">Faster production times</p>
                                       
                                        <p class="mt-20 text-16 font-normal pera1 leading-26"><b>Design File Preparation:</b></p>
                                       
                                          <p class="mt-15 text-16 font-normal pera1 leading-26">Our designers will work with you to prepare your files for 3D printing</p>
                                          <p class="mt-15 text-16 font-normal pera1 leading-26">Conversion from 2D drawings or sketches</p>
                                          <p class="mt-15 text-16 font-normal pera1 leading-26">Repairing and fixing existing 3D models</p>
                                        
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button text-20 leading-20 font-semibold title1 collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">Can I request custom materials or colors?
                                    </button>
                                </h2>
                                <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        <p class="mt-10 text-16 font-normal pera1 leading-25"><b>Ans:</b> Yes, we offer custom material and color options for certain 3D printing technologies.</p>
                                        <!--  -->
                                          <p class="mt-20 text-17 font-normal pera1 leading-26"><b>Custom Material Options:</b></p>
                                          <p class="mt-15 text-16 font-normal pera1 leading-26">Specialty filaments (e.g., carbon fiber, metal-infused)</p>
                                          <p class="mt-15 text-16 font-normal pera1 leading-26">Custom painting for SLA</p>
                                       <!--  -->
                                        <p class="mt-20 text-17 font-normal pera1 leading-26"><b>Color Options:</b></p>
                                          <p class="mt-15 text-16 font-normal pera1 leading-26">Standard colors: Black, White, Red and Blue</p>
                                          <p class="mt-15 text-16 font-normal pera1 leading-26">Custom colors: Yellow, Pink, Green, Sky Blue, Brown etc</p>
                                       
                                        <p class="mt-20 text-17 font-normal pera1 leading-26"><b>Material Limitations:</b></p>
                                          <p class="mt-15 text-16 font-normal pera1 leading-26">Custom colors may have minimum order quantities or lead times.</p>
                                          <p class="mt-15 text-16 font-normal pera1 leading-26">Certain materials may require special handling or processing.</p>
                                       <!--  -->
                                        <p class="mt-20 text-17 font-normal pera1 leading-26"><b>Important Notes:</b></p>
                                          <p class="mt-15 text-16 font-normal pera1 leading-26">Custom materials/colors may impact production time and cost.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button text-20 leading-20 font-semibold title1 collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">What is the tolerance for 3D printing?
                                    </button>
                                </h2>
                                <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        <p class="mt-10 text-16 font-normal pera1 leading-25">Different technologies have different tolerances. FFF has lower tolerance, while SLS and SLA have higher tolerance.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
            </div>

            <!--  -->

            <div class="col-lg-6 ">
                <div class="research-faq">
                    <!-- <h3 class="text-32 leading-32 mb-30 font-semibold title1">What payment methods do you accept?</h3> -->
                        <div class="accordion" id="accordionExample2">
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button text-20 leading-20 font-semibold title1" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSix" aria-expanded="true" aria-controls="collapseSix">What payment methods do you accept?
                                    </button>
                                </h2>
                                <div id="collapseSix" class="accordion-collapse collapse" data-bs-parent="#accordionExample2">
                                    <div class="accordion-body">
                                        <p class="mt-10 text-16 font-normal pera1 leading-25"><b>Ans:</b> We offer convenient and secure payment options: </p>

                                        <p class="mt-20 text-17 font-normal pera1 leading-26"><b>Accepted Payment Methods:</b></p>
                                        
                                          <p class="mt-15 text-16 font-normal pera1 leading-26"><b>Online Transfer:</b> Bank transfers to our Bank account.</p>
                                          <p class="mt-15 text-16 font-normal pera1 leading-26"><b>QR Code Payment:</b> Scan and pay using your preferred mobile wallet.</p>
                                          <p class="mt-15 text-16 font-normal pera1 leading-26"><b>UPI Payments:</b> Unified Payments Interface for instant transfers.</p>
                                      
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button text-20 leading-20 font-semibold title1 collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSeven" aria-expanded="false" aria-controls="collapseSeven">Do you offer expedited shipping options?
                                    </button>
                                </h2>
                                <div id="collapseSeven" class="accordion-collapse collapse" data-bs-parent="#accordionExample2">
                                    <div class="accordion-body">
                                        <p class="mt-10 text-16 font-normal pera1 leading-25"><b>Ans:</b> Yes, we provide expedited shipping options to ensure timely delivery:</p>
                                        <p class="mt-20 text-17 font-normal pera1 leading-25"><b>Local Shipping (within 20km):</b></p>
                                       
                                          <p class="mt-15 text-16 font-normal pera1 leading-25"><b>Partnered with bike parcel services:</b></p>
                                          <p class="mt-15 text-16 font-normal pera1 leading-26">Rapido</p>
                                          <p class="mt-15 text-16 font-normal pera1 leading-26">Porter</p>
                                          <p class="mt-15 text-16 font-normal pera1 leading-26">Uber Connect</p>
                                          <p class="mt-15 text-16 font-normal pera1 leading-26">Fast and reliable same-day delivery</p>
                                       
                                        <p class="mt-15 text-16 font-normal pera1 leading-25"><b>National/International Shipping:</b></p>
                                        
                                          <p class="mt-15 text-16 font-normal pera1 leading-26">Expedited shipping through reputable couriers:</p>
                                          <p class="mt-15 text-16 font-normal pera1 leading-26">DTDC</p>
                                          <p class="mt-15 text-16 font-normal pera1 leading-26">Blue Dart</p>
                                          <p class="mt-15 text-16 font-normal pera1 leading-26">FedEx</p>
                                          <p class="mt-15 text-16 font-normal pera1 leading-26">Delhivery</p>


                                          <p class="mt-15 text-16 font-normal pera1 leading-25"><b>Fast delivery options (air/express):</b></p>
                                          <p class="mt-15 text-16 font-normal pera1 leading-26">1-3 business days (domestic)</p>
                                          <p class="mt-15 text-16 font-normal pera1 leading-26">3-7 business days (international)</p>
                                        
                                        <p class="mt-15 text-16 font-normal pera1 leading-25"><b>Shipping Options and Estimates:</b></p>
                                        
                                          <p class="mt-15 text-16 font-normal pera1 leading-26"><b>Standard Shipping:</b> 3-7 business days</p>
                                          <p class="mt-15 text-16 font-normal pera1 leading-26"><b>Expedited Shipping:</b> 1-3 business days</p>
                                          <p class="mt-15 text-16 font-normal pera1 leading-26"><b>Same-Day Delivery (local):</b> available</p>
                                    
                                        <p class="mt-15 text-16 font-normal pera1 leading-25"><b>Shipping Rates:</b></p>
                                        
                                          <p class="mt-15 text-16 font-normal pera1 leading-26">Calculated based on weight, dimensions, and destination</p>
                                          <p class="mt-15 text-16 font-normal pera1 leading-26">Discounts available for bulk orders</p>
                                       
                                    </div>
                                </div>
                            </div>
                            <!-- <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button text-20 leading-20 font-semibold title1 collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseEight" aria-expanded="false" aria-controls="collapseEight">Can I cancel or modify my order?
                                    </button>
                                </h2>
                                <div id="collapseEight" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        <p class="mt-10 text-16 font-normal pera1 leading-25"><b>Ans:</b> We understand changes can occur. Our cancellation and modification policy is as follows:</p>

                                        <p class="mt-15 text-16 font-normal pera1 leading-25"><b>Before Printing Begins:</b></p>
                       
                                          <p class="mt-15 text-16 font-normal pera1 leading-26">Order modification is possible.</p>
                                          <p class="mt-15 text-16 font-normal pera1 leading-26">Cancellation is not possible</p>
                                      
                                        <p class="mt-15 text-16 font-normal pera1 leading-25"><b>After Printing Begins:</b></p>
                                       
                                          <p class="mt-15 text-16 font-normal pera1 leading-26">No cancellations or modifications can be made.</p>
                                          <p class="mt-15 text-16 font-normal pera1 leading-26">Orders will be completed as per original specifications.</p>
                                       
                                    </div>
                                </div>
                            </div> -->
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button text-20 leading-20 font-semibold title1 collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseNine" aria-expanded="false" aria-controls="collapseNine">What are the typical lead times for 3D printing orders?
                                    </button>
                                </h2>
                                <div id="collapseNine" class="accordion-collapse collapse" data-bs-parent="#accordionExample2">
                                    <div class="accordion-body">
                                        <p class="mt-10 text-16 font-normal pera1 leading-25"><b>Ans:</b> Our typical lead times for 3D printing orders vary depending on the technology, complexity, and quantity:</p>
                                        <!-- <p class="mt-2">Custom Material Options:</p> -->
                                        
                                          <p class="mt-15 text-16 font-normal pera1 leading-25"><b>Standard Lead Time:</b> 3-7 business days</p>
                                          <p class="mt-15 text-16 font-normal pera1 leading-25"><b>Express Lead Time:</b> 1-3 business days (additional fee applies)</p>
                                          <p class="mt-15 text-16 font-normal pera1 leading-25"><b>Rush Orders:</b> Less than 24 hours (custom quote, additional fee applies)</p>
                                      
                                        <p class="mt-15 text-16 font-normal pera1 leading-25"><b>Technology-Specific Lead Times:</b></p>
                                      
                                          <p class="mt-15 text-16 font-normal pera1 leading-25"><b>FFF (FDM):</b> 2-5 business days</p>
                                          <p class="mt-15 text-16 font-normal pera1 leading-25"><b>SLA:</b> 3-7 business days</p>
                                          <p class="mt-15 text-16 font-normal pera1 leading-25"><b>SLS:</b> 5-10 business days</p>
                                          <p class="mt-15 text-16 font-normal pera1 leading-25"><b>MJF:</b> 7-11 business days</p>
                                        
                                        <p class="mt-15 text-16 font-normal pera1 leading-25"><b>Factors Affecting Lead Time:</b></p>
                                       
                                          <p class="mt-15 text-16 font-normal pera1 leading-25">Order complexity</p>
                                          <p class="mt-15 text-16 font-normal pera1 leading-25">Part size and quantity</p>
                                          <p class="mt-15 text-16 font-normal pera1 leading-25">Material availability</p>
                                          <p class="mt-15 text-16 font-normal pera1 leading-25">Post-processing requirements</p>
                                          
                                        <p class="mt-15 text-16 font-normal pera1 leading-25"><b>Note:</b></p>
                                        
                                          <p class="mt-15 text-16 font-normal pera1 leading-25">Lead times are estimates and may vary based on our workload.</p>
                                          <p class="mt-15 text-16 font-normal pera1 leading-25">We will provide a confirmed lead time after receiving your order and reviewing your files.</p>
                                      
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button text-20 leading-20 font-semibold title1 collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTen" aria-expanded="false" aria-controls="collapseTen">How do you ensure intellectual property protection?
                                    </button>
                                </h2>
                                <div id="collapseTen" class="accordion-collapse collapse" data-bs-parent="#accordionExample2">
                                    <div class="accordion-body">
                                        <p class="mt-10 text-16 font-normal pera1 leading-25"><b>Ans:</b> We take intellectual property protection seriously and implement robust measures to safeguard your designs</p>

                                        <p class="mt-15 text-16 font-normal pera1 leading-25"><b>Confidentiality Agreements:</b></p>
                                        
                                          <p class="mt-15 text-16 font-normal pera1 leading-25"><b>Non-Disclosure Agreement (NDA):</b> Available upon request</p>
                                        
                                        <p class="mt-15 text-16 font-normal pera1 leading-25"><b>IP Ownership:</b></p>
                                       
                                          <p class="mt-15 text-16 font-normal pera1 leading-25"><b>Customer Ownership:</b> You retain full ownership of your designs and IP.</p>
                                          <p class="mt-15 text-16 font-normal pera1 leading-25"><b>No Reverse Engineering:</b> We do not reverse-engineer or replicate designs.</p>
                                       
                                        <p class="mt-15 text-16 font-normal pera1 leading-25"><b>Certification:</b></p>
                                  
                                          <p class="mt-15 text-16 font-normal pera1 leading-25"><b>ISO 9001:</b> Quality management system certification.</p>
                                         
                                       
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button text-20 leading-20 font-semibold title1 collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseEleven" aria-expanded="false" aria-controls="collapseEleven">What is your minimum order quantity?
                                    </button>
                                </h2>
                                <div id="collapseEleven" class="accordion-collapse collapse" data-bs-parent="#accordionExample2">
                                    <div class="accordion-body">
                                        <p class="mt-10 text-16 font-normal pera1 leading-25"><b>Ans:</b> Our minimum order quantity (MOQ) varies depending on the 3D printing technology and material:</p>

                                        <p class="mt-15 text-16 font-normal pera1 leading-25"><b>Technology-Specific MOQ:</b></p>
                                       
                                          <p class="mt-15 text-16 font-normal pera1 leading-25"><b>FFF (FDM):</b> 1 unit</p>
                                          <p class="mt-15 text-16 font-normal pera1 leading-25"><b>SLA:</b> 1 unit</p>
                                          <p class="mt-15 text-16 font-normal pera1 leading-25"><b>SLS:</b> 5 units (due to powder usage efficiency) or a minimum of 20cc</p>
                                          <p class="mt-15 text-16 font-normal pera1 leading-25"><b>MJF:</b> 5 units (due to powder usage efficiency) or a minimum of 20cc</p>
                                       
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
            </div>
        </div>
    </div>

</div>
          <!--=====faq END=======-->
          


          


      <!-- <script type="text/javascript">
        $(document).ready(function () {
  $(".counter").each(function () {
    $(this)
      .prop("Counter", 0)
      .animate(
        {
          Counter: $(this).text()
        },
        {
          duration: 4000,
          easing: "swing",
          step: function (now) {
            $(this).text(Math.ceil(now));
          }
        }
      );
  });
});

      </script> -->

<script>
(function(){
  var svg = document.getElementById('printerSvg');
  if(!svg) return;
  var nozzle = document.getElementById('nozzle');
  var part = document.getElementById('part');
  var playBtn = document.getElementById('playBtn');
  var pauseBtn = document.getElementById('pauseBtn');
  var resetBtn = document.getElementById('resetBtn');

  var prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var running = false, rafId = null;
  var xMin = 80, xMax = 490;
  var yNozzle = 60;
  var dir = 1;
  var x = xMin;
  var maxLayers = 75; // visual layers
  var currentLayer = 0;
  var layerHeight = 2;

  function step(){
    x += dir * 4;
    if(x >= xMax || x <= xMin){
      dir *= -1;
      if(currentLayer < maxLayers){
        currentLayer++;
        var newH = currentLayer * layerHeight;
        var newY = 210 - newH;
        part.setAttribute('height', newH);
        part.setAttribute('y', newY);
        yNozzle = newY - 30;
      }
    }
    nozzle.setAttribute('x', x);
    nozzle.setAttribute('y', yNozzle);
    if(currentLayer >= maxLayers){ running = false; return; }
    rafId = requestAnimationFrame(step);
  }

  function play(){
    if(running) return;
    running = true;
    rafId = requestAnimationFrame(step);
  }
  function pause(){
    running = false;
    if(rafId) cancelAnimationFrame(rafId);
  }
  function reset(){
    pause();
    x = xMin; dir = 1; currentLayer = 0; yNozzle = 60;
    nozzle.setAttribute('x', x);
    nozzle.setAttribute('y', yNozzle);
    part.setAttribute('height', 0);
    part.setAttribute('y', 210);
  }

  playBtn && playBtn.addEventListener('click', play);
  pauseBtn && pauseBtn.addEventListener('click', pause);
  resetBtn && resetBtn.addEventListener('click', reset);

  if(!prefersReduced){ play(); }
})();
</script>

<?php include 'footer.php'; ?>