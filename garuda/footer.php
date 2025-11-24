</main>
<footer class="border-top mt-5 py-4">
  <div class="container text-center text-muted small">
    © Garuda
  </div>
</footer>
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
  AOS.init({once:true, duration:700});
  $(function(){
    $(".counter").each(function(){
      $(this).prop("Counter",0).animate({Counter: $(this).text()},{
        duration: 1200,
        easing: "swing",
        step: function(now){ $(this).text(Math.ceil(now)); }
      });
    });
  });
  
</script>
</body>
</html>
