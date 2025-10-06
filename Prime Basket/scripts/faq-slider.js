// very small slider: auto-advance and click-to-next
(function(){
  var slider = document.getElementById('faqSlider'); if(!slider) return;
  var slides = slider.querySelectorAll('.slide'); var i=0; if(!slides.length) return;
  function show(){ slides.forEach(function(s,k){ s.classList.toggle('active', k===i); }); }
  function next(){ i = (i+1) % slides.length; show(); }
  slider.addEventListener('click', function(){ next(); });
  setInterval(next, 3500);
  show();
})();
