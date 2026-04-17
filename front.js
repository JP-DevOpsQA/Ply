(function(){
  var holder = document.getElementById('flux-iframe');
  if (holder){
    var loaded = false;
    var inject = function(){
      if (loaded) return; loaded = true;
      var html = holder.getAttribute('data-iframe');
      if (!html) return;
      holder.innerHTML = html;
    };
    if ('IntersectionObserver' in window){
      var io = new IntersectionObserver(function(entries){
        entries.forEach(function(e){ if (e.isIntersecting) { inject(); io.disconnect(); } });
      });
      io.observe(holder);
    } else { inject(); }
  }
})();
